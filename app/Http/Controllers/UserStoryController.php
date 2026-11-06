<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UserStoryController extends Controller
{
    public function index()
    {
        return view('userstory.index');
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'file_path' => 'required|string',
        ]);

        $jwt = session('jwt_token');
        if (!$jwt) {
            return response()->json(['error' => 'JWT tidak ada'], 401);
        }

        $fastapiUrl = env('FASTAPI_URL', 'http://localhost:8000');

        try {
            $response = Http::withToken($jwt)
                ->timeout(300)
                ->post($fastapiUrl . '/api/user-story/generate', [
                    'file_path' => $validated['file_path'],
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'error' => $response->body(),
                ], $response->status());
            }

            return response()->json($response->json());
        } catch (\Exception $e) {
            Log::error('User story error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}