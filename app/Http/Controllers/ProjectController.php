<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Daftar project milik user yang login.
     */
    public function index()
    {
        $projects = Project::where('user_id', Auth::id())
            ->withCount('chatSessions')
            ->orderByDesc('updated_at')
            ->get();

        return view('projects.index', compact('projects'));
    }

    /**
     * Simpan project baru (via form di halaman list atau via modal di chat).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $project = Project::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        // Kalau request dari AJAX (modal di chat), balas JSON
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('projects.created'),
                'project' => $project,
            ]);
        }

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', __('projects.created'));
    }

    /**
     * Detail project: list session di dalamnya.
     */
    public function show(Project $project)
    {
        // Guard: hanya owner yang bisa akses
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $sessions = $project->chatSessions()
            ->withCount('messages')
            ->orderByDesc('updated_at')
            ->get();

        return view('projects.show', compact('project', 'sessions'));
    }

    /**
     * Update nama / deskripsi project.
     */
    public function update(Request $request, Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $project->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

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
     * Hapus project (cascade ke session + summary via FK).
     * Pesan chat dihapus manual dulu, sama seperti ChatSessionController::destroy(),
     * supaya tidak ada pesan yatim jika tabel chat_messages tidak ber-FK cascade.
     */
    public function destroy(Request $request, Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $sessionIds   = $project->chatSessions()->pluck('id');
        $sessionCount = $sessionIds->count();

        DB::transaction(function () use ($project, $sessionIds) {
            if ($sessionIds->isNotEmpty()) {
                ChatMessage::whereIn('session_id', $sessionIds)->delete();
            }
            $project->delete();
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
}