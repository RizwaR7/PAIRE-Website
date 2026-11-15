<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Firebase\JWT\JWT;

class UserStoryController extends Controller
{
    public function index()
    {
        return view('userstory.index');
    }

    public function fetchData(Request $request)
    {
        $query = ChatSession::where('user_id', Auth::id())
            ->whereNotNull('user_story_count')
            ->where('user_story_count', '>', 0)
            ->orderBy('updated_at', 'desc');

        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $sessions = $query->paginate(10);

        $data = $sessions->map(function ($s) {
            return [
                'id' => $s->id,
                'title' => $s->title ?? 'Wawancara Tanpa Judul',
                'us_count' => $s->user_story_count ?? 0,
                'created_at' => $s->created_at->format('d M Y'),
                'is_evaluated' => DB::table('user_story_quality')->where('session_id', $s->id)->exists(),
            ];
        });

        return response()->json([
            'data' => $data,
            'current_page' => $sessions->currentPage(),
            'last_page' => $sessions->lastPage(),
            'total' => $sessions->total(),
        ]);
    }

    public function generate(Request $request)
    {
        set_time_limit(300); // Timeout 5 menit untuk AI

        $request->validate([
            'file' => 'required|mimes:pdf|max:10240',
        ]);

        // 1. Paksa simpan file secara manual
        $file = $request->file('file');
        $filename = 'transcript_' . time() . '.pdf';
        $destinationPath = storage_path('app/transcripts');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $file->move($destinationPath, $filename);
        $absolutePath = $destinationPath . '/' . $filename;

        if (!file_exists($absolutePath) || filesize($absolutePath) == 0) {
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan file PDF di server.'], 500);
        }

        Log::info("File tersimpan: " . $absolutePath . " (" . filesize($absolutePath) . " bytes)");

        try {
            // 2. Deteksi Session ID
            $sessionId = $this->extractSessionIdFromPdf($absolutePath);
            if (!$sessionId) {
                throw new \Exception("Tidak bisa mendeteksi Session ID dari PDF ini.");
            }

            $session = ChatSession::where('user_id', Auth::id())->findOrFail($sessionId);

            // 3. Panggil FastAPI
            $fastapiUrl = env('FASTAPI_URL', 'http://127.0.0.1:5000');
            $jwt = $this->apiToken();

            $response = Http::withToken($jwt)
                ->timeout(300)
                ->post($fastapiUrl . '/api/user-story/generate', [
                    'file_path' => $absolutePath,
                    'session_id' => $session->id,
                ]);

            if ($response->failed()) {
                throw new \Exception('FastAPI Error: ' . $response->body());
            }

            // 🔥 SINKRONISASI: Update user_story_count di tabel chat_sessions
            // Ambil data terbaru dari tabel session_summary
            $summary = DB::table('session_summary')->where('session_id', $session->id)->first();
            $usCount = $summary ? $summary->user_story_count : 0;
            
            // Update tabel chat_sessions agar muncul di UI
            $session->update(['user_story_count' => $usCount]);

            // 🔥 HAPUS FILE SETELAH SUKSES
            @unlink($absolutePath);

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengekstrak ' . $usCount . ' user story dari Session #' . $session->id . '!',
                'data' => $response->json()
            ]);

        } catch (\Exception $e) {
            Log::error('Ekstraksi Gagal: ' . $e->getMessage());
            @unlink($absolutePath); // Hapus file jika gagal
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    private function extractSessionIdFromPdf(string $pdfPath): ?int
    {
        if (!file_exists($pdfPath)) return null;
        $text = '';
        
        if (class_exists('Smalot\PdfParser\Parser')) {
            try {
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($pdfPath);
                $text = $pdf->getText();
            } catch (\Exception $e) {
                Log::warning('pdfparser gagal: ' . $e->getMessage());
            }
        }

        if (empty($text)) {
            $raw = @file_get_contents($pdfPath);
            if ($raw !== false) $text = $raw;
        }

        $cleanText = preg_replace('/\s+/', ' ', $text);

        if (preg_match('/Session\s*ID\s*[:：]?\s*(\d+)/i', $cleanText, $matches)) {
            return (int) $matches[1];
        }
        if (preg_match('/Session.{0,30}?(\d+)/i', $cleanText, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    public function details(ChatSession $session)
    {
        if ($session->user_id !== Auth::id()) abort(403);

        $summary = DB::table('session_summary')->where('session_id', $session->id)->first();
        if (!$summary || !$summary->user_story_details_json) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'session_title' => $session->title,
            'user_stories' => json_decode($summary->user_story_details_json, true),
            'qualities' => DB::table('user_story_quality')->where('session_id', $session->id)->get()->keyBy('user_story_id')
        ]);
    }

    public function evaluate(Request $request, ChatSession $session)
    {
        if ($session->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'user_story_id' => 'required|string',
            'rubric_b' => 'required|array',
            'notes' => 'nullable|string'
        ]);

        $rb = $validated['rubric_b'];

        // 🔥 LOGIKA PENILAIAN: Skala 1-5. Ambiguity dibalik (6 - nilai), karena 1 = Baik, 5 = Buruk.
        $scoreCompleteness = $rb['completeness'] ?? 0;
        $scoreClarity = $rb['clarity'] ?? 0;
        $scoreSpecificity = $rb['specificity'] ?? 0;
        $scoreEvidence = $rb['evidence_alignment'] ?? 0;
        $scoreTraceability = $rb['traceability'] ?? 0;
        $scoreNonRedundancy = $rb['non_redundancy'] ?? 0;
        // Jika input ambiguity = 1 (Sangat Jelas), maka skor = 6 - 1 = 5 (Sangat Baik)
        $scoreAmbiguity = 6 - ($rb['ambiguity'] ?? 5); 

        // Rata-rata dari 7 dimensi Rubrik B
        $averageScore = ($scoreCompleteness + $scoreClarity + $scoreSpecificity + $scoreEvidence + $scoreTraceability + $scoreNonRedundancy + $scoreAmbiguity) / 7;

        // Tentukan valid jika rata-rata >= 4.0 (skala 1-5)
        $isValid = $averageScore >= 4.0;

        DB::table('user_story_quality')->updateOrInsert(
            ['session_id' => $session->id, 'user_story_id' => $validated['user_story_id']],
            [
                'rubric_b_completeness' => $rb['completeness'] ?? null,
                'rubric_b_clarity' => $rb['clarity'] ?? null,
                'rubric_b_specificity' => $rb['specificity'] ?? null,
                'rubric_b_evidence_alignment' => $rb['evidence_alignment'] ?? null,
                'rubric_b_traceability' => $rb['traceability'] ?? null,
                'rubric_b_non_redundancy' => $rb['non_redundancy'] ?? null,
                'rubric_b_ambiguity' => $rb['ambiguity'] ?? null,
                
                'is_valid' => $isValid,
                'notes' => $validated['notes'] ?? '',
                'evaluated_by' => Auth::user()->name,
                'updated_at' => now()
            ]
        );

        $countValid = DB::table('user_story_quality')->where('session_id', $session->id)->where('is_valid', 1)->count();
        DB::table('session_summary')->where('session_id', $session->id)->update(['valid_user_stories' => $countValid]);

        return response()->json(['success' => true, 'message' => 'Penilaian disimpan.']);
    }

    public function destroy(ChatSession $session)
    {
        if ($session->user_id !== Auth::id()) abort(403);

        DB::table('user_story_quality')->where('session_id', $session->id)->delete();
        DB::table('session_summary')->where('session_id', $session->id)->delete();
        $session->update(['user_story_count' => 0]);

        return response()->json(['success' => true]);
    }

    /**
     * Export User Story as PDF
     */
    public function exportPdf(ChatSession $session)
    {
        if ($session->user_id !== Auth::id()) abort(403);

        $fastapiUrl = env('FASTAPI_URL', 'http://127.0.0.1:5000');
        $jwt = $this->apiToken();

        try {
            // Memanggil endpoint export PDF milik FastAPI
            $response = Http::withToken($jwt)
                ->timeout(60)
                ->post($fastapiUrl . '/api/export/user-story/' . $session->id);

            if ($response->failed()) {
                throw new \Exception('Gagal mengunduh dari FastAPI: ' . $response->body());
            }

            // Ambil nama file dari header FastAPI, atau buat default
            $contentDisposition = $response->header('Content-Disposition');
            $filename = 'User_Story_Session_' . $session->id . '.pdf';
            if (preg_match('/filename="?([^"]+)"?/', $contentDisposition, $matches)) {
                $filename = $matches[1];
            }

            // Kembalikan sebagai download file
            return response($response->body(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            Log::error('Export PDF Gagal: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengekspor PDF: ' . $e->getMessage());
        }
    }

    private function apiToken(): string
    {
        $user = Auth::user();
        $now  = time();
        return JWT::encode([
            'user_id' => (int) $user->id, 
            'name'    => (string) $user->name,
            'role'    => $user->role ?? 'user',
            'iat'     => $now,
            'exp'     => $now + 3600,
        ], config('services.fastapi.jwt_secret'), config('services.fastapi.jwt_algorithm', 'HS256'));
    }
}