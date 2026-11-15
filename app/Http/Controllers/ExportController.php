<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExportController extends Controller
{
    /**
     * Proxy generik ke FastAPI /api/export/*.
     * Verifikasi ownership session, ambil JWT dari session Laravel,
     * lalu stream PDF hasilnya ke user.
     */
    private function proxyExport(string $endpoint, int $id)
    {
        // 1. Verifikasi session milik user yang login
        $session = DB::table('chat_sessions')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$session) {
            abort(404, 'Session tidak ditemukan atau bukan milik Anda');
        }

        // 2. Ambil JWT dari session Laravel
        $jwt = session('jwt_token');
        if (!$jwt) {
            abort(401, 'JWT token tidak ada. Silakan login ulang.');
        }

        // 3. Panggil FastAPI
        $fastapiUrl = env('FASTAPI_URL', 'http://localhost:8000');
        $url = rtrim($fastapiUrl, '/') . $endpoint . '/' . $id;

        try {
            $response = Http::withToken($jwt)
                ->timeout(120)
                ->post($url);
        } catch (\Exception $e) {
            Log::error('Export: gagal menghubungi FastAPI', [
                'url' => $url,
                'error' => $e->getMessage(),
            ]);
            abort(500, 'Gagal menghubungi FastAPI: ' . $e->getMessage());
        }

        if (!$response->successful()) {
            Log::error('Export: FastAPI error', [
                'url' => $url,
                'status' => $response->status(),
                'body' => substr($response->body(), 0, 500),
            ]);

            $status = $response->status();
            $body = $response->json();
            $message = is_array($body) && isset($body['detail'])
                ? $body['detail']
                : 'FastAPI error: ' . substr($response->body(), 0, 200);

            abort($status, $message);
        }

        // 4. Return PDF sebagai download
        $disposition = $response->header('Content-Disposition')
            ?: 'attachment; filename="export_session_' . $id . '.pdf"';

        return response($response->body(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', $disposition)
            ->header('Content-Length', strlen($response->body()));
    }

    // ================================================================ #
    // Public endpoints
    // ================================================================ #

    public function transcript(int $id)
    {
        return $this->proxyExport('/api/export/transcript', $id);
    }

    public function userStory(int $id)
    {
        return $this->proxyExport('/api/export/user-story', $id);
    }

    public function logMetrics(int $id)
    {
        return $this->proxyExport('/api/export/log-metrics', $id);
    }
}