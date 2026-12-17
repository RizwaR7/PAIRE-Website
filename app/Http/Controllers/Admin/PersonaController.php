<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Support\Domains;
use App\Services\PersonaTranslationService;
use Firebase\JWT\JWT;

class PersonaController extends Controller
{
    public function __construct(private PersonaTranslationService $translations)
    {
    }

    /** Terjemahkan deskripsi yang belum ada di cache untuk grid admin (termasuk persona nonaktif). */
    public function translate(Request $request)
    {
        $data = $request->validate([
            'ids'   => 'required|array|max:60',
            'ids.*' => 'integer',
        ]);
        $user = Auth::user();
        abort_unless($user, 401);

        $map = $this->translations->translateDescriptions(
            $data['ids'],
            PersonaTranslationService::normalize(app()->getLocale()),
            $user,
            false
        );

        return response()->json(['descriptions' => $map]);
    }

    /**
     * Tampilkan halaman Persona Management.
     */
    public function index()
    {
        return view('admin.persona.index');
    }

    /**
     * Data grid persona (AJAX pagination 15/hal).
     */
    public function fetchData(Request $request)
    {
        $query = DB::table('personas')
            ->select('id', 'name', 'description', 'version', 'is_active', 'domain', 'created_at')
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate(15);

        // Deskripsi tampil dalam bahasa antarmuka; yang belum diterjemahkan diambil lewat JS.
        $cached = $this->translations->cachedDescriptions(
            $paginator->items(),
            PersonaTranslationService::normalize(app()->getLocale())
        );

        $data = collect($paginator->items())->map(fn($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'description' => $cached['descriptions'][(int) $p->id] ?? $p->description,
            'version' => $p->version,
            'is_active' => (bool) $p->is_active,
            'domain' => $p->domain,
            'created_at' => \Carbon\Carbon::parse($p->created_at)->format('d M Y H:i'),
        ]);

        return response()->json([
            'data' => $data,
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'total' => $paginator->total(),
            'pending' => $cached['pending'],
        ]);
    }

    /**
     * Detail persona (termasuk persona_json lengkap).
     */
    public function show(int $id)
    {
        $persona = DB::table('personas')->where('id', $id)->first();

        if (!$persona) {
            return response()->json(['error' => 'Persona tidak ditemukan.'], 404);
        }

        $json = null;
        if (!empty($persona->persona_json)) {
            $json = is_string($persona->persona_json)
                ? json_decode($persona->persona_json, true)
                : $persona->persona_json;
        }

        return response()->json([
            'id' => $persona->id,
            'name' => $persona->name,
            'description' => $persona->description,
            'version' => $persona->version,
            'is_active' => (bool) $persona->is_active,
            'domain' => $persona->domain,
            'persona_json' => $json,
            'created_at' => $persona->created_at,
            'updated_at' => $persona->updated_at,
        ]);
    }

    /**
     * Create persona via FastAPI.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'version' => 'nullable|string|max:50',
            'persona_json' => 'required|string',
            'is_active' => 'nullable|boolean',
            'domain' => ['required', 'string', \Illuminate\Validation\Rule::in(Domains::slugs())],
        ]);

        // Validasi JSON
        $decoded = json_decode($validated['persona_json'], true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'error' => 'persona_json bukan JSON valid: ' . json_last_error_msg(),
            ], 422);
        }
        if (!is_array($decoded)) {
            return response()->json(['error' => 'persona_json harus objek/array.'], 422);
        }

        $jwt = $this->makeJwt();
        $fastapiUrl = config('services.fastapi.url', 'http://127.0.0.1:5000');

        try {
            $response = Http::withToken($jwt)
                ->timeout(30)
                ->post($fastapiUrl . '/api/personas', [
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'version' => $validated['version'] ?? 'v1',
                    'persona_json' => $decoded,
                    'is_active' => (bool) ($validated['is_active'] ?? true),
                    'domain' => $validated['domain'],
                ]);

            if ($response->failed()) {
                Log::error('FastAPI create persona error: ' . $response->body());
                return response()->json([
                    'error' => 'Gagal membuat persona: ' . ($response->json('detail') ?? $response->body()),
                ], 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Persona berhasil dibuat.',
                'data' => $response->json(),
            ]);
        } catch (\Exception $e) {
            Log::error('Create persona connection error: ' . $e->getMessage());
            return response()->json(['error' => 'Koneksi ke server AI terputus.'], 500);
        }
    }

    /**
     * Ubah domain persona yang sudah ada (admin).
     * Langsung ke database: hanya mengubah kolom domain, isi persona tidak tersentuh.
     */
    public function updateDomain(Request $request, int $id)
    {
        $validated = $request->validate([
            'domain' => ['required', 'string', \Illuminate\Validation\Rule::in(Domains::slugs())],
        ]);

        $exists = DB::table('personas')->where('id', $id)->exists();
        if (! $exists) {
            return response()->json(['error' => 'Persona tidak ditemukan.'], 404);
        }

        DB::table('personas')->where('id', $id)->update(['domain' => $validated['domain']]);

        return response()->json([
            'success' => true,
            'message' => __('domains.persona_domain_changed'),
            'domain'  => $validated['domain'],
        ]);
    }

    /**
     * Soft-delete persona via FastAPI (is_active = 0).
     */
    public function destroy(int $id)
    {
        $jwt = $this->makeJwt();
        $fastapiUrl = config('services.fastapi.url', 'http://127.0.0.1:5000');

        try {
            $response = Http::withToken($jwt)
                ->timeout(30)
                ->delete($fastapiUrl . '/api/personas/' . $id);

            if ($response->failed()) {
                Log::error('FastAPI delete persona error: ' . $response->body());
                return response()->json([
                    'error' => 'Gagal menonaktifkan persona: ' . ($response->json('detail') ?? $response->body()),
                ], $response->status() === 404 ? 404 : 500);
            }

            return response()->json([
                'success' => true,
                'message' => 'Persona dinonaktifkan.',
            ]);
        } catch (\Exception $e) {
            Log::error('Delete persona connection error: ' . $e->getMessage());
            return response()->json(['error' => 'Koneksi ke server AI terputus.'], 500);
        }
    }

    /**
     * Helper: buat JWT untuk FastAPI.
     */
    private function makeJwt(): string
    {
        $user = Auth::user();
        $now = time();
        return JWT::encode([
            'user_id' => (int) $user->id,
            'name'    => (string) $user->name,
            'role'    => $user->role ?? 'admin',
            'iat'     => $now,
            'exp'     => $now + 3600,
        ], config('services.fastapi.jwt_secret'), config('services.fastapi.jwt_algorithm', 'HS256'));
    }
}