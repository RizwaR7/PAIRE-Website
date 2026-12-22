<?php

namespace App\Http\Controllers;

use App\Services\PersonaTranslationService;
use App\Support\PersonaVisibility;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function __construct(private PersonaTranslationService $translations)
    {
    }

    /**
     * Ambil daftar persona aktif dalam format JSON untuk carousel landing.
     * Teks tampil dalam bahasa antarmuka memakai terjemahan yang sudah tersimpan; yang belum ada
     * dikirim apa adanya (halaman tidak menunggu AI) dan diterjemahkan di belakang layar untuk kunjungan berikutnya.
     * Halaman ini publik: persona buatan user tidak pernah ditampilkan.
     */
    public function personasJson()
    {
        $language = PersonaTranslationService::normalize(app()->getLocale());

        $rows = PersonaVisibility::publicOnly(DB::table('personas'))
            ->where('is_active', 1)
            ->select('id', 'name', 'description', 'persona_json')
            ->orderByDesc('created_at')
            ->get();

        $translated = $this->translations->lookup($rows, $language);

        $stale = $rows->filter(fn ($p) => $translated[(int) $p->id]['stale'] ?? false)->values()->all();
        if ($stale) {
            $this->translations->translateInBackground($stale, $language);
        }

        $personas = $rows->map(function ($p) use ($translated) {
            $t = $translated[(int) $p->id] ?? ['description' => null, 'data' => null];

            // Isi persona: terjemahan jika ada, selain itu data asli.
            $json = $t['data'] ?? (json_decode((string) $p->persona_json, true) ?? []);
            $identity = $json['identity'] ?? [];
            $background = $json['background'] ?? [];

            return [
                'id' => $p->id,
                'name' => $identity['name'] ?? $p->name,
                'role' => $identity['role'] ?? '',
                'occupation' => $identity['occupation'] ?? '',
                'location' => $background['location'] ?? '',
                'description' => $t['description'] ?? ($p->description ?? ''),
            ];
        });

        return response()->json($personas);
    }
}