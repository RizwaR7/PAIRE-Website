<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Support\Domains;
use Firebase\JWT\JWT;

class KnowledgeController extends Controller
{
    public function index()
    {
        return view('admin.knowledge.index');
    }

    public function fetchData(Request $request)
    {
        $query = DB::table('knowledge_documents as kd')
            ->leftJoin('knowledge_chunks as kc', 'kc.document_id', '=', 'kd.id')
            ->leftJoin('projects as p', 'p.id', '=', 'kd.project_id')
            ->leftJoin('users as u', 'u.id', '=', 'kd.uploaded_by')
            ->select(
                'kd.id',
                'kd.title',
                'kd.file_name',
                'kd.file_path',
                'kd.document_type',
                'kd.uploaded_at',
                'kd.domain',
                'kd.language',
                'kd.is_shared',
                'kd.status',
                'kd.status_message',
                'p.name as project_name',
                'u.name as owner_name',
                DB::raw('COUNT(kc.id) as total_chunks')
            )
            ->groupBy(
                'kd.id', 'kd.title', 'kd.file_name', 'kd.file_path', 'kd.document_type', 'kd.uploaded_at',
                'kd.domain', 'kd.language', 'kd.is_shared', 'kd.status', 'kd.status_message',
                'p.name', 'u.name'
            )
            ->orderByDesc('kd.id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kd.title', 'like', "%{$search}%")
                  ->orWhere('kd.file_name', 'like', "%{$search}%")
                  ->orWhere('p.name', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate(15);

        $data = collect($paginator->items())->map(fn($d) => [
            'id' => $d->id,
            'title' => $d->title,
            'file_name' => $d->file_name,
            'file_path' => $d->file_path,
            'document_type' => $d->document_type,
            'total_chunks' => (int) $d->total_chunks,
            'domain' => $d->domain,
            'language' => $d->language ?: 'id',
            'is_shared' => (bool) $d->is_shared,
            'status' => $d->status ?: 'ready',
            'status_message' => $d->status_message,
            'project_name' => $d->project_name,
            'owner_name' => $d->owner_name,
            'uploaded_at' => $d->uploaded_at
                ? \Carbon\Carbon::parse($d->uploaded_at)->format('d M Y H:i')
                : '-',
        ]);

        return response()->json([
            'data' => $data,
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'total' => $paginator->total(),
        ]);
    }

    public function upload(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:pdf,docx,txt,md,markdown|max:51200',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            // Unggahan admin selalu global. Domain kosong = Umum (semua domain).
            'domain' => ['nullable', 'string', \Illuminate\Validation\Rule::in(Domains::slugs())],
            'language' => ['nullable', 'string', \Illuminate\Validation\Rule::in(config('domains.languages'))],
        ]);

        $file = $validated['file'];
        $ext = strtolower($file->getClientOriginalExtension());
        $uuid = Str::uuid()->toString();
        $storedName = $uuid . '.' . $ext;

        // Simpan via disk 'local' (root = storage/app/private)
        $relativePath = $file->storeAs('knowledge', $storedName, 'local');
        $absolutePath = Storage::disk('local')->path($relativePath);

        if (!is_file($absolutePath)) {
            Log::error('Upload knowledge: file tidak tersimpan', [
                'relative_path' => $relativePath,
                'absolute_path' => $absolutePath,
            ]);
            return response()->json([
                'error' => 'File gagal disimpan di server.',
            ], 500);
        }

        $jwt = $this->makeJwt();
        $fastapiUrl = config('services.fastapi.url', 'http://127.0.0.1:5000');

        try {
            $response = Http::withToken($jwt)
                ->timeout(600)
                ->post($fastapiUrl . '/api/knowledge/upload', [
                    'file_path' => $absolutePath,
                    'title' => ($validated['title'] ?? null) ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                    'description' => $validated['description'] ?? null,
                    'source' => $absolutePath,
                    'filename' => $file->getClientOriginalName(),
                    'is_shared' => true,
                    'domain' => ($validated['domain'] ?? null) ?: null,
                    'language' => ($validated['language'] ?? null) ?: 'id',
                ]);

            if ($response->failed()) {
                Storage::disk('local')->delete($relativePath);
                Log::error('FastAPI upload knowledge error: ' . $response->body());
                return response()->json([
                    'error' => 'Gagal memproses dokumen: ' . ($response->json('detail') ?? $response->body()),
                ], 500);
            }

            $result = $response->json();

            DB::table('knowledge_documents')
                ->where('id', $result['document_id'])
                ->update(['file_path' => $relativePath]);

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil diupload dan diproses.',
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            Storage::disk('local')->delete($relativePath);
            Log::error('Upload knowledge connection error: ' . $e->getMessage());
            return response()->json(['error' => 'Koneksi ke server AI terputus.'], 500);
        }
    }

    public function preview(int $id)
    {
        $doc = DB::table('knowledge_documents')->where('id', $id)->first();

        if (!$doc || !$doc->file_path) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        $path = $doc->file_path;
        $absolute = null;

        if (preg_match('/^([A-Za-z]:\\\\|\\\\|\/)/', $path)) {
            $absolute = $path;
        } else {
            $absolute = Storage::disk('local')->path($path);
        }

        if (!is_file($absolute)) {
            abort(404, 'File fisik tidak tersedia. Silakan upload ulang.');
        }

        return response()->file($absolute, [
            'Content-Type' => $doc->document_type === 'pdf' ? 'application/pdf' : 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . ($doc->file_name ?: basename($absolute)) . '"',
        ]);
    }

    public function destroy(int $id)
    {
        $doc = DB::table('knowledge_documents')->where('id', $id)->first();

        if (!$doc) {
            return response()->json(['error' => 'Dokumen tidak ditemukan.'], 404);
        }

        $jwt = $this->makeJwt();
        $fastapiUrl = config('services.fastapi.url', 'http://127.0.0.1:5000');

        try {
            $response = Http::withToken($jwt)
                ->timeout(60)
                ->delete($fastapiUrl . '/api/knowledge/' . $id);

            if ($response->failed()) {
                Log::error('FastAPI delete knowledge error: ' . $response->body());
                return response()->json([
                    'error' => 'Gagal menghapus dokumen: ' . ($response->json('detail') ?? $response->body()),
                ], $response->status() === 404 ? 404 : 500);
            }
        } catch (\Exception $e) {
            Log::error('Delete knowledge connection error: ' . $e->getMessage());
            return response()->json(['error' => 'Koneksi ke server AI terputus.'], 500);
        }

        if ($doc->file_path && !preg_match('/^([A-Za-z]:\\\\|\\\\|\/)/', $doc->file_path)) {
            Storage::disk('local')->delete($doc->file_path);
        }

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil dihapus.',
        ]);
    }

    private function makeJwt(): string
    {
        $user = Auth::user();
        $now = time();
        return JWT::encode([
            'user_id' => (int) $user->id,
            'name'    => (string) $user->name,
            'role'    => $user->role ?? 'admin',
            'iat'     => $now,
            'exp'     => $now + 3600,
        ], config('services.fastapi.jwt_secret'), config('services.fastapi.jwt_algorithm', 'HS256'));
    }
}