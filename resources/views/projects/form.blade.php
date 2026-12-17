@extends('layouts.dashboard')

@php
    $isEdit = $project !== null;
    $title  = $isEdit ? __('domains.edit_page_title') : __('domains.create_page_title');
    $action = $isEdit ? route('projects.update', $project->id) : route('projects.store');
    $fromChat = ! $isEdit && request('from') === 'chat';
    // Batal: kembali ke asal (halaman chat bila datang dari popup, selain itu daftar project).
    $cancel = $isEdit ? route('projects.show', $project->id) : ($fromChat ? route('sessions.index') : route('projects.index'));

    $domains   = config('domains.list');
    $languages = config('domains.languages');

    $val = fn ($key, $default = '') => old($key, $isEdit ? ($project->{$key} ?? $default) : $default);
@endphp

@section('header', $title)

@section('content')
<div class="max-w-2xl mx-auto">

    <a href="{{ $cancel }}" class="inline-flex items-center gap-1.5 text-sm pa-muted hover:text-[var(--text-main)] mb-4 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        {{ __('projects.back') }}
    </a>

    <form method="POST" action="{{ $action }}" class="pa-surface border pa-border rounded-2xl p-6 shadow-sm space-y-5">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div>
            <h2 class="text-xl font-display font-bold pa-text">{{ $title }}</h2>
            @unless ($isEdit)
                <p class="text-sm pa-muted mt-1">{{ __('domains.after_create_hint') }}</p>
            @endunless
        </div>

        {{-- Judul --}}
        <div>
            <label for="name" class="block text-sm font-medium pa-text mb-1.5">{{ __('domains.field_name') }} <span class="text-red-500">*</span></label>
            <input id="name" name="name" type="text" maxlength="255" required value="{{ $val('name') }}"
                   class="w-full px-4 py-2.5 rounded-xl border pa-border pa-bg pa-text text-sm focus:ring-2 focus:ring-navy-500 focus:outline-none">
            @error('name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Domain --}}
        <div>
            <label for="domain" class="block text-sm font-medium pa-text mb-1.5">{{ __('domains.field_domain') }} <span class="text-red-500">*</span></label>
            <select id="domain" name="domain" required
                    class="w-full px-4 py-2.5 rounded-xl border pa-border pa-bg pa-text text-sm focus:ring-2 focus:ring-navy-500 focus:outline-none">
                <option value="">{{ __('domains.choose_domain') }}</option>
                @foreach ($domains as $slug)
                    <option value="{{ $slug }}" @selected($val('domain') === $slug)>{{ __('domains.labels.' . $slug) }}</option>
                @endforeach
            </select>
            <p class="text-xs pa-muted mt-1">{{ __('domains.field_domain_hint') }}</p>
            @error('domain') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Deskripsi --}}
        <div>
            <label for="description" class="block text-sm font-medium pa-text mb-1.5">{{ __('domains.field_description') }}</label>
            <textarea id="description" name="description" rows="3" maxlength="1000"
                      class="w-full px-4 py-2.5 rounded-xl border pa-border pa-bg pa-text text-sm resize-none focus:ring-2 focus:ring-navy-500 focus:outline-none">{{ $val('description') }}</textarea>
            @error('description') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Tujuan --}}
        <div>
            <label for="goal" class="block text-sm font-medium pa-text mb-1.5">{{ __('domains.field_goal') }}</label>
            <textarea id="goal" name="goal" rows="3" maxlength="2000" placeholder="{{ __('domains.field_goal_hint') }}"
                      class="w-full px-4 py-2.5 rounded-xl border pa-border pa-bg pa-text text-sm resize-none focus:ring-2 focus:ring-navy-500 focus:outline-none">{{ $val('goal') }}</textarea>
            @error('goal') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Bahasa knowledge --}}
        <div>
            <label for="knowledge_language" class="block text-sm font-medium pa-text mb-1.5">{{ __('domains.field_language') }} <span class="text-red-500">*</span></label>
            <select id="knowledge_language" name="knowledge_language" required
                    class="w-full px-4 py-2.5 rounded-xl border pa-border pa-bg pa-text text-sm focus:ring-2 focus:ring-navy-500 focus:outline-none">
                @foreach ($languages as $code)
                    <option value="{{ $code }}" @selected($val('knowledge_language', 'id') === $code)>{{ __('domains.languages.' . $code) }}</option>
                @endforeach
            </select>
            <p class="text-xs pa-muted mt-1">{{ __('domains.field_language_hint') }}</p>
            @error('knowledge_language') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ $cancel }}" class="px-4 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)] transition">{{ __('domains.cancel') }}</a>
            <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold bg-navy-700 hover:bg-navy-800 text-white transition">
                {{ $isEdit ? __('domains.save_submit') : __('domains.create_submit') }}
            </button>
        </div>
    </form>
</div>
@endsection