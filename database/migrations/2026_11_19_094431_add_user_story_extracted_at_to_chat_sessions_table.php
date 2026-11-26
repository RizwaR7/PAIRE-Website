<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chat_sessions', function (Blueprint $table) {
            $table->timestamp('user_story_extracted_at')->nullable()->after('user_story_count');
        });

        // Backfill: data lama pakai updated_at sebagai fallback
        \DB::table('chat_sessions')
            ->whereNotNull('user_story_count')
            ->where('user_story_count', '>', 0)
            ->whereNull('user_story_extracted_at')
            ->update(['user_story_extracted_at' => \DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('chat_sessions', function (Blueprint $table) {
            $table->dropColumn('user_story_extracted_at');
        });
    }
};