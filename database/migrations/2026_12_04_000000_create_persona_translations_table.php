<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('persona_translations')) {
            return;
        }

        Schema::create('persona_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('persona_id');
            $table->string('language', 5);                      // bahasa tujuan: id | en
            $table->text('description')->nullable();            // deskripsi terjemahan
            $table->char('description_hash', 40)->nullable();   // sha1 deskripsi asli saat diterjemahkan
            $table->longText('content')->nullable();            // persona_json terjemahan (hanya untuk tampilan)
            $table->char('content_hash', 40)->nullable();       // sha1 persona_json asli saat diterjemahkan
            $table->timestamps();

            $table->unique(['persona_id', 'language']);
            $table->foreign('persona_id')->references('id')->on('personas')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persona_translations');
    }
};