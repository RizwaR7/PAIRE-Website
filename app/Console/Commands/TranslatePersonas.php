<?php

namespace App\Console\Commands;

use App\Services\PersonaTranslationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TranslatePersonas extends Command
{
    protected $signature = 'personas:translate {--language=* : id dan/atau en (default: keduanya)}';

    protected $description = 'Terjemahkan deskripsi dan isi semua persona aktif (untuk tampilan) lalu simpan di cache.';

    public function handle(PersonaTranslationService $service): int
    {
        $admin = $service->systemUser();
        if (! $admin) {
            $this->error('Tidak ada user admin untuk memanggil FastAPI.');
            return self::FAILURE;
        }

        $languages = $this->option('language') ?: ['id', 'en'];

        foreach (DB::table('personas')->where('is_active', 1)->orderBy('id')->get() as $persona) {
            $original = json_decode((string) $persona->persona_json, true);
            foreach ($languages as $language) {
                $result = $service->forDetail($persona, is_array($original) ? $original : null, $language, $admin);
                $this->line(sprintf('#%d %s [%s] %s', $persona->id, $persona->name, $language, $result['translated'] ? 'ok' : 'gagal/asli'));
            }
        }

        return self::SUCCESS;
    }
}