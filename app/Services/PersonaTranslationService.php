<?php

namespace App\Services;

use App\Models\PersonaTranslation;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Terjemahan persona untuk TAMPILAN saja. Persona asli (yang dipakai chat) tidak pernah diubah.
 * Setiap persona diterjemahkan sekali per bahasa lalu disimpan; diterjemahkan ulang hanya jika
 * teks aslinya berubah (dicek lewat hash).
 */
class PersonaTranslationService
{
    public function __construct(private ProjectKnowledgeService $knowledge)
    {
    }

    public static function normalize(?string $language): string
    {
        return $language === 'en' ? 'en' : 'id';
    }

    private static function hash(?string $text): string
    {
        return sha1((string) $text);
    }

    /**
     * Deskripsi untuk daftar persona.
     *
     * @param  iterable<object>  $personas  objek dengan id & description
     * @return array{descriptions: array<int,string>, pending: int[]}
     *         descriptions = terjemahan yang SUDAH tersimpan (id => teks); pending = id yang belum.
     */
    public function cachedDescriptions(iterable $personas, string $language): array
    {
        $language = self::normalize($language);
        $personas = collect($personas)->keyBy('id');
        if ($personas->isEmpty()) {
            return ['descriptions' => [], 'pending' => []];
        }

        $rows = PersonaTranslation::where('language', $language)
            ->whereIn('persona_id', $personas->keys())
            ->get()
            ->keyBy('persona_id');

        $done = [];
        $pending = [];
        foreach ($personas as $id => $p) {
            $text = (string) ($p->description ?? '');
            if (trim($text) === '') {
                continue;
            }
            $row = $rows->get($id);
            if ($row && $row->description_hash === self::hash($text) && $row->description !== null) {
                $done[(int) $id] = $row->description;
            } else {
                $pending[] = (int) $id;
            }
        }

        return ['descriptions' => $done, 'pending' => $pending];
    }

    /**
     * Terjemahkan deskripsi yang belum ada di cache (satu panggilan FastAPI), simpan, lalu
     * kembalikan peta id => deskripsi untuk SEMUA id yang diminta (yang gagal = teks asli).
     *
     * @param  int[]  $ids
     * @return array<int,string>
     */
    public function translateDescriptions(array $ids, string $language, Authenticatable $user, bool $onlyActive = true): array
    {
        $language = self::normalize($language);
        $query = DB::table('personas')->whereIn('id', $ids);
        if ($onlyActive) {
            $query->where('is_active', 1);
        }
        $personas = $query->select('id', 'description')->get();

        $state = $this->cachedDescriptions($personas, $language);
        $result = $state['descriptions'];

        if ($state['pending']) {
            $payload = [];
            foreach ($personas->whereIn('id', $state['pending']) as $p) {
                $payload[(string) $p->id] = (string) $p->description;
            }

            $translated = $this->callFastApi($user, $language, ['descriptions' => $payload])['descriptions'] ?? [];

            foreach ($payload as $id => $original) {
                $text = $translated[$id] ?? null;
                if (! is_string($text) || trim($text) === '') {
                    continue; // gagal: tidak disimpan, dicoba lagi lain kali
                }
                PersonaTranslation::updateOrCreate(
                    ['persona_id' => (int) $id, 'language' => $language],
                    ['description' => $text, 'description_hash' => self::hash($original)]
                );
                $result[(int) $id] = $text;
            }
        }

        foreach ($personas as $p) {
            $result[(int) $p->id] ??= (string) $p->description;
        }

        return $result;
    }

    /** Akun admin pertama: dipakai sebagai pemanggil FastAPI untuk pengunjung tanpa login (landing page). */
    public function systemUser(): ?Authenticatable
    {
        return \App\Models\User::where('role', 'admin')->orderBy('id')->first();
    }

    /**
     * Terjemahan yang sudah tersimpan untuk banyak persona sekaligus (tanpa memanggil AI).
     * Untuk halaman publik seperti landing.
     *
     * @param  iterable<object>  $personas  objek dengan id, description, persona_json
     * @return array<int, array{description: ?string, data: ?array, stale: bool}>
     *         description/data = terjemahan yang masih segar (null jika belum ada); stale = ada yang perlu diterjemahkan.
     */
    public function lookup(iterable $personas, string $language): array
    {
        $language = self::normalize($language);
        $personas = collect($personas);
        if ($personas->isEmpty()) {
            return [];
        }

        $rows = PersonaTranslation::where('language', $language)
            ->whereIn('persona_id', $personas->pluck('id'))
            ->get()
            ->keyBy('persona_id');

        $out = [];
        foreach ($personas as $p) {
            $row = $rows->get($p->id);
            $hasDescription = trim((string) ($p->description ?? '')) !== '';
            $hasContent = trim((string) ($p->persona_json ?? '')) !== '';

            $descriptionFresh = $row && $row->description !== null && $row->description_hash === self::hash($p->description ?? '');
            $contentFresh = $row && $row->content !== null && $row->content_hash === self::hash($p->persona_json ?? '');

            $data = $contentFresh ? json_decode($row->content, true) : null;

            $out[(int) $p->id] = [
                'description' => $descriptionFresh ? $row->description : null,
                'data'        => is_array($data) ? $data : null,
                'stale'       => ($hasDescription && ! $descriptionFresh) || ($hasContent && ! $contentFresh),
            ];
        }

        return $out;
    }

