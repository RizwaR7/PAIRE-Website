<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('chat_sessions', 'language')) {
            Schema::table('chat_sessions', function (Blueprint $table) {
                // Bahasa percakapan session: 'id' | 'en'. Session lama otomatis 'id'.
                $table->string('language', 5)->default('id')->after('topology');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('chat_sessions', 'language')) {
            Schema::table('chat_sessions', function (Blueprint $table) {
                $table->dropColumn('language');
            });
        }
    }
};