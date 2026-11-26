<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Total User
        $totalUsers = DB::table('users')->count();

        // 2. Total Chat Session
        $totalSessions = DB::table('chat_sessions')->count();

        // 3. Total User Story
        $totalUserStories = DB::table('session_summary')->sum('user_story_count');

        // 4. Total Token & 5. Total Cost
        $logStats = DB::table('session_logs')->selectRaw('
            SUM(input_tokens + output_tokens) as total_tokens,
            SUM(cost_usd) as total_cost
        ')->first();
        
        $totalTokens = $logStats->total_tokens ?? 0;
        $totalCost = $logStats->total_cost ?? 0;

        // 6. Total Persona
        $totalPersonas = DB::table('personas')->count();

        // 7. Aktivitas Terbaru (5 Chat Session terakhir)
        $recentSessions = DB::table('chat_sessions')
            ->join('users', 'chat_sessions.user_id', '=', 'users.id')
            ->select('chat_sessions.id', 'chat_sessions.title', 'chat_sessions.created_at', 'users.name as user_name')
            ->orderBy('chat_sessions.created_at', 'desc')
            ->limit(5)
            ->get();

        // 8. Top Users (5 user dengan session terbanyak)
        $topUsers = DB::table('chat_sessions')
            ->join('users', 'chat_sessions.user_id', '=', 'users.id')
            ->select('users.name', 'users.email', DB::raw('COUNT(chat_sessions.id) as session_count'))
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderBy('session_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalSessions', 'totalUserStories', 
            'totalTokens', 'totalCost', 'totalPersonas',
            'recentSessions', 'topUsers'
        ));
    }
}