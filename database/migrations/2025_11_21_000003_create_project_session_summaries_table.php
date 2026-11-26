<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_session_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->onDelete('cascade');
            $table->foreignId('session_id')
                  ->constrained('chat_sessions')
                  ->onDelete('cascade');
            $table->text('summary');
            $table->unsignedInteger('turn_from');
            $table->unsignedInteger('turn_to');
            $table->unsignedInteger('turn_count');
            $table->timestamps();

            // Index untuk query cepat
            $table->index('project_id');
            $table->index(['session_id', 'turn_from']);
            $table->index('updated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_session_summaries');
    }
};