<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function send(Request $request, int $sessionId)
    {
        $validated = $request->validate([
            'message' => 'required|string',
        ]);

        $session = DB::table('chat_sessions')
            ->where('id', $sessionId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$session) {
            return response()->json(['error' => 'Session tidak ditemukan'], 404);
        }

        $jwt = session('jwt_token');
        if (!$jwt) {
            return response()->json(['error' => 'JWT tidak ada, silakan login ulang'], 401);
        }

        $fastapiUrl = env('FASTAPI_URL', 'http://localhost:8000');

        try {
            $response = Http::withToken($jwt)
                ->timeout(120)
                ->post($fastapiUrl . '/api/chat', [
                    'session_id' => $sessionId,
                    'message' => $validated['message'],
                    'topology' => $session->topology,
                ]);

            if (!$response->successful()) {
                Log::error('FastAPI error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return response()->json([
                    'error' => 'FastAPI error: ' . $response->body(),
                ], $response->status());
            }

            return response()->json($response->json());
        } catch (\Exception $e) {
            Log::error('Chat error', ['error' => $e->getMessage()]);
            return response()->json([
                'error' => 'Gagal menghubungi FastAPI: ' . $e->getMessage(),
            ], 500);
        }
    }
}