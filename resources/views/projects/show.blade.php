@extends('layouts.dashboard')

@section('header', $project->name)

@section('content')
@php
    $domainLabel = $project->domain ? __('domains.labels.' . $project->domain) : null;
    $langLabel   = __('domains.languages.' . ($project->knowledge_language ?: 'id'));
    $maxMb       = (int) round(config('domains.user_upload_max_kb', 10240) / 1024);

    $private = (int) ($counts['private'] ?? 0);
    $shared  = (int) ($counts['shared'] ?? 0);
    if ($private && $shared)      $deleteNote = __('domains.delete_note_both', ['private' => $private, 'shared' => $shared]);
    elseif ($private)             $deleteNote = __('domains.delete_note_private', ['private' => $private]);
    elseif ($shared)              $deleteNote = __('domains.delete_note_shared', ['shared' => $shared]);
    else                          $deleteNote = '';
@endphp

<style>@keyframes pa-spin { to { transform: rotate(360deg); } }</style>
<div x-data="projectShow()" class="max-w-4xl mx-auto">

    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-sm pa-muted hover:text-[var(--text-main)] mb-4 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        {{ __('projects.back') }}
    </a>

    {{-- Header project --}}
    <div class="pa-surface border pa-border rounded-2xl p-6 shadow-sm mb-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="flex items-start gap-3 min-w-0">
                <span class="w-12 h-12 shrink-0 rounded-xl bg-navy-600 text-white flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
                </span>
                <div class="min-w-0">
                    <h2 class="text-xl font-display font-bold pa-text break-words">{{ $project->name }}</h2>
                    <div class="flex flex-wrap gap-1.5 mt-1.5">
                        @if ($domainLabel)
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-navy-100 text-navy-800 dark:bg-navy-800 dark:text-navy-200">{{ $domainLabel }}</span>
                        @endif
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border pa-border pa-muted">{{ $langLabel }}</span>
                    </div>
                    <p class="text-sm pa-muted mt-2 whitespace-pre-line break-words">{{ $project->description ?: __('projects.no_description') }}</p>
                    @if ($project->goal)
                        <p class="text-sm pa-text mt-2 whitespace-pre-line break-words"><span class="font-semibold">{{ __('domains.field_goal') }}:</span> {{ $project->goal }}</p>
                    @endif
                </div>
            </div>
            <div class="flex gap-2 shrink-0">
                <a href="{{ route('projects.edit', $project->id) }}" class="px-3 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)] transition">{{ __('projects.edit') }}</a>
                <button type="button" @click="removeProject()" class="px-3 py-2 rounded-xl text-sm font-semibold border border-red-400/60 text-red-500 hover:bg-red-500/10 transition">{{ __('projects.delete') }}</button>
            </div>
        </div>

        <div class="mt-5 pt-4 border-t pa-border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-xs pa-muted max-w-md">{{ __('projects.memory_note') }}</p>
            <a href="{{ route('sessions.index', ['project' => $project->id]) }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold shadow transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                {{ __('projects.new_session') }}
            </a>
        </div>
    </div>

    {{-- Knowledge project --}}
    <div class="pa-surface border pa-border rounded-2xl p-6 shadow-sm mb-6">
        <h3 class="text-base font-display font-bold pa-text">{{ __('domains.k_title') }}</h3>
        <p class="text-xs pa-muted mt-1 max-w-2xl">{{ __('domains.k_intro') }}</p>

        <p class="mt-3 inline-block text-xs font-semibold px-3 py-1 rounded-full"
           :class="mode === 'project' ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' : 'bg-navy-100 text-navy-800 dark:bg-navy-800 dark:text-navy-200'"
           x-text="mode === 'project' ? K.mode_project : K.mode_global"></p>

        {{-- Form unggah (banyak berkas sekaligus) --}}
        <form @submit.prevent="upload()" class="mt-4 grid gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium pa-text mb-1.5">{{ __('domains.k_file', ['mb' => $maxMb]) }}</label>
                <div @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="onDrop($event)"
                     class="rounded-xl border-2 border-dashed p-5 text-center transition"
                     :class="dragging ? 'border-navy-500 bg-[var(--hover)]' : 'pa-border'">
                    <p class="text-sm pa-text" x-text="M.drop"></p>
                    <p class="text-xs pa-muted mt-1" x-text="M.hint.replace(':n', PS.max_batch).replace(':mb', PS.max_mb)"></p>
                    <button type="button" @click="$refs.file.click()" :disabled="uploading"
                            class="mt-3 px-4 py-2 rounded-lg bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold disabled:opacity-50 transition"
                            x-text="M.choose"></button>
                    <input type="file" x-ref="file" multiple accept=".pdf,.docx,.txt,.md" class="hidden" @change="onFile($event)">
                </div>
            </div>

            {{-- Daftar berkas yang akan diunggah --}}
            <div class="sm:col-span-2" x-show="files.length" x-cloak>
                <template x-for="f in files" :key="f.id">
                    <div class="flex items-center justify-between gap-3 py-2 border-b pa-border last:border-0">
                        <div class="min-w-0">
                            <p class="text-sm pa-text truncate" x-text="f.name"></p>
                            <p class="text-[11px] pa-muted" x-text="sizeLabel(f.size)"></p>
                            <p x-show="f.state === 'failed' && f.error" x-cloak class="text-[11px] text-red-500 break-words" x-text="f.error"></p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span x-show="f.state === 'uploading'" x-cloak class="inline-block w-3.5 h-3.5 rounded-full border-2 border-[var(--border)]" style="border-top-color: var(--accent); animation: pa-spin .8s linear infinite"></span>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full"
                                  :class="{
                                      'bg-navy-100 text-navy-800 dark:bg-navy-800 dark:text-navy-200': f.state === 'queued',
                                      'bg-amber-500/15 text-amber-600 dark:text-amber-400': f.state === 'uploading',
                                      'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400': f.state === 'done',
                                      'bg-red-500/15 text-red-600 dark:text-red-400': f.state === 'failed',
                                  }"
                                  x-text="M['st_' + f.state]"></span>
                            <button type="button" x-show="f.state === 'failed' && !f.invalid && !uploading" x-cloak @click="retryFile(f)"
                                    class="text-[11px] font-semibold px-2 py-0.5 rounded-lg border pa-border pa-text hover:bg-[var(--hover)]" x-text="M.retry"></button>
                            <button type="button" x-show="f.state !== 'uploading'" @click="removeFile(f)" :title="M.remove"
                                    class="p-1 rounded-lg pa-muted hover:text-red-500 hover:bg-red-500/10 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-sm font-medium pa-text mb-1.5">{{ __('domains.k_title_field') }}</label>
                <input type="text" maxlength="255" x-model="title" :disabled="queuedCount > 1"
                       class="w-full px-4 py-2.5 rounded-xl border pa-border pa-bg pa-text text-sm focus:ring-2 focus:ring-navy-500 focus:outline-none disabled:opacity-50">
                <p x-show="queuedCount > 1" x-cloak class="text-xs pa-muted mt-1" x-text="M.title_note"></p>
            </div>
            <div class="sm:col-span-2">
                <label class="inline-flex items-start gap-2 cursor-pointer">
                    <input type="checkbox" x-model="share" class="mt-1 rounded border-gray-300 text-navy-700 focus:ring-navy-500">
                    <span>
                        <span class="block text-sm font-medium pa-text">{{ __('domains.k_share') }}</span>
                        <span class="block text-xs pa-muted">{{ __('domains.k_share_hint') }}</span>
                    </span>
                </label>
            </div>
            <div class="sm:col-span-2 flex flex-wrap items-center gap-3">
                <button type="submit" :disabled="uploading"
                        class="px-5 py-2 rounded-xl text-sm font-semibold bg-navy-700 hover:bg-navy-800 text-white disabled:opacity-50 transition"
                        x-text="uploading ? M.uploading_n.replace(':done', batchDone).replace(':total', batchTotal)
                                : (queuedCount > 1 ? M.upload_n.replace(':n', queuedCount) : K.upload)"></button>
                <button type="button" x-show="files.length && !uploading" x-cloak @click="files = []"
                        class="px-3 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)] transition" x-text="M.clear"></button>
                <p x-show="error" x-cloak class="text-sm text-red-500" x-text="error"></p>
            </div>
        </form>

        {{-- Daftar dokumen --}}
        <div class="mt-6 border-t pa-border pt-4">
            <p x-show="!docs.length" x-cloak class="text-sm pa-muted">{{ __('domains.k_empty') }}</p>

            <template x-for="d in docs" :key="d.id">
                <div class="flex items-center justify-between gap-3 py-2.5 border-b pa-border last:border-0">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold pa-text truncate" x-text="d.title"></p>
                        <p class="text-[11px] pa-muted truncate">
                            <span x-text="d.file_name"></span> · <span x-text="d.uploaded_at"></span>
                        </p>
                        <p x-show="d.status === 'failed' && d.status_message" x-cloak class="text-[11px] text-red-500 mt-0.5 break-words" x-text="d.status_message"></p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border pa-border pa-muted"
                              x-text="d.is_shared ? K.shared : K.private"></span>
                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full"
                              :class="{
                                  'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400': d.status === 'ready',
                                  'bg-amber-500/15 text-amber-600 dark:text-amber-400': d.status === 'processing',
                                  'bg-red-500/15 text-red-600 dark:text-red-400': d.status === 'failed',
                              }"
                              x-text="K['status_' + d.status] || d.status"></span>
                        <button type="button" @click="removeDoc(d)" class="p-1.5 rounded-lg text-red-500 hover:bg-red-500/10 transition" :title="K.delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Daftar session --}}
    <h3 class="text-sm font-semibold uppercase tracking-wider pa-muted mb-3">{{ __('projects.sessions_title') }} ({{ $sessions->count() }})</h3>

    @forelse ($sessions as $s)
        <a href="{{ route('sessions.show', $s->id) }}"
           class="pa-surface border pa-border rounded-xl px-4 py-3 mb-2 flex items-center justify-between gap-3 hover:shadow-md transition">
            <div class="flex items-center gap-3 min-w-0">
                @if ($s->is_pinned)
                    <svg class="w-4 h-4 shrink-0 pa-accent" fill="currentColor" viewBox="0 0 24 24"><path d="M16 9V4l1 0c.55 0 1-.45 1-1s-.45-1-1-1H7c-.55 0-1 .45-1 1s.45 1 1 1l1 0v5c0 1.66-1.34 3-3 3v2h5.97v7l1 1 1-1v-7H19v-2c-1.66 0-3-1.34-3-3z"/></svg>
                @else
                    <svg class="w-4 h-4 shrink-0 pa-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                @endif
                <div class="min-w-0">
                    <p class="text-sm font-semibold pa-text truncate">{{ $s->title ?: __('projects.untitled') }}</p>
                    <p class="text-xs pa-muted">{{ __('projects.messages_count', ['n' => $s->messages_count]) }} · {{ $s->updated_at?->diffForHumans() }}</p>
                </div>
            </div>
            <span class="shrink-0 text-[11px] font-semibold px-2.5 py-1 rounded-full bg-navy-100 text-navy-800 dark:bg-navy-800 dark:text-navy-200">{{ strtoupper($s->topology ?? 't1') }}</span>
        </a>
    @empty
        <div class="pa-surface border pa-border rounded-xl p-8 text-center text-sm pa-muted">
            {{ __('projects.no_sessions') }}
        </div>
    @endforelse
