@extends('layouts.guest')

@section('title', __('forgot.title'))

@section('content')
    {{-- Kolom input tetap putih di mode malam (sama seperti halaman login) --}}
    <style>
        html.dark .auth-card .pa-field {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #d1d5db !important;
        }
        html.dark .auth-card .pa-field::placeholder { color: #9ca3af !important; }
        html.dark .auth-card .pa-field:focus {
            border-color: #2f4f8f !important;
            box-shadow: 0 0 0 3px rgba(47, 79, 143, .25) !important;
        }
        html.dark .auth-card .pa-field:-webkit-autofill,
        html.dark .auth-card .pa-field:-webkit-autofill:hover,
        html.dark .auth-card .pa-field:-webkit-autofill:focus {
            -webkit-text-fill-color: #0f172a !important;
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            caret-color: #0f172a;
        }
    </style>

    <div class="mb-8 text-center">
        <h2 class="font-display font-bold text-2xl sm:text-3xl text-navy-900 dark:text-white mb-2">
            {{ __('forgot.title') }}
        </h2>
        <p class="text-gray-500 dark:text-gray-400 text-sm">
            {{ __('forgot.subtitle') }}
        </p>
    </div>

    {{-- Pesan sukses (selalu sama, email terdaftar atau tidak) --}}
    @if (session('status'))
        <div class="mb-5 p-3 rounded-xl bg-emerald-50 dark:bg-emerald-900/30
                    border border-emerald-200 dark:border-emerald-800/50
                    text-sm text-emerald-700 dark:text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="mb-5 p-3 rounded-xl bg-red-50 dark:bg-red-900/30
                    border border-red-200 dark:border-red-800/50
                    text-sm text-red-700 dark:text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">
                {{ __('forgot.email') }}
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   autocomplete="username"
                   placeholder="{{ __('forgot.email_placeholder') }}"
                   class="pa-field w-full px-4 py-2.5 rounded-xl text-sm
                          border border-gray-300
                          bg-white
                          text-gray-900
                          placeholder-gray-400
                          focus:ring-2 focus:ring-navy-500
                          focus:border-transparent
                          transition">
        </div>

        <button type="submit"
                class="w-full py-2.5 rounded-xl mt-2
                       bg-navy-700 hover:bg-navy-800 dark:bg-white dark:hover:bg-gray-200
                       text-white dark:text-navy-900 font-semibold text-sm
                       transition shadow-md hover:shadow-lg
                       focus:ring-2 focus:ring-navy-500 focus:ring-offset-2
                       dark:focus:ring-offset-navy-950">
            {{ __('forgot.submit') }}
        </button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}"
           class="text-sm text-navy-600 dark:text-navy-400 hover:underline font-medium">
            {{ __('forgot.back') }}
        </a>
    </div>
@endsection