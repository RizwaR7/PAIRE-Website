<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — PAIRE')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Script Inisialisasi Dark Mode --}}
    <script>
        (function() {
            const stored = localStorage.getItem('paire-theme');
            if (stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>
        :root {
            --hover: #eef2f7;
            --active: #e3eaf5;
        }
        html.dark {
            --hover: #1a2a55;
            --active: #1f3266;
        }
        .side-item {
            display: flex; align-items: center; gap: .75rem;
            padding: .65rem .85rem; border-radius: .75rem;
            font-size: .875rem; 
            color: #6b7280; /* gray-500 */
            transition: all .15s;
        }
        html.dark .side-item {
            color: #9ca3af; /* gray-400 */
        }
        .side-item:hover { background: var(--hover); color: #1e3a5f; }
        html.dark .side-item:hover { color: #ffffff; }
        .side-item.is-active { background: var(--active); color: #1e3a5f; font-weight: 600; border-left: 3px solid #2f4f8f; }
        html.dark .side-item.is-active { color: #ffffff; }
    </style>
</head>
<body class="pa-bg pa-text font-sans antialiased overflow-hidden">

    {{-- ═════════════ BACKGROUND NETWORK ═════════════ --}}
    <div class="fixed inset-0 z-0 pointer-events-none">
        @include('partials.network-bg')
        <div class="absolute inset-0 bg-gradient-to-br from-white/70 via-white/50 to-transparent dark:from-navy-950/90 dark:via-navy-950/70 dark:to-transparent pointer-events-none"></div>
    </div>

    <div class="relative z-10 flex h-[100dvh]">

        {{-- ═════════════ SIDEBAR ═════════════ --}}
        <aside class="w-64 flex-shrink-0 bg-white/80 dark:bg-navy-900/80 backdrop-blur-md border-r border-gray-200 dark:border-navy-800 flex flex-col h-full">
            
            {{-- Logo --}}
            <div class="p-4 border-b border-gray-200 dark:border-navy-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-display font-bold text-xl text-navy-900 dark:text-white">
                    <span class="w-8 h-8 rounded-lg bg-navy-600 flex items-center justify-center text-white text-sm shadow-md">P</span>
                    PAIRE <span class="text-xs font-normal text-red-500 ml-1">ADMIN</span>
                </a>
            </div>

            {{-- Menu Sidebar --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-1">
                <p class="px-2 mb-2 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Main Menu</p>
                <a href="{{ route('admin.dashboard') }}" class="side-item {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.chat.index') }}" class="side-item {{ request()->routeIs('admin.chat.*') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Chat Session
                </a>
                <a href="{{ route('admin.projects.index') }}" class="side-item {{ request()->routeIs('admin.projects.*') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
                    {{ __('admin.projects.nav') }}
                </a>
                <a href="{{ route('admin.userstory.index') }}" class="side-item {{ request()->routeIs('admin.userstory.*') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    User Story
                </a>
                <a href="{{ route('admin.persona.index') }}" class="side-item {{ request()->routeIs('admin.persona.*') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Persona
                </a>
                <a href="{{ route('admin.knowledge.index') }}" class="side-item {{ request()->routeIs('admin.knowledge.*') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Knowledge Base
                </a>
                <a href="{{ route('admin.users.index') }}" class="side-item {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Users
                    @php
                        $resetPending = request()->routeIs('admin.users.*')
                            ? 0
                            : \App\Models\User::where('role', 'user')->whereNotNull('password_reset_requested_at')->count();
                    @endphp
                    @unless (request()->routeIs('admin.users.*'))
                        <span id="users-reset-dot"
                              data-url="{{ route('admin.users.pending-reset') }}"
                              title="{{ __('forgot.admin_dot_title') }}"
                              class="{{ $resetPending > 0 ? '' : 'hidden' }} ml-auto relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                        </span>
                    @endunless
                </a>
                <a href="{{ route('admin.metric-logs.index') }}" class="side-item {{ request()->routeIs('admin.metric-logs.*') ? 'is-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    {{ __('admin.metric_log.nav_metric_log') }}
                </a>
            </div>

            {{-- Footer Sidebar: Profil Admin --}}
            <div class="p-4 border-t border-gray-200 dark:border-navy-800" x-data="{ profileOpen: false }">
                <div class="relative">
                    {{-- Tombol Profil --}}
                    <button type="button" @click="profileOpen = !profileOpen" @click.outside="profileOpen = false"
                            class="w-full flex items-center gap-3 p-2 rounded-xl hover:bg-gray-200 dark:hover:bg-navy-800 transition text-left">
                        <span class="w-9 h-9 shrink-0 rounded-full bg-red-600 text-white flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="flex-1 min-w-0">
                            <span class="block text-sm font-medium text-gray-900 dark:text-white truncate">{{ Auth::user()->name }}</span>
                            <span class="block text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</span>
                        </span>
                        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="profileOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                    </button>

                    {{-- Drop-up Menu --}}
                    <div x-show="profileOpen" x-cloak x-transition.origin.bottom
                         class="absolute bottom-full left-0 w-full mb-2 bg-white dark:bg-navy-900 border border-gray-200 dark:border-navy-800 rounded-xl shadow-xl z-50 py-1 overflow-hidden">
                        <a href="{{ route('admin.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-navy-800">
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        {{-- ═════════════ MAIN CONTENT ═════════════ --}}
        <main class="flex-1 flex flex-col h-full overflow-hidden">
            
            {{-- Header --}}
            <header class="h-14 shrink-0 flex items-center justify-between px-6 border-b border-gray-200 dark:border-navy-800 bg-white/50 dark:bg-navy-950/50 backdrop-blur-sm">
                <h1 class="text-lg font-semibold text-navy-900 dark:text-white">@yield('page-title', 'Admin Dashboard')</h1>
                <div class="flex items-center gap-4">
                    <span class="text-xs px-3 py-1 rounded-full bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300 font-semibold">ADMIN MODE</span>
                    
                    {{-- Tombol Toggle Dark Mode --}}
                    {{-- Language Switcher (IDN/ENG) --}}
                    @include('partials.language-switcher')

                    <button type="button" id="theme-toggle" aria-label="Toggle theme"
                            class="p-2 rounded-full text-gray-500 hover:bg-gray-200 dark:text-gray-400 dark:hover:bg-navy-800 transition">
                        <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    </button>

                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ Auth::user()->name }}</span>
                </div>
            </header>

            {{-- Konten --}}
            <div class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </div>
        </main>
    </div>

    {{-- Script Toggle Dark Mode --}}
    <script>
        document.getElementById('theme-toggle')?.addEventListener('click', () => {
            const html = document.documentElement;
            const isDark = html.classList.contains('dark');
            if (isDark) {
                html.classList.remove('dark');
                localStorage.setItem('paire-theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('paire-theme', 'dark');
            }
        });
    </script>
    @include('partials.ui-feedback')
    {{-- Titik merah permintaan reset password: diperbarui tiap 30 detik --}}
    <script>
        (function () {
            const dot = document.getElementById('users-reset-dot');
            if (!dot) return;
            const refresh = () => {
                if (document.hidden) return;
                fetch(dot.dataset.url, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.ok ? r.json() : null)
                    .then(d => { if (d) dot.classList.toggle('hidden', !(d.count > 0)); })
                    .catch(() => {});
            };
            setInterval(refresh, 30000);
        })();
    </script>
</body>
</html>