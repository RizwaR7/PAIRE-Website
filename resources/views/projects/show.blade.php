@extends('layouts.dashboard')

@section('header', $project->name)

@section('content')
@php
    $initProject = [
        'id'          => $project->id,
        'name'        => $project->name,
        'description' => $project->description,
    ];
@endphp

<div x-data="projectShow(@js($initProject))" class="max-w-4xl mx-auto">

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
                    <h2 class="text-xl font-display font-bold pa-text break-words" x-text="project.name"></h2>
                    <p class="text-sm pa-muted mt-1 whitespace-pre-line break-words" x-text="project.description || PS.no_description"></p>
                </div>
            </div>
            <div class="flex gap-2 shrink-0">
                <button type="button" @click="openEdit()" class="px-3 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)] transition">{{ __('projects.edit') }}</button>
                <button type="button" @click="remove()" class="px-3 py-2 rounded-xl text-sm font-semibold border border-red-400/60 text-red-500 hover:bg-red-500/10 transition">{{ __('projects.delete') }}</button>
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

@include('projects.partials.form-modal')

<script type="application/json" id="project-show-i18n">
{!! json_encode([
    'no_description' => __('projects.no_description'),
    'delete_confirm' => __('projects.delete_confirm'),
    'delete_failed'  => __('projects.delete_failed'),
    'sessions_total' => $sessions->count(),
    'destroy_url'    => route('projects.destroy', $project->id),
    'index_url'      => route('projects.index'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
</script>

<script>
    const PS = JSON.parse(document.getElementById('project-show-i18n').textContent);

    function projectShow(initial) {
        return {
            project: initial,

            init() {
                window.addEventListener('project-saved', (e) => {
                    const p = e.detail && e.detail.project;
                    if (p && p.id === this.project.id) {
                        this.project.name = p.name;
                        this.project.description = p.description;
                        document.title = p.name + ' — PAIRE';
                    }
                });
            },

            openEdit() {
                window.dispatchEvent(new CustomEvent('open-project-form', { detail: { project: this.project } }));
            },

            async remove() {
                const ok = await paConfirm({
                    message: PS.delete_confirm.replace(':name', this.project.name).replace(':n', PS.sessions_total),
                });
                if (!ok) return;

                try {
                    const res = await fetch(PS.destroy_url, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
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