<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Waktu "Sesi Selesai" (diisi saat pengguna memilih Akhiri di pop-up).
 * Kosong = sesi belum diakhiri secara eksplisit; transkrip lalu memakai waktu pesan terakhir.
 * Dijaga dengan hasColumn supaya aman bila kolom sudah ada di database.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('chat_sessions', 'ended_at')) {
            Schema::table('chat_sessions', function (Blueprint $table) {
                $table->timestamp('ended_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('chat_sessions', 'ended_at')) {
            Schema::table('chat_sessions', function (Blueprint $table) {
                $table->dropColumn('ended_at');
            });
        }
    }
};