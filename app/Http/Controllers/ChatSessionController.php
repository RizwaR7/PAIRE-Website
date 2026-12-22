<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\Project;
use App\Support\Domains;
use Barryvdh\DomPDF\Facade\Pdf;
use Firebase\JWT\JWT;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ChatSessionController extends Controller
{
    /** Chat baru (draft). Belum ada record di database sampai form session disimpan. */
    public function index()
    {
        return $this->page(null);
    }

    public function show(ChatSession $chatSession)
    {
        $this->authorizeOwner($chatSession);
        return $this->page($chatSession);
    }

    /** Pesan pertama: session dibuat dari form pop-up, lalu pesan dikirim ke agent. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'message'                  => 'required|string|max:5000',
            'title'                    => 'required|string|max:80',
            'persona_id'               => 'required|integer',
            'topology'                 => 'required|in:t1,t2,t3',
            'language'                 => 'nullable|in:id,en',
            'project_id'               => 'nullable|integer|exists:projects,id',
        ]);

        if (! collect($this->personaList())->contains('id', (int) $data['persona_id'])) {
            return response()->json(['message' => 'Persona tidak ditemukan.'], 422);
        }

        // ─────────────────────────────────────────────
        // Tentukan project_id
        // ─────────────────────────────────────────────
        // Project baru TIDAK lagi dibuat dari sini: lewat halaman create project (domain, tujuan, dll).
        $projectId = null;

        if (! empty($data['project_id'])) {
            // Validasi owner project
            $project = Project::where('id', $data['project_id'])
                ->where('user_id', Auth::id())
                ->first();

            if (! $project) {
                return response()->json(['message' => 'Project tidak ditemukan atau bukan milik Anda.'], 403);
            }
            $projectId = $project->id;

            // Persona harus cocok dengan domain project (project "other"/tanpa domain menerima semua).
            $persona = collect($this->personaList())->firstWhere('id', (int) $data['persona_id']);
            if (! Domains::personaFitsProject($persona['domain'] ?? null, $project->domain)) {
                return response()->json(['message' => __('domains.persona_domain_mismatch')], 422);
            }
        }
        // else: standalone (project_id = null)

        // ─────────────────────────────────────────────
        // Buat session
        // ─────────────────────────────────────────────
        $session = ChatSession::create([
            'user_id'    => Auth::id(),
            'project_id' => $projectId,
            'persona_id' => (int) $data['persona_id'],
            'topology'   => $data['topology'],
            // Bahasa percakapan dikunci saat session dibuat (default: bahasa tampilan saat ini).
            'language'   => $data['language'] ?? (app()->getLocale() === 'en' ? 'en' : 'id'),
            'status'     => 'active',
            'title'      => trim($data['title']),
        ]);

        try {
            $reply = $this->askAgent($session, $data['message']);
        } catch (Throwable $e) {
            // Gagal: hapus session agar tidak ada session kosong
            $session->messages()->delete();
            $session->delete();
            return $this->agentError($e);
        }

        $this->storeMessages($session, $data['message'], $reply);

        return response()->json([
            'session' => $this->payload($session->fresh()),
            'project' => null,
            'reply'   => $reply,
        ]);
    }

    /** Pesan lanjutan di session yang sudah ada. */
    public function send(Request $request, ChatSession $chatSession)
    {
        $this->authorizeOwner($chatSession);
        $data = $request->validate(['message' => 'required|string|max:5000']);

        try {
            $reply = $this->askAgent($chatSession, $data['message']);
        } catch (Throwable $e) {
            return $this->agentError($e);
        }

        $this->storeMessages($chatSession, $data['message'], $reply);
        $chatSession->touch();

        return response()->json(['reply' => $reply]);
    }

    public function pin(ChatSession $chatSession)
    {
        $this->authorizeOwner($chatSession);
        $chatSession->timestamps = false;
        $chatSession->is_pinned = ! $chatSession->is_pinned;
        $chatSession->save();

        return response()->json(['is_pinned' => (bool) $chatSession->is_pinned]);
    }

    public function rename(Request $request, ChatSession $chatSession)
    {
        $this->authorizeOwner($chatSession);
        $data = $request->validate(['title' => 'required|string|max:80']);

        $chatSession->timestamps = false;
        $chatSession->title = trim($data['title']);
        $chatSession->save();

        return response()->json(['title' => $chatSession->title]);
    }

    public function destroy(ChatSession $chatSession)
    {
        $this->authorizeOwner($chatSession);
        // Cascade ke project_session_summaries via FK (onDelete cascade)
        $chatSession->messages()->delete();
        $chatSession->delete();

        return response()->json(['ok' => true]);
    }

    /** Download transkrip percakapan session sebagai PDF. */
    public function export(ChatSession $chatSession)
    {
        $this->authorizeOwner($chatSession);

        $path = str_replace('{session_id}', (string) $chatSession->getKey(), config('services.fastapi.export_path'));
        $base = rtrim(config('services.fastapi.url'), '/');

        try {
            $response = Http::withToken($this->apiToken())->timeout(120)->post($base . $path);
        } catch (ConnectionException $e) {
            abort(502, 'Server AI tidak dapat dihubungi. Pastikan FastAPI berjalan.');
        }

        if ($response->failed()) {
            Log::error('FastAPI export ' . $response->status() . ' ' . $base . $path . ': ' . $response->body());
            abort(502, 'Gagal export (FastAPI ' . $response->status() . ') di ' . $base . $path . ' : ' . Str::limit($response->body(), 200));
        }

        $slug     = Str::slug($chatSession->title) ?: 'session-' . $chatSession->getKey();
        $filename = 'transkrip-' . $slug . '.pdf';
        $type     = strtolower((string) $response->header('Content-Type'));

        if (str_contains($type, 'pdf') || str_starts_with($response->body(), '%PDF')) {
            return response($response->body(), 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        $json = $response->json();
        Log::info('FastAPI export JSON: ' . $response->body());

        $ref = is_string($json)
            ? $json
            : ($json['path'] ?? $json['file_path'] ?? $json['url'] ?? $json['file'] ?? $json['pdf_path'] ?? null);

        if (! is_string($ref) || $ref === '') {
            abort(502, 'Format respons export tidak dikenali: ' . Str::limit($response->body(), 200));
        }

        if (preg_match('#^https?://#i', $ref)) {
            $file = Http::withToken($this->apiToken())->timeout(120)->get($ref);
            abort_if($file->failed(), 502, 'Gagal mengunduh file export.');

            return response($file->body(), 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        $candidates = [
            $ref,
            base_path('../LLM-AI-Agent/' . ltrim($ref, '/\\')),
        ];

        foreach ($candidates as $file) {
            if (is_file($file)) {
                return response()->download($file, $filename, ['Content-Type' => 'application/pdf']);
            }
        }

        abort(502, 'FastAPI membuat file export di "' . $ref . '", tetapi Laravel tidak bisa membacanya.');
    }

    /* ──────────────────────────────────────────────── helpers ──────────────────────────────────────────────── */

    private function page(?ChatSession $current)
    {
        $userId = Auth::id();

        // Project milik user (nama saja; session dikelompokkan di sisi view lewat project_id)
        $projects = Project::where('user_id', $userId)
            ->orderByDesc('updated_at')
            ->get();

        // Jumlah dokumen knowledge siap per project (membuka fitur "Buat persona baru" di pop-up session)
        $readyCounts = DB::table('knowledge_documents')
            ->where('status', 'ready')
            ->whereIn('project_id', $projects->pluck('id'))
            ->selectRaw('project_id, COUNT(*) AS total')
            ->groupBy('project_id')
            ->pluck('total', 'project_id');
        foreach ($projects as $project) {
            $project->ready_documents = (int) ($readyCounts[$project->id] ?? 0);
        }

        // Semua session milik user (dipakai view untuk sidebar: pinned dulu, lalu terbaru)
        $sessions = ChatSession::where('user_id', $userId)
            ->orderByDesc('is_pinned')
            ->orderByDesc('updated_at')
            ->get();

        // Session standalone (tanpa project) — turunan dari $sessions, tanpa query tambahan
        $standaloneSessions = $sessions->whereNull('project_id')->values();

        // Persona dari database (dipakai di form pop-up session)
        $personas = collect($this->personaList());

        $messages = $current
            ? $current->messages()->orderBy('id')->get()
            : collect();

        return view('chat.index', compact('projects', 'sessions', 'standaloneSessions', 'current', 'personas', 'messages'));
    }

    private function payload(ChatSession $s): array
    {
        return [
            'id'         => $s->getKey(),
            'title'      => $s->title,
            'is_pinned'  => (bool) $s->is_pinned,
            'project_id' => $s->project_id,
            'language'   => $s->chatLanguage(),
            'ts'         => $s->updated_at->timestamp * 1000,
            'url'        => route('sessions.show', $s->getKey()),
        ];
    }

    private function authorizeOwner(ChatSession $s): void
    {
        abort_unless($s->user_id === Auth::id(), 403);
    }

    /** Simpan pesan dari Laravel hanya jika FastAPI tidak menyimpannya sendiri. */
    private function storeMessages(ChatSession $session, string $userMsg, string $reply): void
    {
        if (config('services.fastapi.persists_messages')) {
            return;
        }

        $session->messages()->createMany([
            ['role' => 'user',      'message' => $userMsg],
            ['role' => 'assistant', 'message' => $reply],
        ]);
    }

    /** JWT yang dibaca FastAPI (get_current_user): user_id, name, role. */
    private function apiToken(): string
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $now  = time();

        return JWT::encode([
            'user_id' => (int) $user->getAuthIdentifier(),
            'name'    => (string) $user->name,
            'role'    => $user->role ?? 'user',
            'iat'     => $now,
            'exp'     => $now + 3600,
        ], config('services.fastapi.jwt_secret'), config('services.fastapi.jwt_algorithm', 'HS256'));
    }

    /** Panggil FastAPI. Melempar exception jika gagal. */
    private function askAgent(ChatSession $session, string $message): string
    {
        $url = rtrim(config('services.fastapi.url'), '/') . '/api/chat';

        $response = Http::withToken($this->apiToken())
            ->acceptJson()
            ->timeout(120)
            ->post($url, [
                'session_id' => $session->getKey(),
                'message'    => $message,
                'topology'   => strtolower($session->topology ?? 't1'),
                'project_id' => $session->project_id,   // ← dikirim ke FastAPI (bisa null)
                'language'   => $session->chatLanguage(),
            ]);

        if ($response->failed()) {
            Log::error('FastAPI ' . $response->status() . ': ' . $response->body());

            $detail = $response->json('detail');
            if (is_array($detail)) {
                $detail = json_encode($detail, JSON_UNESCAPED_UNICODE);
            }
            throw new RuntimeException($detail ?: 'Server AI mengembalikan error ' . $response->status());
        }

        $reply = $response->json('response');
        if (! is_string($reply) || $reply === '') {
            throw new RuntimeException('Server AI tidak mengembalikan jawaban.');
        }

        return $reply;
    }

    private function agentError(Throwable $e): JsonResponse
    {
        if ($e instanceof ConnectionException) {
            $msg = 'Server AI tidak dapat dihubungi. Pastikan FastAPI berjalan di port 5000.';
        } elseif ($e instanceof RuntimeException) {
            $msg = $e->getMessage();
        } else {
            Log::error('Chat error: ' . $e->getMessage());
            $msg = 'Terjadi kesalahan pada server.';
        }

        return response()->json(['message' => $msg], 502);
    }

    /** Daftar persona dari database: [['id' => 1, 'name' => '...'], ...] */
    private function personaList(): array
    {
        try {
            // Persona buatan user (source = 'custom') bersifat pribadi: hanya pembuatnya yang melihatnya.
            $uid = Auth::id();

            return DB::table('personas')
                ->where(function ($q) use ($uid) {
                    $q->whereNull('source')->orWhere('source', '!=', 'custom')->orWhere('user_id', $uid);
                })
                ->get()->map(function ($row) {
                $name = $row->name ?? null;

                if (! $name && ! empty($row->persona_json)) {
                    $json = json_decode($row->persona_json, true);
                    $name = data_get($json, 'name') ?? data_get($json, 'nama');
                }

                return [
                    'id'     => (int) $row->id,
                    'name'   => $name ?: 'Persona #' . $row->id,
                    'domain' => $row->domain ?? null,
                ];
            })->values()->all();
        } catch (Throwable $e) {
            Log::warning('Gagal memuat persona: ' . $e->getMessage());
            return [];
        }
    }
}