    /**
     * Terjemahkan di belakang layar SETELAH respons terkirim (pengunjung tidak menunggu).
     * Hanya satu percobaan per bahasa tiap 10 menit, memakai akun admin pertama.
     * Cara yang lebih pasti: jalankan `php artisan personas:translate`.
     *
     * @param  object[]  $personas
     */
    public function translateInBackground(array $personas, string $language): void
    {
        $language = self::normalize($language);

        if (! $personas || ! Cache::add('persona-translation-bg:' . $language, 1, 600)) {
            return;
        }

        app()->terminating(function () use ($personas, $language) {
            try {
                $admin = $this->systemUser();
                if (! $admin) {
                    return;
                }
                foreach ($personas as $p) {
                    $original = json_decode((string) $p->persona_json, true);
                    $this->forDetail($p, is_array($original) ? $original : null, $language, $admin);
                }
            } catch (Throwable $e) {
                Log::warning('Terjemahan persona di latar belakang gagal: ' . $e->getMessage());
            }
        });
    }

    /**
     * Untuk halaman detail: deskripsi + isi persona yang diterjemahkan.
     * Gagal = data asli (halaman tetap tampil).
     *
     * @return array{description: ?string, data: ?array, translated: bool}
     */
    public function forDetail(object $persona, ?array $original, string $language, Authenticatable $user): array
    {
        $language = self::normalize($language);
        $descHash = self::hash($persona->description ?? '');
        $contentHash = self::hash($persona->persona_json ?? '');

        $row = PersonaTranslation::where('persona_id', $persona->id)->where('language', $language)->first();

        $needDescription = trim((string) $persona->description) !== ''
            && ! ($row && $row->description_hash === $descHash && $row->description !== null);
        $needContent = $original
            && ! ($row && $row->content_hash === $contentHash && $row->content !== null);

        if ($needDescription || $needContent) {
            $body = [];
            if ($needDescription) {
                $body['descriptions'] = ['d' => (string) $persona->description];
            }
            if ($needContent) {
                $body['persona'] = $original;
            }

            $response = $this->callFastApi($user, $language, $body);

            $values = [];
            $description = $response['descriptions']['d'] ?? null;
            if ($needDescription && is_string($description) && trim($description) !== '') {
                $values['description'] = $description;
                $values['description_hash'] = $descHash;
            }
            if ($needContent && is_array($response['persona'] ?? null)) {
                $values['content'] = json_encode($response['persona'], JSON_UNESCAPED_UNICODE);
                $values['content_hash'] = $contentHash;
            }
            if ($values) {
                $row = PersonaTranslation::updateOrCreate(
                    ['persona_id' => $persona->id, 'language' => $language],
                    $values
                );
            }
        }

        $description = ($row && $row->description_hash === $descHash) ? $row->description : null;
        $data = ($row && $row->content_hash === $contentHash && $row->content)
            ? json_decode($row->content, true)
            : null;

        return [
            'description' => $description,
            'data'        => is_array($data) ? $data : null,
            'translated'  => $description !== null || is_array($data),
        ];
    }

    /** Panggil FastAPI. Gagal = [] (pemanggil memakai teks asli). */
    private function callFastApi(Authenticatable $user, string $language, array $body): array
    {
        try {
            $response = Http::withToken($this->knowledge->makeJwt($user))
                ->acceptJson()
                ->timeout(90)
                ->post($this->knowledge->fastapiUrl() . '/api/personas/translate', $body + ['language' => $language]);

            if ($response->failed()) {
                Log::warning('Terjemahan persona gagal: FastAPI ' . $response->status() . ' ' . $response->body());
                return [];
            }

            return (array) $response->json();
        } catch (Throwable $e) {
            Log::warning('Terjemahan persona gagal: ' . $e->getMessage());
            return [];
        }
    }
}