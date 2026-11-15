@extends('layouts.landing')

@section('title', 'Profile — PAIRE')
@php $useNetworkBg = true; @endphp

@section('content')
    <div class="flex-1 flex items-center justify-center py-20 px-4">
        <div class="w-full max-w-2xl space-y-6 animate-fade-in">

            {{-- Header Halaman --}}
            <div class="text-center mb-8">
                <h1 class="text-3xl font-display font-bold pa-text mb-2">Pengaturan Profil</h1>
                <p class="pa-muted">Kelola informasi akun dan keamanan Anda.</p>
            </div>

            {{-- ═════════════ CARD 1: UPDATE PROFIL ═════════════ --}}
            <div class="bg-white/90 dark:bg-navy-900/90 backdrop-blur-xl border border-gray-200 dark:border-navy-800 rounded-3xl shadow-xl p-6 sm:p-8">
                <h2 class="text-lg font-semibold pa-text mb-1">Informasi Profil</h2>
                <p class="text-sm pa-muted mb-6">Perbarui nama dan alamat email akun Anda.</p>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                    @csrf
                    @method('patch')

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Alamat Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-6 py-2.5 bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold rounded-xl transition shadow-md">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- ═════════════ CARD 2: UPDATE PASSWORD ═════════════ --}}
            <div class="bg-white/90 dark:bg-navy-900/90 backdrop-blur-xl border border-gray-200 dark:border-navy-800 rounded-3xl shadow-xl p-6 sm:p-8">
                <h2 class="text-lg font-semibold pa-text mb-1">Keamanan Akun</h2>
                <p class="text-sm pa-muted mb-6">Pastikan akun Anda menggunakan password yang aman.</p>

                <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                    @csrf
                    @method('put')

                    {{-- Current Password --}}
                    <div>
                        <label for="update_password_current_password" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Password Saat Ini</label>
                        <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                        @error('current_password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- New Password --}}
                    <div>
                        <label for="update_password_password" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Password Baru</label>
                        <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                        @error('password', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="update_password_password_confirmation" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">Konfirmasi Password Baru</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-navy-700 bg-white dark:bg-navy-950 text-gray-900 dark:text-white focus:ring-2 focus:ring-navy-500 focus:border-transparent transition">
                        @error('password_confirmation', 'updatePassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-6 py-2.5 bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold rounded-xl transition shadow-md">
                            Perbarui Password
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection