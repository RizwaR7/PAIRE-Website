<?php

namespace App\Http\Controllers;

use App\Services\PersonaTranslationService;
use App\Support\PersonaVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PersonaController extends Controller
{
    public function __construct(private PersonaTranslationService $translations)
    {
    }

    private function language(): string
    {
        return PersonaTranslationService::normalize(app()->getLocale());
    }

    public function index()
    {
        $personas = PersonaVisibility::forUser(DB::table('personas'), Auth::id())
            ->where('is_active', 1)
            ->select('id', 'name', 'description', 'version', 'is_active', 'domain', 'created_at')
            ->orderByDesc('created_at')
            ->get();

        // Terjemahan yang sudah tersimpan dipakai langsung. Yang belum diambil lewat JS
        // (halaman tidak menunggu panggilan AI).
        $cached = $this->translations->cachedDescriptions($personas, $this->language());

        $personasJson = $personas->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'description' => $cached['descriptions'][(int) $p->id] ?? $p->description,
            'version' => $p->version ?? 'v1',
            'is_active' => (bool) $p->is_active,
            'domain' => $p->domain,
            'domain_label' => $p->domain ? __('domains.labels.' . $p->domain) : null,
        ])->values();

        $pendingIds = $cached['pending'];

        return view('personas.index', compact('personas', 'personasJson', 'pendingIds'));
    }

    /** Terjemahkan deskripsi yang belum ada di cache (dipanggil JS dari halaman daftar). */
    public function translate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids'   => 'required|array|max:60',
            'ids.*' => 'integer',
        ]);

        $user = Auth::user();
        abort_unless($user, 401);

        // Hanya persona yang boleh dilihat user ini (persona buatan user lain tidak ikut diproses).
        $ids = PersonaVisibility::forUser(DB::table('personas'), Auth::id())
            ->whereIn('id', $data['ids'])
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $map = $ids ? $this->translations->translateDescriptions($ids, $this->language(), $user) : [];

        return response()->json(['descriptions' => $map]);
    }

    public function show(int $id)
    {
        $persona = PersonaVisibility::forUser(DB::table('personas'), Auth::id())
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$persona) {
            abort(404);
        }

        $personaData = json_decode($persona->persona_json, true);

        // Tampilan memakai terjemahan jika ada; data asli untuk chat tidak disentuh.
        $translated = false;
        $user = Auth::user();
        abort_unless($user, 401);
        $result = $this->translations->forDetail($persona, is_array($personaData) ? $personaData : null, $this->language(), $user);
        if ($result['translated']) {
            $translated = true;
            if ($result['description'] !== null) {
                $persona->description = $result['description'];
            }
            if ($result['data'] !== null) {
                $personaData = $result['data'];
            }
        }

        return view('personas.show', compact('persona', 'personaData', 'translated'));
    }
}