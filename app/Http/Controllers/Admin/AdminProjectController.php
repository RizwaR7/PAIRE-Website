<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminProjectController extends Controller
{
    /** Halaman utama (UI tabel). */
    public function index()
    {
        return view('admin.projects.index');
    }

    /** Endpoint AJAX tabel: pagination, search, filter tanggal. */
    public function fetchData(Request $request)
    {
        $query = Project::with('user')
            ->withCount(['chatSessions', 'summaries'])
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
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

        $projects = $query->paginate(15);

        $data = $projects->map(fn ($p) => [
            'id'              => $p->id,
            'name'            => $p->name,
            'description'     => $p->description,
            'user_name'       => $p->user ? $p->user->name : 'Unknown',
            'user_email'      => $p->user ? $p->user->email : '-',
            'sessions_count'  => (int) $p->chat_sessions_count,
            'summaries_count' => (int) $p->summaries_count,
            'created_at'      => $p->created_at->format('d M Y H:i'),
        ]);

        return response()->json([
            'data'         => $data,
            'current_page' => $projects->currentPage(),
            'last_page'    => $projects->lastPage(),
            'total'        => $projects->total(),
        ]);
    }

    /** Detail project (JSON untuk modal): info, pemilik, daftar session. */
    public function show(Project $project)
    {
        $project->load('user');

        $sessions = $project->chatSessions()
            ->withCount('messages')
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn ($s) => [
                'id'             => $s->id,
                'title'          => $s->title,
                'topology'       => strtoupper($s->topology ?? ''),
                'messages_count' => (int) $s->messages_count,
                'created_at'     => $s->created_at->format('d M Y H:i'),
                'chat_url'       => route('admin.chat.show', $s->id),
            ]);

        return response()->json([
            'id'              => $project->id,
            'name'            => $project->name,
            'description'     => $project->description,
            'user_name'       => $project->user ? $project->user->name : 'Unknown',
            'user_email'      => $project->user ? $project->user->email : '-',
            'created_at'      => $project->created_at->format('d M Y H:i'),
            'summaries_count' => $project->summaries()->count(),
            'sessions'        => $sessions,
        ]);
    }

    /** Hapus project beserta session + pesannya. */
    public function destroy(Project $project)
    {
        $sessionIds   = $project->chatSessions()->pluck('id');
        $sessionCount = $sessionIds->count();

        DB::transaction(function () use ($project, $sessionIds) {
            if ($sessionIds->isNotEmpty()) {
                ChatMessage::whereIn('session_id', $sessionIds)->delete();
            }
            $project->delete();   // session + summary ikut terhapus via FK cascade
        });

        return response()->json([
            'success' => true,
            'message' => __('admin.projects.deleted', ['n' => $sessionCount]),
        ]);
    }
}