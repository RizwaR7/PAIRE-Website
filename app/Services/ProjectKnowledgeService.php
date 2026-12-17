<?php

namespace App\Services;

use App\Models\Project;
use Firebase\JWT\JWT;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Logika knowledge per project di sisi Laravel:
 * hitung dokumen, sumber aktif, JWT ke FastAPI, dan pembersihan saat project dihapus.
 */
class ProjectKnowledgeService
{
    /** Jumlah dokumen privat dan dibagikan milik satu project. */
    public function counts(int $projectId): array
    {
        $rows = DB::table('knowledge_documents')
            ->where('project_id', $projectId)
            ->selectRaw('is_shared, COUNT(*) as total')
            ->groupBy('is_shared')
            ->pluck('total', 'is_shared');

        return [
            'private' => (int) ($rows[0] ?? 0),
            'shared'  => (int) ($rows[1] ?? 0),
        ];
    }

    /** Jumlah dokumen per project untuk banyak project sekaligus (halaman daftar). */
    public function countsFor(array $projectIds): array
    {
        if (! $projectIds) {
            return [];
        }

        $out = [];
        $rows = DB::table('knowledge_documents')
            ->whereIn('project_id', $projectIds)
            ->selectRaw('project_id, is_shared, COUNT(*) as total')
            ->groupBy('project_id', 'is_shared')
            ->get();

        foreach ($rows as $row) {
            $key = $row->is_shared ? 'shared' : 'private';
            $out[$row->project_id] ??= ['private' => 0, 'shared' => 0];
            $out[$row->project_id][$key] = (int) $row->total;
        }

        return $out;
    }

    /** Daftar dokumen satu project (untuk panel dan polling status). */
    public function documents(int $projectId): array
    {
        return DB::table('knowledge_documents')
            ->where('project_id', $projectId)
            ->orderByDesc('id')
            ->get(['id', 'title', 'file_name', 'document_type', 'status', 'status_message', 'is_shared', 'language', 'uploaded_at'])
            ->map(fn ($d) => [
                'id'             => (int) $d->id,
                'title'          => $d->title ?: $d->file_name,
                'file_name'      => $d->file_name,
                'type'           => $d->document_type,
                'status'         => $d->status ?: 'ready',
                'status_message' => $d->status_message,
                'is_shared'      => (bool) $d->is_shared,
                'language'       => $d->language,
                'uploaded_at'    => $d->uploaded_at
                    ? \Carbon\Carbon::parse($d->uploaded_at)->format('d M Y H:i')
                    : '-',
            ])
            ->values()
            ->all();
    }

    /**
     * Sumber knowledge yang akan dipakai persona untuk project ini.
     * Sama dengan aturan di FastAPI: dokumen project yang berstatus ready, kalau ada.
     */
    public function activeMode(Project $project): string
    {
        $hasReady = DB::table('knowledge_documents')
            ->where('project_id', $project->id)
            ->where('status', 'ready')
            ->exists();

        return $hasReady ? 'project' : 'global';
    }

    /**
     * Hapus dokumen privat project (baris + berkas). Chunk dan embedding ikut terhapus oleh FK.
     * Dokumen yang dibagikan dibiarkan; FK mengubah project_id-nya menjadi NULL saat project dihapus.
     *
     * @return int jumlah dokumen privat yang dihapus
     */
    public function deletePrivateDocuments(Project $project): int
    {
        $docs = DB::table('knowledge_documents')
            ->where('project_id', $project->id)
            ->where('is_shared', 0)
            ->get(['id', 'file_path']);

        foreach ($docs as $doc) {
            $this->deleteStoredFile($doc->file_path);
        }

        return DB::table('knowledge_documents')
            ->whereIn('id', $docs->pluck('id')->all())
            ->delete();
    }

    /** Hapus berkas di disk 'local' (path relatif saja; path absolut milik admin tidak disentuh). */
    public function deleteStoredFile(?string $path): void
    {
        if (! $path || preg_match('/^([A-Za-z]:\\\\|\\\\|\/)/', $path)) {
            return;
        }

        try {
            Storage::disk('local')->delete($path);
        } catch (\Throwable $e) {
            Log::warning('Gagal menghapus berkas knowledge: ' . $e->getMessage(), ['path' => $path]);
        }
    }

    /** JWT untuk memanggil FastAPI atas nama user yang sedang login. */
    public function makeJwt(Authenticatable $user): string
    {
        $now = time();

        return JWT::encode([
            'user_id' => (int) $user->getAuthIdentifier(),
            'name'    => (string) data_get($user, 'name', ''),
            'role'    => (string) data_get($user, 'role', 'user'),
            'iat'     => $now,
            'exp'     => $now + 3600,
        ], config('services.fastapi.jwt_secret'), config('services.fastapi.jwt_algorithm', 'HS256'));
    }

    public function fastapiUrl(): string
    {
        return rtrim((string) config('services.fastapi.url', 'http://127.0.0.1:5000'), '/');
    }
}