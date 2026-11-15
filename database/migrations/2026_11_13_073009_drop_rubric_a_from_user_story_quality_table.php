<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_story_quality', function (Blueprint $table) {
            // Hapus kolom Rubrik A
            $table->dropColumn([
                'rubric_a_relevance', 
                'rubric_a_groundedness', 
                'rubric_a_traceability', 
                'rubric_a_persona_consistency', 
                'rubric_a_uncertainty', 
                'rubric_a_unsupported_count'
            ]);
        });
    }

    public function down(): void
    {
        // (Opsional) Tambahkan kembali jika rollback
    }
};