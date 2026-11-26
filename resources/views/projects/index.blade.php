@extends('layouts.dashboard')

@section('header', __('projects.title'))

@section('content')
@php
    $init = $projects->map(fn ($p) => [
        'id'             => $p->id,
        'name'           => $p->name,
        'description'    => $p->description,
        'sessions_count' => (int) $p->chat_sessions_count,
        'updated_human'  => $p->updated_at?->diffForHumans(),
        'url'            => route('projects.show', $p->id),
    ])->values();
@endphp

<div x-data="projectList(@js($init))" class="max-w-6xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-display font-bold pa-text">{{ __('projects.title') }}</h2>
            <p class="text-sm pa-muted mt-1 max-w-xl">{{ __('projects.memory_note') }}</p>
        </div>
        <button type="button" @click="openCreate()"
                class="shrink-0 px-5 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold shadow transition">
            + {{ __('projects.new') }}
        </button>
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
                    </span>
                </a>

                <div class="flex items-center justify-between mt-4 pt-3 border-t pa-border">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold pa-accent" x-text="PJ.sessions_count.replace(':n', p.sessions_count)"></p>
                        <p class="text-[11px] pa-muted truncate" x-text="PJ.updated_at.replace(':time', p.updated_human || '')"></p>
                    </div>
                    <div class="flex gap-1 shrink-0">
                        <button type="button" @click="openEdit(p)" class="p-1.5 rounded-lg pa-muted hover:bg-[var(--hover)] transition" :title="PJ.edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </button>
                        <button type="button" @click="remove(p)" class="p-1.5 rounded-lg text-red-500 hover:bg-red-500/10 transition" :title="PJ.delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

@include('projects.partials.form-modal')

<script type="application/json" id="projects-i18n">
{!! json_encode([
    'sessions_count' => __('projects.sessions_count'),
    'updated_at'     => __('projects.updated_at'),
    'just_now'       => __('projects.just_now'),
    'no_description' => __('projects.no_description'),
    'edit'           => __('projects.edit'),
    'delete'         => __('projects.delete'),
    'delete_confirm' => __('projects.delete_confirm'),
    'delete_failed'  => __('projects.delete_failed'),
    'destroy_url'    => route('projects.destroy', '__ID__'),
    'show_url'       => route('projects.show', '__ID__'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) !!}
</script>

<script>
    const PJ = JSON.parse(document.getElementById('projects-i18n').textContent);

    function projectList(initial) {
        return {
            projects: initial,

            init() {
                window.addEventListener('project-saved', (e) => {
                    const p = e.detail && e.detail.project;
                    if (!p) return;
                    const found = this.projects.find(x => x.id === p.id);
                    if (found) {
                        found.name = p.name;
                        found.description = p.description;
                        found.updated_human = PJ.just_now;
                    } else {
                        this.projects.unshift({
                            id: p.id, name: p.name, description: p.description,
                            sessions_count: 0, updated_human: PJ.just_now,
                            url: PJ.show_url.replace('__ID__', p.id),
                        });
                    }
                });
            },

            openCreate() { window.dispatchEvent(new CustomEvent('open-project-form', { detail: {} })); },
            openEdit(p) { window.dispatchEvent(new CustomEvent('open-project-form', { detail: { project: p } })); },

            async remove(p) {
                const ok = await paConfirm({
                    message: PJ.delete_confirm.replace(':name', p.name).replace(':n', p.sessions_count),
                });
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