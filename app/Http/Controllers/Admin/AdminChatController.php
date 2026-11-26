<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatSession;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Firebase\JWT\JWT;

class AdminChatController extends Controller
{
    /**
     * Halaman utama (UI Tabel)
     */
    public function index()
    {
        // Daftar project untuk dropdown filter
        $projects = Project::orderBy('name')->get(['id', 'name']);

        return view('admin.chat.index', compact('projects'));
    }

    /**
     * Endpoint AJAX untuk Data Tabel (Pagination, Search, Filter)
     */
    public function fetchData(Request $request)
    {
        $query = ChatSession::with('user')
            ->orderBy('created_at', 'desc');

        // Search (Judul Session atau Nama User)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereIn('project_id', Project::where('name', 'like', "%{$search}%")->select('id'));
            });
        }

        // Filter Project: 'none' = tanpa project, angka = project tertentu
        if ($request->filled('project')) {
            if ($request->project === 'none') {
                $query->whereNull('project_id');
            } else {
                $query->where('project_id', (int) $request->project);
            }
        }

        // Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $sessions = $query->paginate(15);

        // Nama project untuk semua session di halaman ini (1 query, bukan N)
        $projectNames = Project::whereIn('id', $sessions->pluck('project_id')->filter()->unique())
            ->pluck('name', 'id');

        $data = $sessions->map(function ($s) use ($projectNames) {
            return [
                'id' => $s->id,
                'title' => $s->title ?? 'Wawancara Tanpa Judul',
                'user_name' => $s->user ? $s->user->name : 'Unknown',
                'user_email' => $s->user ? $s->user->email : '-',
                'project_id' => $s->project_id,
                'project_name' => $s->project_id ? ($projectNames[$s->project_id] ?? null) : null,
                'topology' => strtoupper($s->topology),
                'created_at' => $s->created_at->format('d M Y H:i'),
                'us_count' => $s->user_story_count ?? 0,
            ];
        });

        return response()->json([
            'data' => $data,
            'current_page' => $sessions->currentPage(),
            'last_page' => $sessions->lastPage(),
            'total' => $sessions->total(),
        ]);
    }

    /**
     * Halaman Detail Chat (Read-Only)
     */
    public function show(ChatSession $session)
    {
        // Ambil pesan dari database
        $messages = DB::table('chat_messages')
            ->where('session_id', $session->id)
            ->orderBy('id')
            ->get();

        // Ambil info user pemilik session
        $user = DB::table('users')->where('id', $session->user_id)->first();

        return view('admin.chat.detail', compact('session', 'messages', 'user'));
    }

    /**
     * Hapus Session
     */
    public function destroy(ChatSession $session)
    {
        // Hapus pesan terlebih dahulu
        DB::table('chat_messages')->where('session_id', $session->id)->delete();
        // Hapus session
        $session->delete();

        return response()->json(['success' => true, 'message' => 'Session berhasil dihapus.']);
    }

    /**
     * Download Transkrip PDF (Khusus Admin - Tanpa Cek Ownership)
     */
    public function downloadTranscript(ChatSession $session)
    {
        $fastapiUrl = env('FASTAPI_URL', 'http://127.0.0.1:5000');
        
        // Buat token JWT untuk FastAPI menggunakan Auth Facade
        $user = Auth::user();
        $now = time();
        
        $jwt = JWT::encode([
            'user_id' => (int) $user->id,
            'name'    => (string) $user->name,
            'role'    => $user->role ?? 'admin',
            'iat'     => $now,
            'exp'     => $now + 3600,
        ], config('services.fastapi.jwt_secret'), config('services.fastapi.jwt_algorithm', 'HS256'));

        try {
            $response = Http::withToken($jwt)
                ->timeout(120)
                ->post($fastapiUrl . '/api/export/transcript/' . $session->id);

            if ($response->failed()) {
                Log::error('FastAPI Export Error: ' . $response->body());
                abort(500, 'Gagal mengunduh transkrip dari FastAPI.');
            }

            $filename = 'transkrip_session_' . $session->id . '.pdf';
            
            return response($response->body(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            Log::error('Export Connection Error: ' . $e->getMessage());
            abort(500, 'Koneksi ke server AI terputus.');
        }
    }
}