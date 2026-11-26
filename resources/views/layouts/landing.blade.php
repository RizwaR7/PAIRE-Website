<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PAIRE — Persona Agent for Inclusive Requirements Engineering')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.theme')
</head>
<body class="pa-bg pa-text font-sans antialiased overflow-x-hidden relative min-h-screen flex flex-col">

    {{-- ═════════════ BACKGROUND NETWORK (OPSIONAL) ═════════════ --}}
    @if(isset($useNetworkBg) && $useNetworkBg)
        <div class="fixed inset-0 z-0 pointer-events-none">
            @include('partials.network-bg')
            <div class="absolute inset-0 bg-gradient-to-br from-white/70 via-white/40 to-transparent dark:from-navy-950/90 dark:via-navy-950/60 dark:to-transparent pointer-events-none"></div>
        </div>
    @endif

    {{-- ═════════════ NAVBAR ═════════════ --}}
    <nav class="relative z-50 w-full pa-nav border-b pa-border backdrop-blur-md"
         x-data="{ open: false, profile: false }"
         @keydown.escape.window="open = false; profile = false">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-display font-bold text-xl pa-text">
                    <span class="w-8 h-8 rounded-lg bg-navy-600 flex items-center justify-center text-white text-sm shadow-md">P</span>
                    PAIRE
                </a>

                {{-- Menu desktop --}}
                <div class="hidden xl:flex items-center gap-6">
                    <a href="{{ route('home') }}#about" class="text-sm font-medium pa-muted hover:text-navy-900 dark:hover:text-white transition-colors whitespace-nowrap">{{ __('common.nav_about') }}</a>
                    <a href="{{ route('home') }}#persona" class="text-sm font-medium pa-muted hover:text-navy-900 dark:hover:text-white transition-colors whitespace-nowrap">{{ __('common.nav_persona') }}</a>
                    <a href="{{ route('home') }}#how-we-work" class="text-sm font-medium pa-muted hover:text-navy-900 dark:hover:text-white transition-colors whitespace-nowrap">{{ __('common.nav_how') }}</a>
                    <a href="{{ route('home') }}#contact" class="text-sm font-medium pa-muted hover:text-navy-900 dark:hover:text-white transition-colors whitespace-nowrap">{{ __('common.nav_contact') }}</a>

                    <span class="h-4 w-px pa-border border-l"></span>

                    @auth
                        <a href="{{ route('sessions.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-700 dark:text-navy-300 hover:text-navy-900 dark:hover:text-white transition-colors whitespace-nowrap">{{ __('common.nav_chat') }}</a>
                        <a href="{{ route('userstory.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-700 dark:text-navy-300 hover:text-navy-900 dark:hover:text-white transition-colors whitespace-nowrap">{{ __('common.nav_user_story') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-700 dark:text-navy-300 hover:text-navy-900 dark:hover:text-white transition-colors whitespace-nowrap" title="Login diperlukan">{{ __('common.nav_chat') }} <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4"/></svg></a>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-navy-700 dark:text-navy-300 hover:text-navy-900 dark:hover:text-white transition-colors whitespace-nowrap" title="Login diperlukan">{{ __('common.nav_user_story') }} <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4"/></svg></a>
                    @endauth
                </div>

                {{-- Kanan: tema + bahasa + profile --}}
                <div class="flex items-center gap-3">
                    {{-- Toggle Dark Mode --}}
                    <button type="button" id="theme-toggle" aria-label="Toggle theme"
                            class="p-2 rounded-full pa-muted hover:bg-gray-200/70 dark:hover:bg-navy-800 transition-colors">
                        <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>

                    {{-- Language Switcher IDN/ENG --}}
                    @include('partials.language-switcher')

                    @auth
                        {{-- Profile dropdown --}}
                        <div class="relative">
                            <button type="button" @click="profile = !profile" @click.outside="profile = false"
                                    class="flex items-center gap-2 text-sm font-medium pa-text">
                                <span class="w-9 h-9 rounded-full bg-navy-600 text-white flex items-center justify-center font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden 2xl:block">{{ Auth::user()->name }}</span>
                            </button>
                            <div x-show="profile" x-cloak x-transition
                                class="pa-menu absolute right-0 mt-3 w-52 rounded-xl border pa-border shadow-xl py-2 overflow-hidden bg-white dark:bg-navy-900">
                                <p class="px-4 py-2 text-xs pa-muted truncate">{{ Auth::user()->email }}</p>
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm pa-text hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_dashboard') }}</a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm pa-text hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_profile') }}</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">{{ __('common.nav_logout') }}</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:block text-sm font-semibold pa-text hover:opacity-70 transition-opacity">{{ __('common.nav_login') }}</a>
                        <a href="{{ route('register') }}" class="hidden sm:block px-4 py-2 rounded-lg text-sm font-semibold bg-navy-700 hover:bg-navy-800 text-white transition-colors shadow-sm">{{ __('common.nav_register') }}</a>
                    @endauth

                    {{-- Hamburger --}}
                    <button type="button" class="xl:hidden p-2 pa-text" @click="open = !open" aria-label="Menu">
                        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Menu mobile --}}
        <div x-show="open" x-cloak x-transition class="xl:hidden border-t pa-border pa-surface bg-white dark:bg-navy-950">
            <div class="px-4 py-4 space-y-1">
                <a href="{{ route('home') }}#about" @click="open = false" class="block px-3 py-2.5 rounded-lg text-sm font-medium pa-text hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_about') }}</a>
                <a href="{{ route('home') }}#persona" @click="open = false" class="block px-3 py-2.5 rounded-lg text-sm font-medium pa-text hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_persona') }}</a>
                <a href="{{ route('home') }}#how-we-work" @click="open = false" class="block px-3 py-2.5 rounded-lg text-sm font-medium pa-text hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_how') }}</a>
                <a href="{{ route('home') }}#contact" @click="open = false" class="block px-3 py-2.5 rounded-lg text-sm font-medium pa-text hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_contact') }}</a>

                <div class="my-2 border-t pa-border"></div>

                @auth
                    <a href="{{ route('sessions.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-navy-700 dark:text-navy-300 hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_chat') }}</a>
                    <a href="{{ route('userstory.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-navy-700 dark:text-navy-300 hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_user_story') }}</a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-semibold text-navy-700 dark:text-navy-300 hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_chat') }}</a>
                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-semibold text-navy-700 dark:text-navy-300 hover:bg-gray-100 dark:hover:bg-navy-800">{{ __('common.nav_user_story') }}</a>
                    <div class="grid grid-cols-2 gap-3 pt-3">
                        <a href="{{ route('login') }}" class="text-center py-2.5 rounded-lg border pa-border text-sm font-semibold pa-text">{{ __('common.nav_login') }}</a>
                        <a href="{{ route('register') }}" class="text-center py-2.5 rounded-lg bg-navy-700 text-white text-sm font-semibold">{{ __('common.nav_register') }}</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ═════════════ KONTEN ═════════════ --}}
    <main class="flex-1 relative z-10">
        @yield('content')
    </main>

    {{-- ═════════════ FOOTER ═════════════ --}}
    <footer class="relative z-10 pa-bg border-t pa-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="lg:col-span-2">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-display font-bold text-xl pa-text mb-4">
                        <span class="w-8 h-8 rounded-lg bg-navy-600 flex items-center justify-center text-white text-sm">P</span>
                        PAIRE
                    </a>
                    <p class="text-sm pa-muted max-w-sm leading-relaxed">
                        {{ __('common.footer_tagline') }}
                    </p>
                </div>

                <div>
                    <h4 class="font-semibold pa-text mb-4">{{ __('common.footer_nav_title') }}</h4>
                    <ul class="space-y-2 text-sm pa-muted">
                        <li><a href="{{ route('home') }}#about" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.nav_about') }}</a></li>
                        <li><a href="{{ route('home') }}#persona" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.nav_persona') }}</a></li>
                        <li><a href="{{ route('home') }}#how-we-work" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.nav_how') }}</a></li>
                        <li><a href="{{ route('home') }}#contact" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.nav_contact') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold pa-text mb-4">{{ __('common.footer_features_title') }}</h4>
                    <ul class="space-y-2 text-sm pa-muted">
                        <li><a href="{{ auth()->check() ? route('sessions.index') : route('login') }}" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.footer_feature_chat') }}</a></li>
                        <li><a href="{{ auth()->check() ? route('userstory.index') : route('login') }}" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.footer_feature_us') }}</a></li>
                        <li><a href="#" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.footer_feature_docs') }}</a></li>
                        <li><a href="#" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.footer_feature_guide') }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t pa-border flex flex-col sm:flex-row items-center justify-between gap-3 text-xs pa-muted">
                <p>&copy; {{ date('Y') }} {{ __('common.footer_copyright') }}</p>
                <div class="flex items-center gap-5">
                    <a href="#" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.footer_privacy') }}</a>
                    <a href="#" class="hover:text-navy-700 dark:hover:text-white transition-colors">{{ __('common.footer_terms') }}</a>
                </div>
            </div>
        </div>
    </footer>
    @stack('modals')
</body>
</html>