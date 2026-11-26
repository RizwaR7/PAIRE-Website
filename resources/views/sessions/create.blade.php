@extends('layouts.dashboard')

@section('header', __('session.create_title'))

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="pa-surface rounded-2xl p-6 sm:p-8 border pa-border shadow-sm">
        <div class="mb-6">
            <h2 class="text-xl font-bold pa-text">{{ __('session.create_title') }}</h2>
            <p class="text-sm pa-muted mt-1">{{ __('session.create_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('sessions.store') }}" class="space-y-5">
            @csrf

            {{-- Title --}}
            <div>
                <label for="title" class="block text-sm font-medium mb-1.5 pa-text">
                    {{ __('session.form_title') }}
                </label>
                <input id="title" type="text" name="title" required
                       value="{{ old('title') }}"
                       placeholder="{{ __('session.form_title_placeholder') }}"
                       class="w-full px-4 py-2.5 rounded-xl text-sm
                              border border-gray-300 dark:border-navy-700
                              bg-white dark:bg-navy-950
                              text-gray-900 dark:text-white
                              placeholder-gray-400 dark:placeholder-gray-600
                              focus:ring-2 focus:ring-navy-500 dark:focus:ring-navy-400
                              focus:border-transparent transition">
                @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Persona --}}
            <div>
                <label for="persona_id" class="block text-sm font-medium mb-1.5 pa-text">
                    {{ __('session.form_persona') }}
                </label>
                <select id="persona_id" name="persona_id" required
                        class="w-full px-4 py-2.5 rounded-xl text-sm
                               border border-gray-300 dark:border-navy-700
                               bg-white dark:bg-navy-950
                               text-gray-900 dark:text-white
                               focus:ring-2 focus:ring-navy-500 dark:focus:ring-navy-400
                               focus:border-transparent transition">
                    <option value="">{{ __('session.form_persona_placeholder') }}</option>
                    @foreach ($personas as $p)
                        <option value="{{ $p->id }}" {{ (string)old('persona_id') === (string)$p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
                @error('persona_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Topology --}}
            <div>
                <label for="topology" class="block text-sm font-medium mb-1.5 pa-text">
                    {{ __('session.form_topology') }}
                </label>
                <select id="topology" name="topology" required
                        class="w-full px-4 py-2.5 rounded-xl text-sm
                               border border-gray-300 dark:border-navy-700
                               bg-white dark:bg-navy-950
                               text-gray-900 dark:text-white
                               focus:ring-2 focus:ring-navy-500 dark:focus:ring-navy-400
                               focus:border-transparent transition">
                    <option value="t1">{{ __('session.form_topology_t1') }}</option>
                    <option value="t2">{{ __('session.form_topology_t2') }}</option>
                    <option value="t3">{{ __('session.form_topology_t3') }}</option>
                </select>
            </div>

            {{-- Buttons --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold shadow transition">
                    {{ __('session.form_submit') }}
                </button>
                <a href="{{ route('sessions.index') }}"
                   class="px-6 py-2.5 rounded-xl border border-gray-300 dark:border-navy-700 text-sm font-medium pa-muted hover:bg-gray-100 dark:hover:bg-navy-800 transition">
                    {{ __('session.form_cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection