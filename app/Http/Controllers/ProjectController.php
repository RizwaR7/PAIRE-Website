<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Project;
use App\Services\ProjectKnowledgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function __construct(private ProjectKnowledgeService $knowledge)
    {
    }

    /**
     * Daftar project milik user yang login.
     */
    public function index()
    {
        $projects = Project::where('user_id', Auth::id())
            ->withCount('chatSessions')
            ->orderByDesc('updated_at')
            ->get();

        $counts = $this->knowledge->countsFor($projects->pluck('id')->all());

        return view('projects.index', compact('projects', 'counts'));
    }

    /**
     * Halaman buat project baru.
     */
    public function create()
    {
        return view('projects.form', ['project' => null]);
    }

    /**
     * Simpan project baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $project = new Project();
        $project->user_id = Auth::id();
        $this->fill($project, $validated);
        $project->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('projects.created'),
                'project' => $project,
            ]);
        }

        // Langsung ke halaman project agar user bisa mengunggah knowledge-nya.
        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', __('projects.created'));
    }

    /**
     * Detail project: knowledge dan list session di dalamnya.
     */
    public function show(Project $project)
    {
        $this->authorizeOwner($project);

        $sessions = $project->chatSessions()
            ->withCount('messages')
            ->orderByDesc('updated_at')
            ->get();

        $counts    = $this->knowledge->counts($project->id);
        $mode      = $this->knowledge->activeMode($project);
        $documents = $this->knowledge->documents($project->id);

        return view('projects.show', compact('project', 'sessions', 'counts', 'mode', 'documents'));
    }

    /**
     * Halaman ubah project.
     */
    public function edit(Project $project)
    {
        $this->authorizeOwner($project);

        return view('projects.form', compact('project'));
    }

    /**
     * Update project (judul, domain, deskripsi, tujuan, bahasa knowledge).
     */
    public function update(Request $request, Project $project)
    {
        $this->authorizeOwner($project);

        $validated = $request->validate($this->rules());

        $this->fill($project, $validated);
        $project->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('projects.updated_ok'),
                'project' => $project->fresh(),
            ]);
        }

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', __('projects.updated_ok'));
    }

    /**
     * Hapus project.
     *
     * - Pesan chat dihapus manual dulu supaya tidak ada pesan yatim.
     * - Dokumen knowledge privat project ikut dihapus (baris + berkas).
     * - Dokumen yang dibagikan tetap ada di knowledge global (project_id menjadi NULL lewat FK).
     * - Persona buatan user dari project ini ikut dihapus, kecuali masih dipakai session lain.
     */
    public function destroy(Request $request, Project $project)
    {
        $this->authorizeOwner($project);

        $sessionIds   = $project->chatSessions()->pluck('id');
        $sessionCount = $sessionIds->count();

        DB::transaction(function () use ($project, $sessionIds) {
            if ($sessionIds->isNotEmpty()) {
                ChatMessage::whereIn('session_id', $sessionIds)->delete();
            }
            $this->knowledge->deletePrivateDocuments($project);
            $project->delete();

            // Persona buatan dari knowledge project ini. Yang masih dipakai session lain dibiarkan
            // supaya riwayat chat itu tidak kehilangan persona-nya.
            $sessionTable = (new ChatSession())->getTable();
            DB::table('personas')
                ->where('source', 'custom')
                ->where('project_id', $project->id)
                ->whereNotIn('id', function ($q) use ($sessionTable) {
                    $q->select('persona_id')->from($sessionTable)->whereNotNull('persona_id');
                })
                ->delete();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('projects.deleted_with_sessions', ['n' => $sessionCount]),
            ]);
        }

        return redirect()
            ->route('projects.index')
            ->with('success', __('projects.deleted'));
    }

    // ── Helper ──

    private function authorizeOwner(Project $project): void
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
    }

    private function rules(): array
    {
        return [
            'name'               => 'required|string|max:255',
            'domain'             => ['required', Rule::in(config('domains.list'))],
            'description'        => 'nullable|string|max:1000',
            'goal'               => 'nullable|string|max:2000',
            'knowledge_language' => ['required', Rule::in(config('domains.languages'))],
        ];
    }

    private function fill(Project $project, array $v): void
    {
        $project->name               = trim($v['name']);
        $project->domain             = $v['domain'];
        $project->description        = $v['description'] ?? null;
        $project->goal               = $v['goal'] ?? null;
        $project->knowledge_language = $v['knowledge_language'];
    }
}