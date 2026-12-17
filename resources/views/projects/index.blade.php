@extends('layouts.dashboard')

@section('header', __('projects.title'))

@section('content')
@php
    // Catatan di dialog hapus: dokumen privat ikut terhapus, dokumen yang dibagikan tetap di global.
    $deleteNote = function (array $c) {
        $private = (int) ($c['private'] ?? 0);
        $shared  = (int) ($c['shared'] ?? 0);
        if ($private && $shared) return __('domains.delete_note_both', ['private' => $private, 'shared' => $shared]);
        if ($private)            return __('domains.delete_note_private', ['private' => $private]);
        if ($shared)             return __('domains.delete_note_shared', ['shared' => $shared]);
        return '';
    };

    $init = $projects->map(function ($p) use ($counts, $deleteNote) {
        $c = $counts[$p->id] ?? ['private' => 0, 'shared' => 0];
        return [
            'id'             => $p->id,
            'name'           => $p->name,
            'description'    => $p->description,
            'domain_label'   => $p->domain ? __('domains.labels.' . $p->domain) : null,
            'docs'           => $c['private'] + $c['shared'],
            'delete_note'    => $deleteNote($c),
            'sessions_count' => (int) $p->chat_sessions_count,
            'updated_human'  => $p->updated_at?->diffForHumans(),
            'url'            => route('projects.show', $p->id),
            'edit_url'       => route('projects.edit', $p->id),
        ];
    })->values();
@endphp

<div x-data="projectList(@js($init))" class="max-w-6xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-display font-bold pa-text">{{ __('projects.title') }}</h2>
            <p class="text-sm pa-muted mt-1 max-w-xl">{{ __('projects.memory_note') }}</p>
        </div>
        <a href="{{ route('projects.create') }}"
           class="shrink-0 px-5 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold shadow transition">
            + {{ __('projects.new') }}
        </a>
    </div>

    {{-- Kosong --}}
    <div x-show="!projects.length" x-cloak class="pa-surface border pa-border rounded-2xl p-10 text-center">
        <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-navy-600 text-white flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
        </div>
        <h3 class="font-bold pa-text mb-1">{{ __('projects.empty_title') }}</h3>
        <p class="text-sm pa-muted max-w-md mx-auto">{{ __('projects.empty_desc') }}</p>
    </div>

    {{-- Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <template x-for="p in projects" :key="p.id">
            <div class="pa-surface border pa-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col">
                <a :href="p.url" class="flex items-start gap-3 flex-1 min-w-0">
                    <span class="w-10 h-10 shrink-0 rounded-xl bg-navy-600 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block font-bold pa-text truncate" x-text="p.name"></span>
                        <span class="block text-sm pa-muted line-clamp-2 mt-0.5" x-text="p.description || PJ.no_description"></span>
                        <span class="flex flex-wrap gap-1.5 mt-2">
                            <span x-show="p.domain_label" class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-navy-100 text-navy-800 dark:bg-navy-800 dark:text-navy-200" x-text="p.domain_label"></span>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border pa-border pa-muted" x-text="PJ.docs_count.replace(':n', p.docs)"></span>
                        </span>
                    </span>
                </a>

                <div class="flex items-center justify-between mt-4 pt-3 border-t pa-border">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold pa-accent" x-text="PJ.sessions_count.replace(':n', p.sessions_count)"></p>
                        <p class="text-[11px] pa-muted truncate" x-text="PJ.updated_at.replace(':time', p.updated_human || '')"></p>
                    </div>
                    <div class="flex gap-1 shrink-0">
                        <a :href="p.url" class="p-1.5 rounded-lg text-navy-700 dark:text-navy-300 hover:bg-[var(--hover)] transition" :title="PJ.detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </a>
                        <a :href="p.edit_url" class="p-1.5 rounded-lg pa-muted hover:bg-[var(--hover)] transition" :title="PJ.edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                        <button type="button" @click="remove(p)" class="p-1.5 rounded-lg text-red-500 hover:bg-red-500/10 transition" :title="PJ.delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

<script type="application/json" id="projects-i18n">
{!! json_encode([
    'sessions_count' => __('projects.sessions_count'),
    'updated_at'     => __('projects.updated_at'),
    'no_description' => __('projects.no_description'),
    'edit'           => __('projects.edit'),
    'detail'         => __('domains.open_detail'),
    'delete'         => __('projects.delete'),
    'delete_confirm' => __('projects.delete_confirm'),
    'delete_failed'  => __('projects.delete_failed'),
    'docs_count'     => __('domains.docs_count'),
    'destroy_url'    => route('projects.destroy', '__ID__'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
</script>

<script>
    const PJ = JSON.parse(document.getElementById('projects-i18n').textContent);

    function projectList(initial) {
        return {
            projects: initial,

            async remove(p) {
                let message = PJ.delete_confirm.replace(':name', p.name).replace(':n', p.sessions_count);
                if (p.delete_note) message += '\n\n' + p.delete_note;

                const ok = await paConfirm({ message });
                if (!ok) return;

                try {
                    const res = await fetch(PJ.destroy_url.replace('__ID__', p.id), {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                    });
                    const d = await res.json().catch(() => ({}));
                    if (!res.ok) throw new Error(d.message || PJ.delete_failed);

                    this.projects = this.projects.filter(x => x.id !== p.id);
                    paToast(d.message || '', 'success');
                } catch (e) {
                    paToast(e.message || PJ.delete_failed, 'error');
                }
            },
        };
    }
</script>
@endsection