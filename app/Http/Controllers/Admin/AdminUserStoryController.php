<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Firebase\JWT\JWT;

class AdminUserStoryController extends Controller
{
    public function index()
    {
        return view('admin.userstory.index');
    }

    public function fetchData(Request $request)
    {
        $base = ChatSession::whereNotNull('user_story_count')->where('user_story_count', '>', 0);

        // Pilihan filter project: semua project yang punya user story
        $projectIds = (clone $base)->whereNotNull('project_id')->distinct()->pluck('project_id');
        $projectNames = $projectIds->isEmpty() ? collect()
            : DB::table('projects')->whereIn('id', $projectIds)->pluck('name', 'id');
        $projectOptions = $projectNames->map(fn ($n, $id) => ['id' => (int) $id, 'name' => $n])
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)->values();
        $hasNoProject = (clone $base)->whereNull('project_id')->exists();

        $query = ChatSession::with('user')
            ->whereNotNull('user_story_count')
            ->where('user_story_count', '>', 0)
            ->orderBy('updated_at', 'desc');

        if ($request->filled('project_id')) {
            if ($request->project_id === 'none') {
                $query->whereNull('project_id');
            } else {
                $query->where('project_id', (int) $request->project_id);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $sessions = $query->paginate(15);

        $data = $sessions->map(function ($s) use ($projectNames) {
            return [
                'project_name' => $s->project_id ? ($projectNames[$s->project_id] ?? null) : null,
                'id' => $s->id,
                'title' => $s->title ?? 'Wawancara Tanpa Judul',
                'user_name' => $s->user ? $s->user->name : 'Unknown',
                'user_email' => $s->user ? $s->user->email : '-',
                'topology' => strtoupper($s->topology),
                'us_count' => $s->user_story_count ?? 0,
                'created_at' => $s->created_at->format('d M Y H:i'),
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

    public function details(ChatSession $session)
    {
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
        DB::table('session_summary')->where('session_id', $session->id)->delete();
        $session->update(['user_story_count' => 0]);

        return response()->json(['success' => true]);
    }

    public function downloadPdf(ChatSession $session)
    {
        $fastapiUrl = env('FASTAPI_URL', 'http://127.0.0.1:5000');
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
                ->post($fastapiUrl . '/api/export/user-story/' . $session->id);

            if ($response->failed()) {
                Log::error('FastAPI Export Error: ' . $response->body());
                abort(500, 'Gagal mengunduh user story dari FastAPI.');
            }

            $filename = 'user_story_session_' . $session->id . '.pdf';
            return response($response->body(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            Log::error('Export Connection Error: ' . $e->getMessage());
            abort(500, 'Koneksi ke server AI terputus.');
        }
    }
}