@extends('layouts.dashboard')

@section('header', __('profile.page_title'))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl sm:text-3xl font-display font-bold pa-text mb-2">{{ __('profile.title') }}</h1>
        <p class="pa-muted text-sm">{{ __('profile.subtitle') }}</p>
    </div>

    {{-- ═════════════ CARD 1: UPDATE PROFIL ═════════════ --}}
    <div class="pa-surface rounded-2xl p-6 sm:p-8 border pa-border shadow-sm">
        <h2 class="text-lg font-semibold pa-text mb-1">{{ __('profile.info_title') }}</h2>
        <p class="text-sm pa-muted mb-6">{{ __('profile.info_desc') }}</p>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('patch')

            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-medium mb-1.5 pa-text">{{ __('profile.name') }}</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium mb-1.5 pa-text">{{ __('profile.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-sm pa-muted">
                            {{ __('profile.email_unverified') }}
                            <button form="send-verification" class="underline text-sm text-navy-600 dark:text-navy-400 hover:text-navy-900 dark:hover:text-white">
                                {{ __('profile.resend_verification') }}
                            </button>
                        </p>
                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium text-sm text-emerald-600 dark:text-emerald-400">
                                {{ __('profile.verification_sent') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold rounded-xl transition shadow-md">
                    {{ __('profile.save') }}
                </button>

                @if (session('status') === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition
                       x-init="setTimeout(() => show = false, 2000)"
                       class="text-sm pa-muted">{{ __('profile.saved') }}</p>
                @endif
            </div>
        </form>
    </div>

    {{-- ═════════════ CARD 2: UPDATE PASSWORD ═════════════ --}}
    <div class="pa-surface rounded-2xl p-6 sm:p-8 border pa-border shadow-sm">
        <h2 class="text-lg font-semibold pa-text mb-1">{{ __('profile.password_title') }}</h2>
        <p class="text-sm pa-muted mb-6">{{ __('profile.password_desc') }}</p>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            @method('put')

            <div>
                <label for="update_password_current_password" class="block text-sm font-medium mb-1.5 pa-text">{{ __('profile.current_password') }}</label>
                <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('current_password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="update_password_password" class="block text-sm font-medium mb-1.5 pa-text">{{ __('profile.new_password') }}</label>
                <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="update_password_password_confirmation" class="block text-sm font-medium mb-1.5 pa-text">{{ __('profile.confirm_password') }}</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('password_confirmation', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold rounded-xl transition shadow-md">
                    {{ __('profile.update_password') }}
                </button>

                @if (session('status') === 'password-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition
                       x-init="setTimeout(() => show = false, 2000)"
                       class="text-sm pa-muted">{{ __('profile.saved') }}</p>
                @endif
            </div>
        </form>
    </div>

    {{-- ═════════════ CARD 3: HAPUS AKUN ═════════════ --}}
    <div class="pa-surface rounded-2xl p-6 sm:p-8 border border-red-200 dark:border-red-900/50 shadow-sm">
        <h2 class="text-lg font-semibold text-red-600 dark:text-red-400 mb-1">{{ __('profile.delete_title') }}</h2>
        <p class="text-sm pa-muted mb-6">{{ __('profile.delete_desc') }}</p>

        <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition shadow-md">
            {{ __('profile.delete_button') }}
        </button>
    </div>

    {{-- ═════════════ MODAL HAPUS AKUN ═════════════ --}}
    <div x-data="{ open: false }"
         x-on:open-modal.window="if ($event.detail === 'confirm-user-deletion') open = true"
         x-on:close-modal.window="open = false"
         x-show="open" x-cloak
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         @keydown.escape.window="open = false">
        <div class="bg-white dark:bg-navy-900 rounded-3xl shadow-2xl w-full max-w-md p-6 border pa-border"
             @click.outside="open = false">
            <h3 class="text-lg font-bold pa-text mb-2">{{ __('profile.delete_confirm_title') }}</h3>
            <p class="text-sm pa-muted mb-4">{{ __('profile.delete_confirm_desc') }}</p>

            <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')

                <div>
                    <label for="delete_password" class="block text-sm font-medium mb-1.5 pa-text">{{ __('profile.delete_password') }}</label>
                    <input id="delete_password" name="password" type="password" placeholder="{{ __('profile.delete_password') }}"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-transparent transition">
                    @error('password', 'userDeletion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false"
                            class="px-4 py-2 rounded-xl border border-gray-300 dark:border-navy-700 text-sm font-medium pa-muted hover:bg-gray-100 dark:hover:bg-navy-800 transition">
                        {{ __('profile.delete_cancel') }}
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold shadow transition">
                        {{ __('profile.delete_confirm') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection