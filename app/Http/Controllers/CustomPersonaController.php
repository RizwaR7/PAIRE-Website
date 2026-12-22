<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Firebase\JWT\JWT;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

/**
 * Persona buatan user: dibentuk dari kriteria demografi + knowledge project, lewat FastAPI.
 * Persona bersifat privat (pembuat + admin) dan langsung aktif.
 */
class CustomPersonaController extends Controller
{
    /** Daftar pilihan gaya komunikasi/kepribadian (sumber: FastAPI, agar satu sumber kebenaran). */
    public function options(): JsonResponse
    {
        try {
            $res = Http::withToken($this->apiToken())->acceptJson()->timeout(20)
                ->get($this->base() . '/api/custom-personas/options');
        } catch (ConnectionException $e) {
            return response()->json(['message' => __('custom_persona.err_unreachable')], 502);
        }

        if ($res->failed()) {
            Log::error('FastAPI custom-personas/options ' . $res->status() . ': ' . $res->body());
            return response()->json(['message' => __('custom_persona.err_generic')], 502);
        }

        return response()->json($res->json());
    }

    /** Buat persona baru. Proses bisa memakan waktu (embedding + 2 panggilan LLM). */
    public function store(Request $request): JsonResponse
    {
        set_time_limit(300);

        $validator = Validator::make($request->all(), [
            'project_id'              => 'required|integer',
            'demographics'            => 'required|array',
            'demographics.age_min'    => 'required|integer|min:15|max:90',
            'demographics.age_max'    => 'required|integer|min:15|max:90|gte:demographics.age_min',
            'demographics.gender'     => 'required|in:male,female',
            'demographics.residence'  => 'required|in:urban,rural,suburban,other',
            'demographics.residence_other' => 'nullable|required_if:demographics.residence,other|string|max:80',
            'demographics.education'  => 'required|string|max:100',
            'demographics.occupation' => 'required|string|max:100',
            'demographics.household'  => 'required|string|max:200',
            'demographics.languages'  => 'required|array|min:1|max:5',
            'demographics.languages.*' => 'required|string|max:60',
            'style'                   => 'required|array',
            'style.tone'              => 'required|string|max:50',
            'style.formality'         => 'required|string|max:50',
            'style.verbosity'         => 'required|string|max:50',
            'style.personality'       => 'required|array|min:1|max:4',
            'style.personality.*'     => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => __('custom_persona.err_incomplete')], 422);
        }
        $data = $validator->validated();

        // Project harus milik user dan sudah punya knowledge siap pakai
        $project = Project::where('id', $data['project_id'])->where('user_id', Auth::id())->first();
        if (! $project) {
            return response()->json(['message' => __('custom_persona.err_project')], 403);
        }

        $ready = DB::table('knowledge_documents')
            ->where('project_id', $project->id)->where('status', 'ready')->count();
        if ($ready < 1) {
            return response()->json(['message' => __('custom_persona.err_no_knowledge')], 409);
        }

        try {
            $res = Http::withToken($this->apiToken())->acceptJson()->timeout(240)
                ->post($this->base() . '/api/custom-personas', [
                    'project_id'   => (int) $project->id,
                    'demographics' => $data['demographics'],
                    'style'        => $data['style'],
                ]);
        } catch (ConnectionException $e) {
            return response()->json(['message' => __('custom_persona.err_unreachable')], 502);
        } catch (Throwable $e) {
            Log::error('Custom persona error: ' . $e->getMessage());
            return response()->json(['message' => __('custom_persona.err_generic')], 502);
        }

        if ($res->failed()) {
            Log::error('FastAPI custom-personas ' . $res->status() . ': ' . $res->body());
            $detail = $res->json('detail');
            $status = $res->status();

            if (in_array($status, [409, 422, 503], true) && is_string($detail) && $detail !== '') {
                return response()->json(['message' => $detail], $status);
            }
            if ($status === 422) {
                return response()->json(['message' => __('custom_persona.err_incomplete')], 422);
            }
            return response()->json(['message' => __('custom_persona.err_generic')], 502);
        }

        $body = $res->json();
        $id   = (int) ($body['id'] ?? 0);
        $row  = $id ? DB::table('personas')->where('id', $id)->first() : null;
        if (! $row) {
            Log::error('Custom persona dibuat tetapi barisnya tidak ditemukan: ' . $res->body());
            return response()->json(['message' => __('custom_persona.err_generic')], 502);
        }

        return response()->json([
            'persona' => [
                'id'      => $id,
                'name'    => $row->name ?? ($body['name'] ?? ('Persona #' . $id)),
                'domain'  => $row->domain ?? null,
                'preview' => [
                    'description' => (string) ($body['description'] ?? ''),
                    'identity'    => $this->identityRows((array) ($body['persona'] ?? [])),
                ],
            ],
        ]);
    }

    /** Baris identitas untuk kartu detail (nilai persona tersimpan berbahasa Indonesia). */
    private function identityRows(array $persona): array
    {
        $id = (array) ($persona['identity'] ?? []);
        $bg = (array) ($persona['background'] ?? []);
        $languages = is_array($bg['languages'] ?? null) ? implode(', ', $bg['languages']) : null;

        $rows = [
            ['age',        isset($id['age']) ? (string) $id['age'] : null],
            ['gender',     $id['gender'] ?? null],
            ['location',   $bg['location'] ?? null],
            ['education',  $bg['education'] ?? null],
            ['occupation', $id['occupation'] ?? null],
            ['household',  $bg['household'] ?? null],
            ['languages',  $languages],
        ];

        $out = [];
        foreach ($rows as [$key, $value]) {
            if (is_string($value) && trim($value) !== '') {
                $out[] = ['label' => __('custom_persona.row_' . $key), 'value' => trim($value)];
            }
        }
        return $out;
    }

    private function base(): string
    {
        return rtrim((string) config('services.fastapi.url'), '/');
    }

    /** JWT yang dibaca FastAPI (sama dengan ChatSessionController). */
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
}