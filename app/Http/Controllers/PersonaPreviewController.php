<?php

namespace App\Http\Controllers;

use App\Services\PersonaTranslationService;
use App\Support\PersonaVisibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

/**
 * Ringkasan persona (deskripsi + identitas) untuk kartu yang muncul saat kursor berada
 * di atas pilihan persona di popup "Atur Session". Hanya membaca database / cache terjemahan,
 * tidak pernah menunggu AI; yang belum diterjemahkan dikerjakan di belakang layar.
 */
class PersonaPreviewController extends Controller
{
    public function __construct(private PersonaTranslationService $translations)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $lang = PersonaTranslationService::normalize($request->query('lang', app()->getLocale()));

        $rows = PersonaVisibility::forUser(DB::table('personas'), Auth::id())
            ->select('id', 'name', 'description', 'persona_json')
            ->get();
        $lookup = $this->translations->lookup($rows, $lang);

        $stale = $rows->filter(fn ($p) => $lookup[(int) $p->id]['stale'] ?? false)->values()->all();
        if ($stale) {
            $this->translations->translateInBackground($stale, $lang);
        }

        $out = [];
        foreach ($rows as $p) {
            $id = (int) $p->id;
            $original = json_decode((string) $p->persona_json, true);
            $original = is_array($original) ? $original : [];
            $translated = $lookup[$id]['data'] ?? null;

            $identity = $translated['identity'] ?? $original['identity'] ?? [];

            $out[$id] = [
                'description' => $lookup[$id]['description'] ?? $p->description,
                'identity'    => $this->identityPairs(is_array($identity) ? $identity : []),
            ];
        }

        return response()->json(['personas' => $out, 'pending' => count($stale) > 0]);
    }

    /** identity (objek) -> [{label, value}] untuk nilai sederhana; nama dilewati (sudah jadi judul kartu). */
    private function identityPairs(array $identity): array
    {
        $pairs = [];
        foreach ($identity as $key => $value) {
            if ($key === 'name' || $value === null || $value === '') {
                continue;
            }
            if (is_array($value)) {
                $flat = array_filter($value, 'is_scalar');
                $value = implode(', ', $flat);
            } elseif (! is_scalar($value)) {
                continue;
            }
            if (is_bool($value)) {
                $value = $value ? 'Ya' : 'Tidak';
            }
            $value = trim((string) $value);
            if ($value === '') {
                continue;
            }

            $langKey = 'setup_help.persona.keys.' . $key;
            $pairs[] = [
                'label' => Lang::has($langKey) ? __($langKey) : Str::headline((string) $key),
                'value' => $value,
            ];
        }

        return $pairs;
    }
}