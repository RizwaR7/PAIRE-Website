@extends('layouts.dashboard')

@section('header', __('guide.page_title'))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Hero --}}
    <div class="pa-surface rounded-2xl p-8 border pa-border shadow-sm">
        <h1 class="text-2xl sm:text-3xl font-display font-bold pa-text mb-2">{{ __('guide.title') }}</h1>
        <p class="pa-muted">{{ __('guide.subtitle') }}</p>
    </div>

    {{-- Overview --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <h2 class="text-lg font-bold pa-text mb-3">{{ __('guide.overview_title') }}</h2>
        <p class="text-sm pa-muted leading-relaxed">{{ __('guide.overview_desc') }}</p>
    </div>

    {{-- Alur singkat --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <h2 class="text-lg font-bold pa-text mb-4">{{ __('guide.flow_title') }}</h2>
        <div class="flex flex-wrap items-center gap-2">
            @foreach(range(1, 7) as $i)
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold border pa-border pa-text bg-gray-50 dark:bg-navy-950/50">
                    <span class="w-5 h-5 rounded-full bg-navy-700 text-white flex items-center justify-center text-[10px]">{{ $i }}</span>
                    {{ __('guide.flow_' . $i) }}
                </span>
                @if($i < 7)
                    <svg class="w-4 h-4 pa-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Steps --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <h2 class="text-lg font-bold pa-text mb-2">{{ __('guide.steps_title') }}</h2>
        <p class="text-sm pa-muted mb-6">{{ __('guide.steps_desc') }}</p>

        @php
            $steps = [
                ['n' => 1, 'box' => 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400',
                 'icon' => 'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z'],
                ['n' => 2, 'box' => 'bg-sky-100 dark:bg-sky-900/30 text-sky-600 dark:text-sky-400',
                 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12'],
                ['n' => 3, 'box' => 'bg-pink-100 dark:bg-pink-900/30 text-pink-600 dark:text-pink-400',
                 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ['n' => 4, 'box' => 'bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400',
                 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
                ['n' => 5, 'box' => 'bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400',
                 'icon' => 'M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z'],
                ['n' => 6, 'box' => 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400',
                 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['n' => 7, 'box' => 'bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400',
                 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4'],
            ];
        @endphp

        <div class="space-y-4">
            @foreach($steps as $step)
                <div class="flex gap-4 p-4 rounded-xl bg-gray-50 dark:bg-navy-950/50 border pa-border">
                    <div class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center {{ $step['box'] }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold pa-text mb-1">{{ __('guide.step' . $step['n'] . '_title') }}</h3>
                        <p class="text-sm pa-muted leading-relaxed">{{ __('guide.step' . $step['n'] . '_desc') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Persona buatan sendiri --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <h2 class="text-lg font-bold pa-text mb-2">{{ __('guide.persona_title') }}</h2>
        <p class="text-sm pa-muted mb-4">{{ __('guide.persona_desc') }}</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach(range(1, 4) as $i)
                <div class="p-4 rounded-xl border pa-border bg-gray-50 dark:bg-navy-950/50">
                    <h3 class="font-semibold pa-text text-sm mb-1">{{ __('guide.persona_' . $i . '_title') }}</h3>
                    <p class="text-xs pa-muted leading-relaxed">{{ __('guide.persona_' . $i . '_desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Project & Knowledge --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <h2 class="text-lg font-bold pa-text mb-2">{{ __('guide.knowledge_title') }}</h2>
        <p class="text-sm pa-muted mb-4">{{ __('guide.knowledge_desc') }}</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach(range(1, 6) as $i)
                <div class="p-4 rounded-xl border pa-border bg-gray-50 dark:bg-navy-950/50">
                    <h3 class="font-semibold pa-text text-sm mb-1">{{ __('guide.knowledge_' . $i . '_title') }}</h3>
                    <p class="text-xs pa-muted leading-relaxed">{{ __('guide.knowledge_' . $i . '_desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Topology --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <h2 class="text-lg font-bold pa-text mb-2">{{ __('guide.topology_title') }}</h2>
        <p class="text-sm pa-muted mb-4">{{ __('guide.topology_desc') }}</p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @foreach(['t1', 't2', 't3'] as $t)
                <div class="p-4 rounded-xl border pa-border bg-gray-50 dark:bg-navy-950/50">
                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold
                                 bg-navy-100 text-navy-800 dark:bg-navy-800 dark:text-navy-200 mb-2">
                        {{ strtoupper($t) }}
                    </span>
                    <h3 class="font-semibold pa-text text-sm mb-1">{{ __('guide.topology_' . $t . '_title') }}</h3>
                    <p class="text-xs pa-muted leading-relaxed">{{ __('guide.topology_' . $t . '_desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Bahasa --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <h2 class="text-lg font-bold pa-text mb-2">{{ __('guide.language_title') }}</h2>
        <p class="text-sm pa-muted leading-relaxed">{{ __('guide.language_desc') }}</p>
    </div>

    {{-- Tips --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <h2 class="text-lg font-bold pa-text mb-4">{{ __('guide.tips_title') }}</h2>
        <ul class="space-y-2.5">
            @foreach(range(1, 6) as $i)
                <li class="flex items-start gap-3 text-sm pa-muted">
                    <span class="shrink-0 w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-900/30
                                 text-emerald-600 dark:text-emerald-400
                                 flex items-center justify-center text-[10px] font-bold mt-0.5">
                        {{ $i }}
                    </span>
                    <span class="leading-relaxed">{{ __('guide.tips_' . $i) }}</span>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- FAQ --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <h2 class="text-lg font-bold pa-text mb-4">{{ __('guide.faq_title') }}</h2>
        <div class="space-y-3" x-data="{ open: null }">
            @foreach(range(1, 8) as $i)
                <div class="border pa-border rounded-xl overflow-hidden">
                    <button type="button"
                            @click="open = open === {{ $i }} ? null : {{ $i }}"
                            class="w-full flex items-center justify-between gap-3 p-4 text-left
                                   hover:bg-gray-50 dark:hover:bg-navy-800/50 transition">
                        <span class="font-medium pa-text text-sm">{{ __('guide.faq_' . $i . '_q') }}</span>
                        <svg class="w-4 h-4 shrink-0 pa-muted transition-transform"
                             :class="open === {{ $i }} && 'rotate-180'"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse x-cloak>
                        <div class="px-4 pb-4 text-sm pa-muted leading-relaxed">
                            {{ __('guide.faq_' . $i . '_a') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- CTA --}}
    <div class="pa-surface rounded-2xl p-8 border pa-border shadow-sm text-center">
        <h2 class="text-xl font-bold pa-text mb-2">{{ __('guide.cta_title') }}</h2>
        <p class="text-sm pa-muted mb-6">{{ __('guide.cta_desc') }}</p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('projects.create') }}"
               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl border border-gray-300 dark:border-navy-700 text-sm font-medium pa-text hover:bg-gray-100 dark:hover:bg-navy-800 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                {{ __('guide.cta_project') }}
            </a>
            <a href="{{ route('sessions.index') }}"
               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold shadow transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                {{ __('guide.cta_button') }}
            </a>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl border border-gray-300 dark:border-navy-700 text-sm font-medium pa-muted hover:bg-gray-100 dark:hover:bg-navy-800 transition">
                {{ __('guide.cta_back') }}
            </a>
        </div>
    </div>
</div>
@endsection