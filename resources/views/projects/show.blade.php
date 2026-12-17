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

        {{-- Form unggah --}}
        <form @submit.prevent="upload()" class="mt-4 grid gap-3 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium pa-text mb-1.5">{{ __('domains.k_file', ['mb' => $maxMb]) }}</label>
                <input type="file" x-ref="file" accept=".pdf,.docx,.txt,.md" @change="onFile($event)"
                       class="block w-full text-sm pa-text file:mr-3 file:px-4 file:py-2 file:rounded-lg file:border-0 file:bg-navy-700 file:text-white file:text-sm file:font-semibold hover:file:bg-navy-800 file:cursor-pointer">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium pa-text mb-1.5">{{ __('domains.k_title_field') }}</label>
                <input type="text" maxlength="255" x-model="title"
                       class="w-full px-4 py-2.5 rounded-xl border pa-border pa-bg pa-text text-sm focus:ring-2 focus:ring-navy-500 focus:outline-none">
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
            <div class="sm:col-span-2 flex items-center gap-3">
                <button type="submit" :disabled="uploading"
                        class="px-5 py-2 rounded-xl text-sm font-semibold bg-navy-700 hover:bg-navy-800 text-white disabled:opacity-50 transition"
                        x-text="uploading ? K.uploading : K.upload"></button>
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
    'extensions'     => config('domains.upload_extensions'),
    'initial_docs'   => $documents,
    'initial_mode'   => $mode,
    'domain_label'   => $domainLabel ?: '',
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

    function projectShow() {
        const csrf = () => document.querySelector('meta[name=csrf-token]').content;

        return {
            docs: PS.initial_docs,
            mode: PS.initial_mode,
            title: '',
            share: true,
            file: null,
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

            onFile(e) {
                this.file = e.target.files[0] || null;
                this.error = '';
            },

            async upload() {
                if (this.uploading) return;
                this.error = '';

                if (!this.file) { this.error = K.choose_file; return; }
                const ext = (this.file.name.split('.').pop() || '').toLowerCase();
                if (!PS.extensions.includes(ext) && ext !== 'markdown') { this.error = K.bad_type; return; }
                if (this.file.size > PS.max_bytes) { this.error = K.too_large; return; }

                const body = new FormData();
                body.append('file', this.file);
                if (this.title.trim()) body.append('title', this.title.trim());
                body.append('is_shared', this.share ? '1' : '0');

                this.uploading = true;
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
                    this.title = '';
                    this.file = null;
                    this.$refs.file.value = '';
                    paToast(d.message || '', 'success');
                    this.schedulePolling();
                } catch (e) {
                    this.error = e.message || K.upload_failed;
                } finally {
                    this.uploading = false;
                }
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