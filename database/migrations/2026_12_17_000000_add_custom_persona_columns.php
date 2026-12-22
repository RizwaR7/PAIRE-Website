<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fondasi persona buatan user (berbasis knowledge project).
 *
 * - personas            : user_id, project_id, source, criteria, provenance
 * - knowledge_documents : source_metadata
 *
 * Aman dijalankan ulang (setiap kolom dicek dulu). Semua kolom baru nullable atau
 * punya default, jadi kode lama (Laravel maupun FastAPI) tetap berjalan apa adanya.
 * Persona yang sudah ada otomatis bernilai source = 'admin'.
 *
 * Sengaja TANPA foreign key: persona custom dibersihkan oleh aplikasi saat project
 * dihapus, supaya urutan hapus session/persona yang sekarang berjalan tidak berubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('personas')) {
            Schema::table('personas', function (Blueprint $table) {
                if (! Schema::hasColumn('personas', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable();
                }
                if (! Schema::hasColumn('personas', 'project_id')) {
                    $table->unsignedBigInteger('project_id')->nullable();
                }
                if (! Schema::hasColumn('personas', 'source')) {
                    $table->string('source', 20)->default('admin');
                }
                if (! Schema::hasColumn('personas', 'criteria')) {
                    $table->json('criteria')->nullable();
                }
                if (! Schema::hasColumn('personas', 'provenance')) {
                    $table->json('provenance')->nullable();
                }
            });

            if (! $this->hasIndex('personas', 'idx_personas_owner')) {
                Schema::table('personas', fn (Blueprint $table) => $table->index(['source', 'user_id'], 'idx_personas_owner'));
            }
            if (! $this->hasIndex('personas', 'idx_personas_project')) {
                Schema::table('personas', fn (Blueprint $table) => $table->index('project_id', 'idx_personas_project'));
            }
        }

        if (Schema::hasTable('knowledge_documents')) {
            Schema::table('knowledge_documents', function (Blueprint $table) {
                if (! Schema::hasColumn('knowledge_documents', 'source_metadata')) {
                    $table->json('source_metadata')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('personas')) {
            if ($this->hasIndex('personas', 'idx_personas_owner')) {
                Schema::table('personas', fn (Blueprint $table) => $table->dropIndex('idx_personas_owner'));
            }
            if ($this->hasIndex('personas', 'idx_personas_project')) {
                Schema::table('personas', fn (Blueprint $table) => $table->dropIndex('idx_personas_project'));
            }

            $columns = array_values(array_filter(
                ['user_id', 'project_id', 'source', 'criteria', 'provenance'],
                fn ($c) => Schema::hasColumn('personas', $c)
            ));
            if ($columns) {
                Schema::table('personas', fn (Blueprint $table) => $table->dropColumn($columns));
            }
        }

        if (Schema::hasTable('knowledge_documents') && Schema::hasColumn('knowledge_documents', 'source_metadata')) {
            Schema::table('knowledge_documents', fn (Blueprint $table) => $table->dropColumn('source_metadata'));
        }
    }

    private function hasIndex(string $table, string $index): bool
    {
        foreach (Schema::getIndexes($table) as $row) {
            if (($row['name'] ?? null) === $index) {
                return true;
            }
        }

        return false;
    }
};