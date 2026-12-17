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
        $base = ChatSession::where('user_id', Auth::id())
            ->whereNotNull('user_story_count')
            ->where('user_story_count', '>', 0);

        // Daftar pilihan filter project: hanya project yang punya user story milik user ini
        $projectIds = (clone $base)->whereNotNull('project_id')->distinct()->pluck('project_id');
        $projectNames = $projectIds->isEmpty() ? collect()
            : DB::table('projects')->whereIn('id', $projectIds)->pluck('name', 'id');
        $projectOptions = $projectNames->map(fn ($n, $id) => ['id' => (int) $id, 'name' => $n])
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values();
        $hasNoProject = (clone $base)->whereNull('project_id')->exists();

        $query = (clone $base)->orderBy('updated_at', 'desc');

        // Filter project: id project, atau "none" untuk sesi tanpa project
        if ($request->filled('project_id')) {
            if ($request->project_id === 'none') {
                $query->whereNull('project_id');
            } else {
                $query->where('project_id', (int) $request->project_id);
            }
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $sessions = $query->paginate(10);

        $data = $sessions->map(function ($s) use ($projectNames) {
            return [
                'project_name' => $s->project_id ? ($projectNames[$s->project_id] ?? null) : null,
                'id' => $s->id,
                'title' => $s->title ?? 'Wawancara Tanpa Judul',
                'us_count' => $s->user_story_count ?? 0,
                'created_at' => $s->created_at->format('d M Y'),
                'updated_at' => $s->updated_at->format('d M Y, H:i'),
                'extracted_at' => $s->user_story_extracted_at
                    ? $s->user_story_extracted_at->format('d M Y, H:i')
                    : null,
            ];
        });

        return response()->json([
            'data' => $data,
            'current_page' => $sessions->currentPage(),
            'last_page' => $sessions->lastPage(),
            'total' => $sessions->total(),
            'projects' => $projectOptions,
            'has_no_project' => $hasNoProject,
        ]);
    }

    public function generate(Request $request)
    {
        // Ekstraksi memanggil LLM beberapa kali; beri waktu cukup agar tidak terpotong.
        set_time_limit(900);
        ignore_user_abort(true);

        $request->validate([
            'file' => 'required|mimes:pdf|max:10240',
        ]);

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
            $sessionId = $this->extractSessionIdFromPdf($absolutePath);
            if (!$sessionId) {
                throw new \Exception("Tidak bisa mendeteksi Session ID dari PDF ini.");
            }

            $session = ChatSession::where('user_id', Auth::id())->findOrFail($sessionId);

            $fastapiUrl = env('FASTAPI_URL', 'http://127.0.0.1:5000');
            $jwt = $this->apiToken();

            $response = Http::withToken($jwt)
                ->timeout(900)
                ->post($fastapiUrl . '/api/user-story/generate', [
                    'file_path' => $absolutePath,
                    'session_id' => $session->id,
                ]);

            if ($response->failed()) {
                throw new \Exception('FastAPI Error: ' . $response->body());
            }

            $summary = DB::table('session_summary')->where('session_id', $session->id)->first();
            $usCount = $summary ? $summary->user_story_count : 0;

            $session->update([
                'user_story_count' => $usCount,
                'user_story_extracted_at' => now(),
            ]);

            @unlink($absolutePath);

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengekstrak ' . $usCount . ' user story dari Session #' . $session->id . '!',
                'data' => $response->json()
            ]);

        } catch (\Exception $e) {
            Log::error('Ekstraksi Gagal: ' . $e->getMessage());
            @unlink($absolutePath);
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
        ]);
    }

    public function destroy(ChatSession $session)
    {
        if ($session->user_id !== Auth::id()) abort(403);

        DB::table('session_summary')->where('session_id', $session->id)->delete();
        $session->update(['user_story_count' => 0]);

        return response()->json(['success' => true]);
    }

    public function exportPdf(ChatSession $session)
    {
        if ($session->user_id !== Auth::id()) abort(403);

        $fastapiUrl = env('FASTAPI_URL', 'http://127.0.0.1:5000');
        $jwt = $this->apiToken();

        try {
            $response = Http::withToken($jwt)
                ->timeout(60)
                ->post($fastapiUrl . '/api/export/user-story/' . $session->id);

            if ($response->failed()) {
                throw new \Exception('Gagal mengunduh dari FastAPI: ' . $response->body());
            }

            $contentDisposition = $response->header('Content-Disposition');
            $filename = 'User_Story_Session_' . $session->id . '.pdf';
            if (preg_match('/filename="?([^"]+)"?/', $contentDisposition, $matches)) {
                $filename = $matches[1];
            }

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