</div>

<script type="application/json" id="project-show-i18n">
{!! json_encode([
    'project_name'   => $project->name,
    'delete_confirm' => __('projects.delete_confirm'),
    'delete_failed'  => __('projects.delete_failed'),
    'delete_note'    => $deleteNote,
    'sessions_total' => $sessions->count(),
    'destroy_url'    => route('projects.destroy', $project->id),
    'index_url'      => route('projects.index'),
    'knowledge_url'  => route('projects.knowledge.index', $project->id),
    'delete_doc_url' => route('projects.knowledge.destroy', [$project->id, '__ID__']),
    'max_bytes'      => (int) config('domains.user_upload_max_kb', 10240) * 1024,
    'max_mb'         => $maxMb,
    'max_batch'      => 30,
    'extensions'     => config('domains.upload_extensions'),
    'initial_docs'   => $documents,
    'initial_mode'   => $mode,
    'domain_label'   => $domainLabel ?: '',
    'm' => trans('knowledge_multi'),
    'k' => [
        'mode_project'  => __('domains.k_mode_project'),
        'mode_global'   => __('domains.k_mode_global', ['domain' => $domainLabel ?: __('domains.labels.other')]),
        'upload'        => __('domains.k_upload'),
        'uploading'     => __('domains.k_uploading'),
        'shared'        => __('domains.k_shared'),
        'private'       => __('domains.k_private'),
        'status_processing' => __('domains.k_status_processing'),
        'status_ready'  => __('domains.k_status_ready'),
        'status_failed' => __('domains.k_status_failed'),
        'delete'        => __('domains.k_delete'),
        'delete_confirm'=> __('domains.k_delete_confirm'),
        'choose_file'   => __('domains.k_choose_file'),
        'too_large'     => __('domains.k_too_large', ['mb' => $maxMb]),
        'bad_type'      => __('domains.k_bad_type'),
        'upload_failed' => __('domains.k_upload_failed'),
        'delete_failed' => __('domains.k_delete_failed'),
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
</script>

<script>
    const PS = JSON.parse(document.getElementById('project-show-i18n').textContent);
    const K = PS.k;
    const M = PS.m;

    function projectShow() {
        const csrf = () => document.querySelector('meta[name=csrf-token]').content;

        return {
            docs: PS.initial_docs,
            mode: PS.initial_mode,
            title: '',
            share: true,
            files: [], dragging: false, seq: 0, batchDone: 0, batchTotal: 0,
            uploading: false,
            error: '',
            timer: null,

            init() {
                this.schedulePolling();
            },

            // Selama ada dokumen "processing", cek status tiap 4 detik.
            schedulePolling() {
                clearTimeout(this.timer);
                if (!this.docs.some(d => d.status === 'processing')) return;
                this.timer = setTimeout(() => this.refresh(), 4000);
            },

            async refresh() {
                try {
                    const res = await fetch(PS.knowledge_url, { headers: { 'Accept': 'application/json' } });
                    if (res.ok) {
                        const d = await res.json();
                        this.docs = d.documents;
                        this.mode = d.mode;
                    }
                } catch (e) { /* abaikan, coba lagi di putaran berikut */ }
                this.schedulePolling();
            },

            get queuedCount() { return this.files.filter(f => f.state === 'queued').length; },

            sizeLabel(bytes) {
                return bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
            },

            /* Masukkan berkas ke daftar; yang tidak lolos pemeriksaan ditandai gagal dengan alasannya. */
            addFiles(list) {
                this.error = '';
                for (const file of Array.from(list || [])) {
                    if (this.files.some(f => f.name === file.name && f.size === file.size && f.state !== 'done')) continue;
                    if (this.files.filter(f => f.state === 'queued').length >= PS.max_batch) {
                        this.error = M.too_many.replace(':n', PS.max_batch);
                        break;
                    }
                    const ext = (file.name.split('.').pop() || '').toLowerCase();
                    let err = '';
                    if (!PS.extensions.includes(ext) && ext !== 'markdown') err = K.bad_type;
                    else if (file.size > PS.max_bytes) err = K.too_large;
                    else if (file.size === 0) err = M.empty;
                    this.files.push({
                        id: ++this.seq, file, name: file.name, size: file.size,
                        state: err ? 'failed' : 'queued', error: err, invalid: !!err,
                    });
                }
            },
            onFile(e) { this.addFiles(e.target.files); e.target.value = ''; },
            onDrop(e) { this.dragging = false; if (!this.uploading) this.addFiles(e.dataTransfer.files); },
            removeFile(f) { if (f.state !== 'uploading') this.files = this.files.filter(x => x.id !== f.id); },
            retryFile(f) { f.state = 'queued'; f.error = ''; },

            /* Unggah satu per satu; satu berkas gagal tidak menghentikan yang lain. */
            async upload() {
                if (this.uploading) return;
                this.error = '';

                const queue = this.files.filter(f => f.state === 'queued');
                if (!queue.length) { this.error = K.choose_file; return; }

                const useTitle = queue.length === 1 && this.title.trim() ? this.title.trim() : '';
                this.uploading = true;
                this.batchDone = 0; this.batchTotal = queue.length;
                let ok = 0, fail = 0, lastMsg = '';

                for (const f of queue) {
                    f.state = 'uploading';
                    const body = new FormData();
                    body.append('file', f.file);
                    if (useTitle) body.append('title', useTitle);
                    body.append('is_shared', this.share ? '1' : '0');

                    try {
                        const res = await fetch(PS.knowledge_url, {
                            method: 'POST',
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
                            body,
                        });
                        const d = await res.json().catch(() => ({}));
                        if (!res.ok) {
                            const first = d.errors ? Object.values(d.errors)[0][0] : null;
                            throw new Error(first || d.message || K.upload_failed);
                        }
                        this.docs = d.documents;
                        this.mode = d.mode;
                        lastMsg = d.message || '';
                        f.state = 'done';
                        ok++;
                    } catch (e) {
                        f.state = 'failed';
                        f.error = e.message || K.upload_failed;
                        fail++;
                    }
                    this.batchDone++;
                }

                this.uploading = false;
                if (ok) {
                    this.title = '';
                    this.schedulePolling();
                    setTimeout(() => { this.files = this.files.filter(f => f.state !== 'done'); }, 4000);
                }
                if (ok && !fail) paToast(ok === 1 && lastMsg ? lastMsg : M.done_n.replace(':n', ok), 'success');
                else if (ok && fail) paToast(M.partial.replace(':ok', ok).replace(':fail', fail), 'error');
            },

            async removeDoc(doc) {
                const ok = await paConfirm({ message: K.delete_confirm.replace(':title', doc.title) });
                if (!ok) return;

                try {
                    const res = await fetch(PS.delete_doc_url.replace('__ID__', doc.id), {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
                    });
                    const d = await res.json().catch(() => ({}));
                    if (!res.ok) throw new Error(d.message || K.delete_failed);

                    this.docs = d.documents;
                    this.mode = d.mode;
                    paToast(d.message || '', 'success');
                    this.schedulePolling();
                } catch (e) {
                    paToast(e.message || K.delete_failed, 'error');
                }
            },

            async removeProject() {
                let message = PS.delete_confirm.replace(':name', PS.project_name).replace(':n', PS.sessions_total);
                if (PS.delete_note) message += '\n\n' + PS.delete_note;

                const ok = await paConfirm({ message });
                if (!ok) return;

                try {
                    const res = await fetch(PS.destroy_url, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
                    });
                    const d = await res.json().catch(() => ({}));
                    if (!res.ok) throw new Error(d.message || PS.delete_failed);

                    paToast(d.message || '', 'success');
                    setTimeout(() => { window.location.href = PS.index_url; }, 700);
                } catch (e) {
                    paToast(e.message || PS.delete_failed, 'error');
                }
            },
        };
    }
</script>
@endsection