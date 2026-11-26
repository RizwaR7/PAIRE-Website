<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('header', __('dashboard.title')) — PAIRE</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.theme')

    <style>
        /* Tombol Profile & Logout di sidebar: ukuran identik agar rata */
        .pa-side-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 2.25rem;
            padding: 0 .75rem;
            border: 0;
            border-radius: .5rem;
            font-size: .75rem;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            transition: background-color .2s, color .2s;
        }
        .pa-side-btn.is-profile { background: #eef2f7; color: #0f1f3d; }
        .pa-side-btn.is-profile:hover { background: #e2e8f0; }
        .pa-side-btn.is-logout  { background: #fde8e8; color: #dc2626; }
        .pa-side-btn.is-logout:hover  { background: #fbd5d5; }

        html.dark .pa-side-btn.is-profile { background: #1a2a55; color: #e5e7eb; }
        html.dark .pa-side-btn.is-profile:hover { background: #23366b; }
        html.dark .pa-side-btn.is-logout  { background: rgba(248,113,113,.14); color: #f87171; }
        html.dark .pa-side-btn.is-logout:hover  { background: rgba(248,113,113,.24); }

        .pa-bg-gradient {
            background: linear-gradient(135deg,
                rgba(255, 255, 255, 0.85) 0%,
                rgba(255, 255, 255, 0.35) 45%,
                rgba(190, 210, 240, 0.40) 100%);
            transition: opacity .3s;
        }
        html.dark .pa-bg-gradient {
            background: linear-gradient(135deg,
                rgba(11, 21, 48, 0.80) 0%,
                rgba(11, 21, 48, 0.40) 50%,
                rgba(11, 21, 48, 0) 100%);
        }
    </style>
</head>
<body class="pa-bg pa-text font-sans antialiased">

@php
    $nav = fn ($active) => $active
        ? 'bg-navy-50 dark:bg-navy-800 text-navy-700 dark:text-white font-semibold'
        : 'pa-muted hover:bg-gray-100 dark:hover:bg-navy-800/50';
@endphp

{{-- ═════════ BACKGROUND ANIMASI (di belakang semua konten) ═════════ --}}
<div class="fixed inset-0 z-0 pa-bg">
    @include('partials.network-bg')
    {{-- Overlay gradasi, sama konsepnya seperti login/register --}}
    <div class="pa-bg-gradient absolute inset-0 pointer-events-none"></div>
</div>

<div class="relative z-10 flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 pa-surface border-r pa-border transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">

        <div class="h-16 flex items-center px-6 border-b pa-border">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display font-bold text-xl pa-text">
                <span class="w-8 h-8 rounded-lg bg-navy-600 flex items-center justify-center text-white text-sm shadow-md">P</span>
                PAIRE
            </a>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $nav(request()->routeIs('dashboard')) }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                {{ __('dashboard.title') }}
            </a>
            <a href="{{ route('sessions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $nav(request()->routeIs('sessions.*')) }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                {{ __('common.nav_chat_session') }}
            </a>
            <a href="{{ route('projects.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $nav(request()->routeIs('projects.*')) }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
                {{ __('common.nav_projects') }}
            </a>
            <a href="{{ route('personas.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $nav(request()->routeIs('personas.*')) }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                {{ __('common.nav_persona') }}
            </a>
            <a href="{{ route('userstory.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $nav(request()->routeIs('userstory.*')) }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                {{ __('common.nav_user_story_short') }}
            </a>
            <a href="{{ route('guide.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors {{ $nav(request()->routeIs('guide.*')) }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                {{ __('common.nav_guide') }}
            </a>
        </nav>

        {{-- Profil user + tombol (rata, 2 kolom sama besar) --}}
        <div class="p-4 border-t pa-border">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 shrink-0 rounded-full bg-navy-600 flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium pa-text truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs pa-muted truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('profile.edit') }}" class="pa-side-btn is-profile">{{ __('common.profile') }}</a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="pa-side-btn is-logout">{{ __('common.logout') }}</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- OVERLAY (mobile) --}}
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col lg:pl-64 w-full h-full min-w-0">

        {{-- Topbar semi-transparan agar animasi tetap terasa --}}
        <header class="h-16 pa-nav backdrop-blur-md border-b pa-border flex items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <button id="sidebar-toggle" class="lg:hidden p-2 pa-muted hover:text-navy-900 dark:hover:text-white" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg font-semibold pa-text hidden sm:block">@yield('header', __('dashboard.title'))</h1>
            </div>

            <div class="flex items-center gap-4">
                {{-- Language Switcher (IDN/ENG) --}}
                @include('partials.language-switcher')

                <button type="button" id="theme-toggle" aria-label="Toggle theme"
                        class="p-2 rounded-full pa-muted hover:bg-gray-100 dark:hover:bg-navy-800 transition-colors">
                    <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
                <a href="{{ route('home') }}" class="text-sm font-semibold text-navy-700 dark:text-navy-300 hover:text-navy-900 dark:hover:text-white transition-colors">{{ __('common.nav_home') }}</a>
            </div>
        </header>

        {{-- Konten: transparan, animasi terlihat di sela-sela card --}}
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
    document.getElementById('sidebar-toggle')?.addEventListener('click', toggleSidebar);
    overlay?.addEventListener('click', toggleSidebar);
</script>

@include('partials.ui-feedback')
</body>
</html>