<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fase 1: domain + cakupan knowledge.
 *
 * - projects            : domain, goal, knowledge_language
 * - personas            : domain
 * - knowledge_documents : project_id, uploaded_by, is_shared, domain, language,
 *                         status, status_message, processed_at
 *
 * Aman dijalankan ulang: setiap kolom dicek dulu. Data lama tidak berubah, kecuali
 * pengisian awal domain project dan persona yang sudah ada menjadi "agriculture".
 * Dokumen knowledge lama tetap tanpa domain (umum), global, dan berstatus "ready".
 */
return new class extends Migration
{
    private const DEFAULT_DOMAIN = 'agriculture';

    public function up(): void
    {
        // ── projects ──
        if (Schema::hasTable('projects')) {
            Schema::table('projects', function (Blueprint $table) {
                if (! Schema::hasColumn('projects', 'domain')) {
                    $table->string('domain', 50)->nullable()->after('description');
                }
                if (! Schema::hasColumn('projects', 'goal')) {
                    $table->text('goal')->nullable()->after('domain');
                }
                if (! Schema::hasColumn('projects', 'knowledge_language')) {
                    $table->string('knowledge_language', 5)->default('id')->after('goal');
                }
            });

            DB::table('projects')->whereNull('domain')->update(['domain' => self::DEFAULT_DOMAIN]);
        }

        // ── personas ──
        if (Schema::hasTable('personas')) {
            Schema::table('personas', function (Blueprint $table) {
                if (! Schema::hasColumn('personas', 'domain')) {
                    $table->string('domain', 50)->nullable();
                }
            });

            DB::table('personas')->whereNull('domain')->update(['domain' => self::DEFAULT_DOMAIN]);
        }

        // ── knowledge_documents ──
        if (Schema::hasTable('knowledge_documents')) {
            $hadProject = Schema::hasColumn('knowledge_documents', 'project_id');
            $hadUploader = Schema::hasColumn('knowledge_documents', 'uploaded_by');

            Schema::table('knowledge_documents', function (Blueprint $table) {
                if (! Schema::hasColumn('knowledge_documents', 'project_id')) {
                    $table->unsignedBigInteger('project_id')->nullable();
                }
                if (! Schema::hasColumn('knowledge_documents', 'uploaded_by')) {
                    $table->unsignedBigInteger('uploaded_by')->nullable();
                }
                if (! Schema::hasColumn('knowledge_documents', 'is_shared')) {
                    $table->boolean('is_shared')->default(true);
                }
                if (! Schema::hasColumn('knowledge_documents', 'domain')) {
                    $table->string('domain', 50)->nullable();
                }
                if (! Schema::hasColumn('knowledge_documents', 'language')) {
                    $table->string('language', 5)->default('id');
                }
                if (! Schema::hasColumn('knowledge_documents', 'status')) {
                    $table->string('status', 20)->default('ready');
                }
                if (! Schema::hasColumn('knowledge_documents', 'status_message')) {
                    $table->text('status_message')->nullable();
                }
                if (! Schema::hasColumn('knowledge_documents', 'processed_at')) {
                    $table->timestamp('processed_at')->nullable();
                }
            });

            // Indeks dan foreign key hanya ditambah saat kolomnya baru dibuat di sini.
            if (! $hadProject) {
                Schema::table('knowledge_documents', function (Blueprint $table) {
                    $table->index(['project_id', 'status'], 'idx_kd_project_status');
                    $table->index(['is_shared', 'status'], 'idx_kd_shared_status');
                    // Project dihapus: baris dokumen yang dibagikan tetap ada (project_id jadi NULL).
                    // Dokumen privat dihapus oleh aplikasi sebelum project dihapus.
                    $table->foreign('project_id', 'fk_kd_project')
                        ->references('id')->on('projects')->nullOnDelete();
                });
            }

            if (! $hadUploader) {
                Schema::table('knowledge_documents', function (Blueprint $table) {
                    $table->foreign('uploaded_by', 'fk_kd_uploaded_by')
                        ->references('id')->on('users')->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('knowledge_documents')) {
            Schema::table('knowledge_documents', function (Blueprint $table) {
                if (Schema::hasColumn('knowledge_documents', 'project_id')) {
                    $table->dropForeign('fk_kd_project');
                    $table->dropIndex('idx_kd_project_status');
                    $table->dropIndex('idx_kd_shared_status');
                }
                if (Schema::hasColumn('knowledge_documents', 'uploaded_by')) {
                    $table->dropForeign('fk_kd_uploaded_by');
                }
            });

            $columns = array_values(array_filter(
                ['project_id', 'uploaded_by', 'is_shared', 'domain', 'language', 'status', 'status_message', 'processed_at'],
                fn ($c) => Schema::hasColumn('knowledge_documents', $c)
            ));
            if ($columns) {
                Schema::table('knowledge_documents', fn (Blueprint $table) => $table->dropColumn($columns));
            }
        }

        if (Schema::hasTable('personas') && Schema::hasColumn('personas', 'domain')) {
            Schema::table('personas', fn (Blueprint $table) => $table->dropColumn('domain'));
        }

        if (Schema::hasTable('projects')) {
            $columns = array_values(array_filter(
                ['domain', 'goal', 'knowledge_language'],
                fn ($c) => Schema::hasColumn('projects', $c)
            ));
            if ($columns) {
                Schema::table('projects', fn (Blueprint $table) => $table->dropColumn($columns));
            }
        }
    }
};