<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class MetricLogController extends Controller
{
    /**
     * Halaman list log metrik (view).
     */
    public function index()
    {
        return view('admin.metric-log.index');
    }

    /**
     * AJAX: proxy ke FastAPI GET /api/admin/log-metrics.
     */
    public function fetchData(Request $request)
    {
        $params = [
            'search'    => $request->query('search'),
            'date_from' => $request->query('date_from'),
            'date_to'   => $request->query('date_to'),
            'page'      => (int) $request->query('page', 1),
            'per_page'  => (int) $request->query('per_page', 15),
        ];

        try {
            $res = $this->fastapiClient()->get($this->baseUrl() . '/api/admin/log-metrics', array_filter($params, fn ($v) => $v !== null && $v !== ''));

            if ($res->failed()) {
                Log::error('FastAPI log-metrics ' . $res->status() . ': ' . $res->body());
                return response()->json(['message' => 'FastAPI error: ' . $res->status()], 502);
            }

            return response()->json($res->json());
        } catch (Throwable $e) {
            Log::error('Metric log fetch error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch data: ' . $e->getMessage()], 502);
        }
    }

    /**
     * Download PDF log metrik untuk 1 session (proxy ke FastAPI).
     */
    public function download($sessionId)
    {
        try {
            $res = $this->fastapiClient()->post($this->baseUrl() . '/api/export/log-metrics/' . (int) $sessionId);

            if ($res->failed()) {
                Log::error('FastAPI export log-metrics ' . $res->status() . ': ' . $res->body());
                abort(502, 'Gagal export PDF (FastAPI ' . $res->status() . ')');
            }

            $type = strtolower((string) $res->header('Content-Type'));
            $filename = 'log_metrics_session_' . $sessionId . '.pdf';

            // Kasus 1: langsung PDF
            if (str_contains($type, 'pdf') || str_starts_with($res->body(), '%PDF')) {
                return response($res->body(), 200, [
                    'Content-Type'        => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ]);
            }

            // Kasus 2: JSON berisi path/url
            $json = $res->json();
            $ref = is_string($json) ? $json : ($json['path'] ?? $json['url'] ?? $json['file'] ?? null);

            if (is_string($ref) && preg_match('#^https?://#i', $ref)) {
                $file = Http::withToken($this->apiToken())->timeout(120)->get($ref);
                abort_if($file->failed(), 502, 'Gagal unduh file export.');
                return response($file->body(), 200, [
                    'Content-Type'        => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ]);
            }

            abort(502, 'Format respons export tidak dikenali.');
        } catch (Throwable $e) {
            Log::error('Metric log download error: ' . $e->getMessage());
            abort(502, 'Gagal download: ' . $e->getMessage());
        }
    }

    /* ───────────── helpers ───────────── */

    private function baseUrl(): string
    {
        return rtrim(config('services.fastapi.url'), '/');
    }

    private function fastapiClient()
    {
        return Http::withToken($this->apiToken())
            ->acceptJson()
            ->timeout(120);
    }

    private function apiToken(): string
    {
        $user = Auth::user();
        $now  = time();

        return JWT::encode([
            'user_id' => (int) $user->id,
            'name'    => (string) $user->name,
            'role'    => $user->role ?? 'user',
            'iat'     => $now,
            'exp'     => $now + 3600,
        ], config('services.fastapi.jwt_secret'), config('services.fastapi.jwt_algorithm', 'HS256'));
    }
}