@extends('layouts.guest')

@section('title', __('auth.login_button'))

@section('content')
    {{-- Kolom input tetap putih di mode malam (!important karena aturan .auth-card di layout guest lebih kuat) --}}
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
            {{ __('auth.login_title') }}
        </h2>
        <p class="text-gray-500 dark:text-gray-400 text-sm">
            {{ __('auth.login_subtitle') }}
        </p>
    </div>

    {{-- Session status --}}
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

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">
                {{ __('auth.login_email') }}
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   autocomplete="username"
                   placeholder="{{ __('auth.login_email_placeholder') }}"
                   class="pa-field w-full px-4 py-2.5 rounded-xl text-sm
                          border border-gray-300
                          bg-white
                          text-gray-900
                          placeholder-gray-400
                          focus:ring-2 focus:ring-navy-500
                          focus:border-transparent
                          transition">
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium mb-1.5 text-gray-700 dark:text-gray-300">
                {{ __('auth.login_password') }}
            </label>
            <div class="relative">
                <input id="password" type="password" name="password" required
                       autocomplete="current-password"
                       placeholder="{{ __('auth.login_password_placeholder') }}"
                       class="pa-field w-full px-4 py-2.5 pr-10 rounded-xl text-sm
                              border border-gray-300
                              bg-white
                              text-gray-900
                              placeholder-gray-400
                              focus:ring-2 focus:ring-navy-500
                              focus:border-transparent
                              transition">
                <button type="button" onclick="togglePassword('password', this)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 p-1
                               text-gray-400 hover:text-navy-600
                               transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Remember + Forgot --}}
        <div class="flex items-center justify-between text-sm pt-1">
            <label class="flex items-center gap-2 cursor-pointer text-gray-600 dark:text-gray-400">
                <input type="checkbox" name="remember"
                       class="rounded border-gray-300 dark:border-navy-700
                              text-navy-600 focus:ring-navy-500
                              dark:bg-navy-950">
                {{ __('auth.login_remember') }}
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-navy-600 dark:text-navy-400 hover:underline font-medium">
                    {{ __('auth.login_forgot') }}
                </a>
            @endif
        </div>

        {{-- Login button --}}
        <button type="submit"
                class="w-full py-2.5 rounded-xl mt-2
                       bg-navy-700 hover:bg-navy-800 dark:bg-white dark:hover:bg-gray-200
                       text-white dark:text-navy-900 font-semibold text-sm
                       transition shadow-md hover:shadow-lg
                       focus:ring-2 focus:ring-navy-500 focus:ring-offset-2
                       dark:focus:ring-offset-navy-950">
            {{ __('auth.login_button') }}
        </button>
    </form>

    {{-- Divider --}}
    <div class="my-6 flex items-center gap-3 text-xs text-gray-400 dark:text-gray-600">
        <div class="flex-1 h-px bg-gray-200 dark:bg-navy-800"></div>
        <span>{{ __('auth.login_or') }}</span>
        <div class="flex-1 h-px bg-gray-200 dark:bg-navy-800"></div>
    </div>

    {{-- Google OAuth --}}
    <a href="{{ route('auth.google') }}"
       class="w-full flex items-center justify-center gap-3 py-2.5 rounded-xl text-sm
              border border-gray-300 dark:border-white
              bg-white dark:bg-white
              text-gray-700 dark:text-gray-800 font-medium
              hover:bg-gray-50 dark:hover:bg-gray-200
              transition shadow-sm">
        <svg class="w-4 h-4" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.923.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.662.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
        </svg>
        {{ __('auth.login_google') }}
    </a>

    {{-- Register link --}}
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">
            {{ __('auth.login_no_account') }}
        </p>
        <a href="{{ route('register') }}"
           class="w-full flex items-center justify-center py-2.5 rounded-xl text-sm font-medium
                  border border-gray-300 dark:border-white
                  bg-white dark:bg-white
                  text-navy-700 dark:text-navy-800
                  hover:bg-gray-50 dark:hover:bg-gray-200 transition">
            {{ __('auth.login_register_link') }}
        </a>
    </div>

    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
            btn.classList.toggle('text-navy-600');
        }
    </script>
@endsection