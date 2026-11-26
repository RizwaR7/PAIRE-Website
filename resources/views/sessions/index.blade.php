@extends('layouts.dashboard')

@section('header', __('session.page_title'))

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Header Card --}}
    <div class="pa-surface rounded-2xl p-6 border pa-border shadow-sm">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold pa-text">{{ __('session.title') }}</h2>
                <p class="text-sm pa-muted mt-1">{{ __('session.subtitle') }}</p>
            </div>
            <a href="{{ route('sessions.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold shadow transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                {{ __('session.new_session') }}
            </a>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="pa-surface rounded-2xl border pa-border shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 dark:bg-navy-950 border-b pa-border">
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('session.table_id') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('session.table_title') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('session.table_persona') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('session.table_topology') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider">{{ __('session.table_status') }}</th>
                        <th class="py-3 px-4 text-xs font-semibold pa-muted uppercase tracking-wider text-center">{{ __('session.table_action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-navy-800">
                    @forelse ($sessions as $s)
                        <tr class="hover:bg-gray-50 dark:hover:bg-navy-800/50 transition-colors">
                            <td class="py-3 px-4 text-sm pa-muted">{{ $s->id }}</td>
                            <td class="py-3 px-4 text-sm font-medium pa-text">{{ $s->title }}</td>
                            <td class="py-3 px-4 text-sm pa-muted">{{ $s->persona_name }}</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-navy-100 text-navy-800 dark:bg-navy-800 dark:text-navy-200">{{ strtoupper($s->topology) }}</span>
                            </td>
                            <td class="py-3 px-4 text-sm pa-muted">{{ $s->status }}</td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('sessions.show', $s->id) }}"
                                   class="inline-flex items-center gap-1 text-sm font-semibold text-navy-700 dark:text-navy-300 hover:text-navy-900 dark:hover:text-white hover:underline">
                                    {{ __('session.action_open') }}
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-4 text-center text-sm pa-muted">
                                {{ __('session.empty') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection