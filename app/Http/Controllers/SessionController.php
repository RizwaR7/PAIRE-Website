<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function index()
    {
        $sessions = DB::table('chat_sessions')
            ->join('personas', 'personas.id', '=', 'chat_sessions.persona_id')
            ->where('chat_sessions.user_id', Auth::id())
            ->where('chat_sessions.is_deleted', 0)
            ->select(
                'chat_sessions.id',
                'chat_sessions.title',
                'chat_sessions.topology',
                'chat_sessions.status',
                'chat_sessions.created_at',
                'personas.name as persona_name'
            )
            ->orderByDesc('chat_sessions.created_at')
            ->get();

        return view('sessions.index', compact('sessions'));
    }

    public function create()
    {
        $personas = DB::table('personas')
            ->where('is_active', 1)
            ->select('id', 'name', 'description')
            ->get();

        return view('sessions.create', compact('personas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'persona_id' => 'required|integer|exists:personas,id',
            'topology' => 'required|in:t1,t2,t3,T1,T2,T3',
            'title' => 'required|string|max:255',
        ]);

        $sessionId = DB::table('chat_sessions')->insertGetId([
            'user_id' => Auth::id(),
            'persona_id' => $validated['persona_id'],
            'topology' => strtolower($validated['topology']),
            'title' => $validated['title'],
            'status' => 'active',
            'is_deleted' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('sessions.chat', $sessionId)
            ->with('success', 'Session berhasil dibuat');
    }

    public function show(int $id)
    {
        $session = DB::table('chat_sessions')
            ->join('personas', 'personas.id', '=', 'chat_sessions.persona_id')
            ->where('chat_sessions.id', $id)
            ->where('chat_sessions.user_id', Auth::id())
            ->select('chat_sessions.*', 'personas.name as persona_name')
            ->first();

        if (!$session) {
            abort(404, 'Session tidak ditemukan');
        }

        $messages = DB::table('chat_messages')
            ->where('session_id', $id)
            ->where('is_deleted', 0)
            ->orderBy('id')
            ->get();

        return view('sessions.chat', compact('session', 'messages'));
    }

    public function rename(Request $request, int $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        DB::table('chat_sessions')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->update([
                'title' => $validated['title'],
                'updated_at' => now(),
            ]);

        return redirect()->route('sessions.index')
            ->with('success', 'Session berhasil di-rename');
    }

    public function destroy(int $id)
    {
        DB::table('chat_sessions')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->update([
                'is_deleted' => 1,
                'status' => 'ended',
                'ended_at' => now(),
            ]);

        return redirect()->route('sessions.index')
            ->with('success', 'Session berhasil dihapus');
    }
}