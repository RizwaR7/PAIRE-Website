@extends('layouts.admin')

@section('page-title', __('admin.profile.title'))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h2 class="text-xl font-bold text-navy-900 dark:text-white">{{ __('admin.profile.title') }}</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('admin.profile.subtitle') }}</p>
    </div>

    {{-- Card 1: Info Profil --}}
    <div class="bg-white/90 dark:bg-navy-900/90 backdrop-blur-xl border border-gray-200 dark:border-navy-800 rounded-2xl p-6 sm:p-8 shadow-lg">
        <h3 class="text-lg font-semibold text-navy-900 dark:text-white mb-1">{{ __('admin.profile.info_title') }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">{{ __('admin.profile.info_desc') }}</p>

        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-5">
            @csrf
            @method('patch')

            <div>
                <label for="name" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">{{ __('admin.profile.name') }}</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">{{ __('admin.profile.email') }}</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold rounded-xl transition shadow-md">
                    {{ __('admin.profile.save') }}
                </button>

                @if (session('status') === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition
                       x-init="setTimeout(() => show = false, 2000)"
                       class="text-sm text-gray-500 dark:text-gray-400">{{ __('admin.profile.saved') }}</p>
                @endif
            </div>
        </form>
    </div>

    {{-- Card 2: Ubah Password --}}
    <div class="bg-white/90 dark:bg-navy-900/90 backdrop-blur-xl border border-gray-200 dark:border-navy-800 rounded-2xl p-6 sm:p-8 shadow-lg">
        <h3 class="text-lg font-semibold text-navy-900 dark:text-white mb-1">{{ __('admin.profile.password_title') }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">{{ __('admin.profile.password_desc') }}</p>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            @method('put')

            <div>
                <label for="update_password_current_password" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">{{ __('admin.profile.current_password') }}</label>
                <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('current_password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="update_password_password" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">{{ __('admin.profile.new_password') }}</label>
                <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="update_password_password_confirmation" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">{{ __('admin.profile.confirm_password') }}</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                @error('password_confirmation', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold rounded-xl transition shadow-md">
                    {{ __('admin.profile.update_password') }}
                </button>

                @if (session('status') === 'password-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition
                       x-init="setTimeout(() => show = false, 2000)"
                       class="text-sm text-gray-500 dark:text-gray-400">{{ __('admin.profile.saved') }}</p>
                @endif
            </div>
        </form>
    </div>

</div>
@endsection