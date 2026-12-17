<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\ProjectKnowledgeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Knowledge milik satu project: unggah, daftar status, hapus.
 * Pemrosesan (ekstraksi + embedding) dilakukan FastAPI di latar belakang;
 * halaman memantau kolom status lewat index().
 */
class ProjectKnowledgeController extends Controller
{
    public function __construct(private ProjectKnowledgeService $knowledge)
    {
    }

    /**
     * Daftar dokumen project (JSON) untuk panel dan polling status.
     */
    public function index(Project $project)
    {
        $this->authorizeOwner($project);

        return response()->json([
            'documents' => $this->knowledge->documents($project->id),
            'mode'      => $this->knowledge->activeMode($project),
            'counts'    => $this->knowledge->counts($project->id),
        ]);
    }

    /**
     * Unggah satu dokumen ke project.
     */
    public function store(Request $request, Project $project)
    {
        $this->authorizeOwner($project);

        $maxKb = (int) config('domains.user_upload_max_kb', 10240);

        $validated = $request->validate([
            'file'      => 'required|file|extensions:' . implode(',', config('domains.upload_extensions')) . ',markdown|max:' . $maxKb,
            'title'     => 'nullable|string|max:255',
            'is_shared' => 'nullable|boolean',
        ]);

        $file     = $validated['file'];
        $ext      = strtolower($file->getClientOriginalExtension());
        $original = $file->getClientOriginalName();
        $isShared = $request->boolean('is_shared', true);

        $relativePath = $file->storeAs('knowledge/projects/' . $project->id, Str::uuid() . '.' . $ext, 'local');
        $absolutePath = Storage::disk('local')->path($relativePath);

        if (! is_file($absolutePath)) {
            Log::error('Upload knowledge project: berkas tidak tersimpan', ['path' => $absolutePath]);

            return response()->json(['message' => __('domains.k_upload_failed')], 500);
        }

        // Domain "other" = tidak ditentukan -> dokumen disimpan tanpa domain (umum).
        $domain = $project->domain && $project->domain !== config('domains.unspecified')
            ? $project->domain
            : null;

        try {
            $response = Http::withToken($this->knowledge->makeJwt(Auth::user()))
                ->acceptJson()
                ->timeout(30)
                ->post($this->knowledge->fastapiUrl() . '/api/knowledge/upload', [
                    'file_path'        => $absolutePath,
                    'title'            => ($validated['title'] ?? null) ?: pathinfo($original, PATHINFO_FILENAME),
                    'filename'         => $original,
                    'source'           => $absolutePath,
                    'project_id'       => $project->id,
                    'is_shared'        => $isShared,
                    'domain'           => $domain,
                    'language'         => $project->knowledge_language ?: 'id',
                    'async_processing' => true,
                ]);
        } catch (\Throwable $e) {
            $this->knowledge->deleteStoredFile($relativePath);
            Log::error('Upload knowledge project gagal (' . get_class($e) . ') ke ' . $this->knowledge->fastapiUrl() . ': ' . $e->getMessage());

            $message = $e instanceof \Illuminate\Http\Client\ConnectionException
                ? __('domains.k_ai_down')
                : __('domains.k_upload_failed');

            if (config('app.debug')) {
                $message .= ' [' . class_basename($e) . ': ' . \Illuminate\Support\Str::limit($e->getMessage(), 200) . ']';
            }

            return response()->json(['message' => $message], 502);
        }

        if ($response->failed()) {
            $this->knowledge->deleteStoredFile($relativePath);
            Log::error('FastAPI upload knowledge project: ' . $response->body());

            $detail = $response->json('detail');

            return response()->json([
                'message' => is_string($detail) ? $detail : __('domains.k_upload_failed'),
            ], in_array($response->status(), [400, 403, 404, 422], true) ? $response->status() : 500);
        }

        $documentId = $response->json('document_id');

        if ($documentId) {
            // Simpan path relatif agar berkas bisa dihapus/dipratinjau lewat disk 'local'.
            DB::table('knowledge_documents')->where('id', $documentId)->update(['file_path' => $relativePath]);
        }

        return response()->json([
            'success'   => true,
            'message'   => __('domains.k_uploaded'),
            'documents' => $this->knowledge->documents($project->id),
            'mode'      => $this->knowledge->activeMode($project),
        ], 201);
    }

    /**
     * Hapus satu dokumen project (baris, chunk, embedding, berkas).
     */
    public function destroy(Project $project, int $document)
    {
        $this->authorizeOwner($project);

        $doc = DB::table('knowledge_documents')
            ->where('id', $document)
            ->where('project_id', $project->id)
            ->first();

        if (! $doc) {
            return response()->json(['message' => __('domains.k_delete_failed')], 404);
        }

        try {
            $response = Http::withToken($this->knowledge->makeJwt(Auth::user()))
                ->timeout(60)
                ->delete($this->knowledge->fastapiUrl() . '/api/knowledge/' . $doc->id);
        } catch (\Throwable $e) {
            Log::error('Delete knowledge project: koneksi ke FastAPI gagal: ' . $e->getMessage());

            return response()->json(['message' => __('domains.k_ai_down')], 502);
        }

        // 404 dari FastAPI = baris sudah tidak ada; tetap bersihkan berkasnya.
        if ($response->failed() && $response->status() !== 404) {
            Log::error('FastAPI delete knowledge project: ' . $response->body());

            return response()->json(['message' => __('domains.k_delete_failed')], 500);
        }

        $this->knowledge->deleteStoredFile($doc->file_path);

        return response()->json([
            'success'   => true,
            'message'   => __('domains.k_deleted'),
            'documents' => $this->knowledge->documents($project->id),
            'mode'      => $this->knowledge->activeMode($project),
        ]);
    }

    // ── Helper ──

    private function authorizeOwner(Project $project): void
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
    }
}