<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $current?->title ?? 'Chat Baru' }} — PAIRE</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.theme')

    <style>
        :root {
            --hover: #eef2f7;
            --active: #e3eaf5;
            --bubble-user: #2f4f8f;
        }
        html.dark {
            --hover: #1a2a55;
            --active: #1f3266;
            --bubble-user: #2f4f8f;
        }

        /* ===== Sidebar ===== */
        .side-btn {
            display: flex; align-items: center; gap: .5rem;
            padding: .6rem .75rem; border-radius: .75rem;
            font-size: .875rem; font-weight: 600; color: var(--text-main);
            border: 1px solid var(--border);
            transition: background-color .15s;
        }
        .side-btn:hover { background: var(--hover); }

        .menu-row {
            display: flex; align-items: center; gap: .625rem; width: 100%;
            padding: .5rem .75rem; font-size: .875rem; text-align: left;
            color: var(--text-main); transition: background-color .15s;
        }
        .menu-row:hover { background: var(--hover); }
        .menu-row.is-danger { color: #dc2626; }
        html.dark .menu-row.is-danger { color: #f87171; }

        .pop {
            background: var(--surface); border: 1px solid var(--border);
            box-shadow: 0 20px 40px -12px rgba(15, 31, 61, .25);
        }
        html.dark .pop { box-shadow: 0 20px 40px -12px rgba(0, 0, 0, .6); }

        .side-item {
            display: flex; align-items: center; gap: .5rem;
            padding: .55rem 2rem .55rem .75rem; border-radius: .75rem;
            font-size: .875rem; color: var(--text-muted);
            transition: background-color .15s, color .15s;
        }
        .side-item:hover { background: var(--hover); color: var(--text-main); }
        .side-item.is-active { background: var(--active); color: var(--text-main); font-weight: 600; }

        .row-dots {
            position: absolute; right: .25rem; top: 50%; transform: translateY(-50%);
            width: 1.75rem; height: 1.75rem; border-radius: .5rem;
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted); opacity: 0;
            transition: opacity .15s, background-color .15s;
        }
        .group:hover .row-dots, .row-dots.is-open, .row-dots:focus-visible { opacity: 1; }
        .row-dots:hover { background: var(--hover); }
        @media (hover: none) { .row-dots { opacity: 1; } }

        .rename-input {
            width: 100%; padding: .5rem .75rem; border-radius: .75rem; font-size: .875rem;
            background: var(--page-bg); color: var(--text-main);
            border: 1px solid var(--accent); outline: none;
        }

        /* ===== Bubble ===== */
        .bubble { padding: .7rem 1rem; border-radius: 1.25rem; font-size: .9375rem; line-height: 1.65; max-width: 85%; }
        @media (min-width: 640px) { .bubble { max-width: 75%; } }
        .bubble-user { background: var(--bubble-user); color: #fff; border-bottom-right-radius: .4rem; }
        .bubble-ai {
            background: var(--surface); border: 1px solid var(--border); color: var(--text-main);
            border-bottom-left-radius: .4rem; box-shadow: 0 1px 2px rgba(15, 31, 61, .05);
        }
        .bubble-error { border-color: #f87171; color: #dc2626; }
        html.dark .bubble-error { color: #fca5a5; }

        /* ===== Format isi jawaban (list dengan hanging indent) ===== */
        .prose-chat p { margin: 0 0 .75rem; }
        .prose-chat p:last-child, .prose-chat ol:last-child, .prose-chat ul:last-child { margin-bottom: 0; }
        .prose-chat ol, .prose-chat ul { margin: 0 0 .75rem; padding-left: 1.5rem; }
        .prose-chat ol { list-style: decimal; }
        .prose-chat ul { list-style: disc; }
        .prose-chat li { margin-bottom: .5rem; padding-left: .25rem; }
        .prose-chat li:last-child { margin-bottom: 0; }
        .prose-chat li::marker { font-weight: 600; color: var(--accent); }
        .prose-chat code {
            padding: .1rem .35rem; border-radius: .35rem; font-size: .85em;
            background: var(--hover); font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        }

        /* ===== Animasi mengetik "..." ===== */
        .typing { display: inline-flex; align-items: center; gap: 5px; padding: .35rem 0; }
        .typing span {
            width: 7px; height: 7px; border-radius: 9999px; background: var(--text-muted);
            animation: pa-bounce 1.2s infinite ease-in-out;
        }
        .typing span:nth-child(2) { animation-delay: .15s; }
        .typing span:nth-child(3) { animation-delay: .3s; }
        @keyframes pa-bounce {
            0%, 60%, 100% { transform: translateY(0); opacity: .4; }
            30% { transform: translateY(-5px); opacity: 1; }
        }

        /* ===== Input ===== */
        .composer {
            background: var(--surface); border: 1px solid var(--border); border-radius: 1.25rem;
            box-shadow: 0 4px 20px -8px rgba(15, 31, 61, .18);
            transition: border-color .2s, box-shadow .2s;
        }
        .composer:focus-within { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(47, 79, 143, .15); }
        .composer textarea {
            display: block; width: 100%; resize: none; border: 0; outline: 0; box-shadow: none;
            background: transparent; color: var(--text-main);
            padding: .85rem 3.25rem .85rem 1rem; font-size: .9375rem; line-height: 1.5; max-height: 160px;
        }
        .composer textarea::placeholder { color: var(--text-muted); }
        .send-btn {
            position: absolute; right: .5rem; bottom: .5rem; width: 2.25rem; height: 2.25rem;
            border-radius: .75rem; background: #2f4f8f; color: #fff;
            display: flex; align-items: center; justify-content: center;
            transition: opacity .2s, transform .2s;
        }
        .send-btn:hover:not(:disabled) { transform: translateY(-1px); }
        .send-btn:disabled { opacity: .35; cursor: not-allowed; }

        .dots-btn {
            width: 3.25rem; height: 3.25rem; flex-shrink: 0; border-radius: 1.1rem;
            display: flex; align-items: center; justify-content: center;
            background: var(--surface); border: 1px solid var(--border); color: var(--text-muted);
            box-shadow: 0 4px 20px -8px rgba(15, 31, 61, .18);
            transition: color .2s, background-color .2s;
        }
        .dots-btn:hover, .dots-btn.is-open { color: var(--text-main); background: var(--hover); }

        /* ===== Kartu menu popup (gaya soft/neumorphic) ===== */
        .neo-card {
            display: flex; flex-direction: column; align-items: flex-start; gap: .75rem;
            padding: .9rem; border-radius: 1rem; background: var(--surface);
            border: 1px solid var(--border); color: var(--text-main);
            box-shadow: 6px 6px 14px rgba(15, 31, 61, .10), -5px -5px 12px rgba(255, 255, 255, .9);
            transition: transform .2s, box-shadow .2s;
        }
        html.dark .neo-card { box-shadow: 6px 6px 14px rgba(0, 0, 0, .45), -4px -4px 10px rgba(134, 166, 219, .05); }
        .neo-card:hover { transform: translateY(-2px); }
        .neo-icon {
            width: 2.5rem; height: 2.5rem; border-radius: 9999px;
            display: flex; align-items: center; justify-content: center;
            background: var(--page-bg); color: var(--accent);
            box-shadow: inset 2px 2px 5px rgba(15, 31, 61, .12), inset -2px -2px 5px rgba(255, 255, 255, .8);
        }
        html.dark .neo-icon { box-shadow: inset 2px 2px 5px rgba(0, 0, 0, .5), inset -2px -2px 5px rgba(134, 166, 219, .06); }

        .persona-select {
            padding: .35rem 2rem .35rem .75rem; border-radius: .6rem; font-size: .8125rem; font-weight: 600;
            background-color: var(--surface); color: var(--text-main); border: 1px solid var(--border);
        }
        .chip {
            padding: .3rem .75rem; border-radius: 9999px; font-size: .75rem; font-weight: 600;
            background: var(--hover); color: var(--accent); border: 1px solid var(--border);
        }
    </style>
</head>
<body class="pa-bg pa-text font-sans antialiased overflow-hidden">

@php
    // Menu yang sama dipakai di dropdown sidebar dan popup titik tiga
    $menuItems = [
        ['Dashboard',            route('dashboard'),       'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z'],
        ['User Story Generator', route('userstory.index'), 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ['Halaman Utama',        route('home'),            'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
    ];

    $init = [
        'currentId' => $current?->getKey(),
        'personaId' => $current?->persona_id ?? optional($personas->first())['id'] ?? null,
        'topology'  => $current?->topology ?? 't1',
        'personas'  => $personas->values(),
        'sessions'  => $sessions->map(fn ($s) => [
            'id'        => $s->getKey(),
            'title'     => $s->title,
            'is_pinned' => (bool) $s->is_pinned,
            'ts'        => $s->updated_at->timestamp * 1000,
        ])->values(),
        'messages'  => $messages->map(fn ($m) => [
            'role'    => $m->role,
            'content' => $m->message,
        ])->values(),
        'urls' => [
            'index'   => route('sessions.index'),
            'store'   => route('sessions.store'),
            'show'    => route('sessions.show', '__ID__'),
            'send'    => route('sessions.messages.store', '__ID__'),
            'pin'     => route('sessions.pin', '__ID__'),
            'rename'  => route('sessions.rename', '__ID__'),
            'destroy' => route('sessions.destroy', '__ID__'),
            'export'  => route('sessions.export', '__ID__'),
        ],
    ];
@endphp

<div x-data="chatApp(@js($init))" x-init="boot()" @keydown.escape.window="closeAll()" class="flex h-[100dvh]">

    {{-- Overlay mobile --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

    {{-- ═════════════ SIDEBAR ═════════════ --}}
    <aside class="fixed lg:static inset-y-0 left-0 z-50 w-72 shrink-0 pa-surface border-r pa-border flex flex-col transition-transform duration-300"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        {{-- 1. Tombol menu (dropdown) --}}
        <div class="p-3 relative" @click.outside="menuOpen = false">
            <button type="button" @click="menuOpen = !menuOpen" class="side-btn w-full justify-between">
                <span class="flex items-center gap-2.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    Menu
                </span>
                <svg class="w-4 h-4 transition-transform" :class="menuOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div x-show="menuOpen" x-cloak x-transition.origin.top
                 class="pop absolute left-3 right-3 top-full mt-1 z-20 rounded-xl py-1.5 overflow-hidden">
                @foreach ($menuItems as [$label, $url, $icon])
                    <a href="{{ $url }}" class="menu-row">
                        <svg class="w-4 h-4 pa-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- 2. New Chat --}}
        <div class="px-3">
            <a href="{{ route('sessions.index') }}" @click="newChat($event)"
               class="flex items-center justify-center gap-2 w-full px-3 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                New Chat
            </a>
        </div>

        {{-- 3. Riwayat session (scroll) --}}
        <div class="flex-1 min-h-0 overflow-y-auto px-3 mt-5 pb-2" @scroll.passive="rowMenu = null">
            <p class="px-2 mb-2 text-[11px] font-semibold uppercase tracking-wider pa-muted">Riwayat Session</p>

            <template x-if="!sessions.length">
                <p class="px-2 text-sm pa-muted">Belum ada session.</p>
            </template>

            <div class="space-y-0.5">
                <template x-for="s in sortedSessions" :key="s.id">
                    <div class="group relative">
                        <template x-if="renamingId !== s.id">
                            <a :href="url(urls.show, s.id)" class="side-item" :class="s.id === currentId && 'is-active'">
                                <svg x-show="s.is_pinned" class="w-3.5 h-3.5 shrink-0 pa-accent" fill="currentColor" viewBox="0 0 24 24"><path d="M16 9V4l1 0c.55 0 1-.45 1-1s-.45-1-1-1H7c-.55 0-1 .45-1 1s.45 1 1 1l1 0v5c0 1.66-1.34 3-3 3v2h5.97v7l1 1 1-1v-7H19v-2c-1.66 0-3-1.34-3-3z"/></svg>
                                <span class="truncate" x-text="s.title"></span>
                            </a>
                        </template>

                        <template x-if="renamingId === s.id">
                            <input id="rename-input" type="text" maxlength="80" class="rename-input"
                                   x-model="renameValue"
                                   @keydown.enter.prevent="saveRename()"
                                   @keydown.escape.stop="renamingId = null"
                                   @blur="saveRename()">
                        </template>

                        <button type="button" class="row-dots" x-show="renamingId !== s.id"
                                :class="rowMenu && rowMenu.id === s.id && 'is-open'"
                                @click.prevent="openRowMenu($event, s)" aria-label="Opsi session">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.7"/><circle cx="12" cy="12" r="1.7"/><circle cx="12" cy="19" r="1.7"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- 4. Akun user (dropup) --}}
        <div class="relative p-3 border-t pa-border" @click.outside="userOpen = false">
            <div x-show="userOpen" x-cloak x-transition.origin.bottom
                 class="pop absolute left-3 right-3 bottom-full mb-2 rounded-xl py-1.5 overflow-hidden">
                <a href="{{ route('profile.edit') }}" class="menu-row">
                    <svg class="w-4 h-4 pa-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="menu-row is-danger">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Logout
                    </button>
                </form>
            </div>

            <button type="button" @click="userOpen = !userOpen"
                    class="w-full flex items-center gap-3 p-2 rounded-xl hover:bg-[var(--hover)] transition-colors text-left">
                <span class="w-9 h-9 shrink-0 rounded-full bg-navy-600 text-white flex items-center justify-center font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-medium pa-text truncate">{{ Auth::user()->name }}</span>
                    <span class="block text-xs pa-muted truncate">{{ Auth::user()->email }}</span>
                </span>
                <svg class="w-4 h-4 pa-muted transition-transform" :class="userOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
            </button>
        </div>
    </aside>

    {{-- Menu titik tiga per-session (fixed agar tidak terpotong area scroll) --}}
    <div x-show="rowMenu" x-cloak x-transition.opacity.duration.100ms @click.outside="rowMenu = null"
         :style="rowMenu ? `top:${rowMenu.y}px; left:${rowMenu.x}px` : ''"
         class="pop fixed z-[70] w-44 rounded-xl py-1.5 overflow-hidden">
        <button type="button" class="menu-row" @click="togglePin(rowMenu.id)">
            <svg class="w-4 h-4 pa-accent" fill="currentColor" viewBox="0 0 24 24"><path d="M16 9V4l1 0c.55 0 1-.45 1-1s-.45-1-1-1H7c-.55 0-1 .45-1 1s.45 1 1 1l1 0v5c0 1.66-1.34 3-3 3v2h5.97v7l1 1 1-1v-7H19v-2c-1.66 0-3-1.34-3-3z"/></svg>
            <span x-text="rowMenu && rowMenu.pinned ? 'Lepas pin' : 'Pin'"></span>
        </button>
        <button type="button" class="menu-row" @click="startRename(rowMenu.id)">
            <svg class="w-4 h-4 pa-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            Rename
        </button>
        <button type="button" class="menu-row is-danger" @click="removeSession(rowMenu.id)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            Delete
        </button>
    </div>

    {{-- ═════════════ AREA CHAT ═════════════ --}}
    <div class="flex-1 min-w-0 flex flex-col h-full">

        {{-- Header --}}
        <header class="h-14 shrink-0 flex items-center justify-between gap-3 px-3 sm:px-5 border-b pa-border pa-nav backdrop-blur-md">
            <div class="flex items-center gap-2 min-w-0">
                <button type="button" class="lg:hidden p-2 -ml-1 pa-muted" @click="sidebarOpen = true" aria-label="Buka sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-sm sm:text-base font-semibold pa-text truncate" x-text="title"></h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                {{-- Persona & topologi dipilih lewat pop-up; di sini hanya ditampilkan --}}
                <template x-if="currentId">
                    <span class="chip" x-text="personaName + ' · ' + topology.toUpperCase()"></span>
                </template>

                <button type="button" id="theme-toggle" aria-label="Toggle theme"
                        class="p-2 rounded-full pa-muted hover:bg-[var(--hover)] transition-colors">
                    <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
            </div>
        </header>

        {{-- Pesan --}}
        <div x-ref="scroller" class="flex-1 overflow-y-auto">
            <div class="max-w-3xl mx-auto px-4 py-6 space-y-6">

                {{-- Empty state --}}
                <div x-show="!messages.length && !loading" class="text-center pt-[12vh]">
                    <div class="w-14 h-14 mx-auto mb-5 rounded-2xl bg-navy-600 text-white flex items-center justify-center text-xl font-display font-bold shadow-lg">P</div>
                    <h2 class="text-2xl sm:text-3xl font-display font-bold pa-text mb-2">Mulai wawancara</h2>
                    <p class="pa-muted max-w-md mx-auto">Tulis pertanyaan pertamamu. Sebelum dikirim, kamu akan diminta mengatur nama session, persona, dan topologi.</p>
                </div>

                <template x-for="(m, i) in messages" :key="i">
                    <div class="flex items-start gap-3" :class="m.role === 'user' ? 'justify-end' : 'justify-start'">
                        <template x-if="m.role !== 'user'">
                            <div class="w-8 h-8 shrink-0 rounded-full bg-navy-600 text-white text-xs font-bold flex items-center justify-center"
                                 x-text="personaName ? personaName.charAt(0).toUpperCase() : 'P'"></div>
                        </template>

                        <div class="bubble" :class="[m.role === 'user' ? 'bubble-user' : 'bubble-ai', m.error && 'bubble-error']">
                            <template x-if="m.role === 'user'">
                                <div class="whitespace-pre-wrap break-words" x-text="m.content"></div>
                            </template>
                            <template x-if="m.role !== 'user'">
                                <div class="prose-chat break-words" x-html="renderMd(m.content)"></div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Loading "..." --}}
                <div x-show="loading" x-cloak class="flex items-start gap-3">
                    <div class="w-8 h-8 shrink-0 rounded-full bg-navy-600 text-white text-xs font-bold flex items-center justify-center"
                         x-text="personaName ? personaName.charAt(0).toUpperCase() : 'P'"></div>
                    <div class="bubble bubble-ai">
                        <span class="typing" aria-label="Persona sedang mengetik"><span></span><span></span><span></span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Input --}}
        <div class="shrink-0 px-3 sm:px-5 pb-4 pt-2">
            <div class="max-w-3xl mx-auto flex items-end gap-2">

                <div class="composer relative flex-1">
                    <textarea x-ref="input" x-model="input" rows="1" placeholder="Tulis pertanyaan wawancara…"
                              @input="fitInput()"
                              @keydown.enter="if (!$event.shiftKey && !$event.isComposing) { $event.preventDefault(); send(); }"></textarea>
                    <button type="button" class="send-btn" @click="send()" :disabled="!input.trim() || loading" aria-label="Kirim">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    </button>
                </div>

                {{-- Titik tiga di kanan input --}}
                <div class="relative" @click.outside="morePopup = false">
                    <div x-show="morePopup" x-cloak x-transition.origin.bottom.right
                         class="pop absolute bottom-full right-0 mb-3 w-[min(92vw,26rem)] p-3 rounded-2xl">
                        <div class="grid grid-cols-3 gap-3">
                            @foreach ($menuItems as [$label, $url, $icon])
                                <a href="{{ $url }}" class="neo-card">
                                    <span class="neo-icon">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
                                    </span>
                                    <span class="text-xs font-medium leading-snug">{{ $label }}</span>
                                </a>
                            @endforeach

                            {{-- Export transkrip PDF (hanya di session yang sudah tersimpan) --}}
                            <a x-show="currentId" x-cloak :href="url(urls.export, currentId)" class="neo-card">
                                <span class="neo-icon">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17v2a2 2 0 002 2h14a2 2 0 002-2v-2M7 4h7l5 5v3"/></svg>
                                </span>
                                <span class="text-xs font-medium leading-snug">Export PDF</span>
                            </a>
                        </div>
                    </div>

                    <button type="button" class="dots-btn" :class="morePopup && 'is-open'" @click="morePopup = !morePopup" aria-label="Menu lainnya">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
                    </button>
                </div>
            </div>
            <p class="text-center text-[11px] pa-muted mt-2">Persona agent dapat keliru. Verifikasi informasi penting.</p>
        </div>
    </div>

    {{-- ═════════════ POP-UP PENGATURAN SESSION ═════════════
         Muncul saat pesan pertama dikirim. Pesan ditahan sampai form disimpan. --}}
    <div x-show="showSetup" x-cloak x-transition.opacity
         class="fixed inset-0 z-[80] flex items-center justify-center p-4 bg-black/50"
         @click.self="showSetup = false">
        <div class="pop w-full max-w-md rounded-2xl p-6" @click.stop>
            <h3 class="text-lg font-display font-bold pa-text">Atur Session</h3>
            <p class="text-sm pa-muted mt-1 mb-5">Pesan pertamamu akan dikirim setelah session disimpan.</p>

            <label class="block text-sm font-medium pa-text mb-1.5">Nama session</label>
            <input type="text" maxlength="80" x-model="setup.title" class="rename-input mb-4"
                   @keydown.enter.prevent="confirmSetup()">

            <label class="block text-sm font-medium pa-text mb-1.5">Persona agent</label>
            <select x-model.number="setup.persona_id" class="persona-select w-full mb-1" :disabled="!personas.length">
                <template x-for="p in personas" :key="p.id">
                    <option :value="p.id" x-text="p.name"></option>
                </template>
            </select>
            <p x-show="!personas.length" class="text-xs text-red-500 mb-3">Belum ada persona di database.</p>
            <div class="mb-4"></div>

            <label class="block text-sm font-medium pa-text mb-1.5">Topologi</label>
            <div class="grid grid-cols-3 gap-2 mb-6">
                <template x-for="t in ['t1','t2','t3']" :key="t">
                    <button type="button" @click="setup.topology = t"
                            class="py-2.5 rounded-xl text-sm font-semibold border transition-colors"
                            :style="setup.topology === t
                                ? 'background: var(--accent); color: var(--page-bg); border-color: var(--accent)'
                                : 'background: var(--surface); color: var(--text-main); border-color: var(--border)'"
                            x-text="t.toUpperCase()"></button>
                </template>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showSetup = false"
                        class="px-4 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)]">Batal</button>
                <button type="button" @click="confirmSetup()"
                        :disabled="!setup.title.trim() || !setup.persona_id"
                        class="px-4 py-2 rounded-xl text-sm font-semibold bg-navy-700 hover:bg-navy-800 text-white disabled:opacity-40 disabled:cursor-not-allowed">
                    Simpan &amp; Kirim
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    /* Render teks jawaban: paragraf, list bernomor/bullet (hanging indent), bold, italic, code.
       Baris lanjutan di bawah item list otomatis menjadi bagian item tersebut. */
    function renderMd(src) {
        const esc = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        const inl = s => esc(s)
            .replace(/`([^`]+)`/g, '<code>$1</code>')
            .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
            .replace(/(^|[^*\w])\*([^*\n]+)\*(?!\w)/g, '$1<em>$2</em>');

        const out = [];
        let para = [], list = null, blank = false;

        const flushPara = () => {
            if (para.length) { out.push('<p>' + para.map(inl).join('<br>') + '</p>'); para = []; }
        };
        const flushList = () => {
            if (!list) return;
            const lis = list.items.map(it => '<li>' + it.map(inl).join('<br>') + '</li>').join('');
            out.push(list.type === 'ol'
                ? '<ol' + (list.start > 1 ? ' start="' + list.start + '"' : '') + '>' + lis + '</ol>'
                : '<ul>' + lis + '</ul>');
            list = null;
        };

        for (const raw of String(src || '').replace(/\r/g, '').split('\n')) {
            const ol = raw.match(/^\s*(\d+)[.)]\s+(.+)$/);
            const ul = raw.match(/^\s*[-*•]\s+(.+)$/);
            const hd = raw.match(/^\s{0,3}#{1,6}\s+(.+)$/);

            if (ul && list && list.type === 'ol' && /^\s{2,}/.test(raw)) {
                list.items[list.items.length - 1].push('• ' + ul[1]);   // sub-bullet di dalam item bernomor
                blank = false;
            } else if (ol || ul) {
                flushPara();
                const type = ol ? 'ol' : 'ul';
                if (list && list.type !== type) flushList();
                if (!list) list = { type, start: ol ? parseInt(ol[1], 10) : 1, items: [] };
                list.items.push([ol ? ol[2] : ul[1]]);
                blank = false;
            } else if (raw.trim() === '') {
                if (!list) flushPara();
                blank = true;
            } else if (hd) {
                flushPara(); flushList();
                out.push('<p><strong>' + inl(hd[1]) + '</strong></p>');
                blank = false;
            } else if (list && (!blank || /^\s{2,}/.test(raw))) {
                list.items[list.items.length - 1].push(raw.trim());     // lanjutan item
                blank = false;
            } else {
                flushList();
                para.push(raw);
                blank = false;
            }
        }
        flushPara(); flushList();
        return out.join('');
    }

    function chatApp(init) {
        return {
            ...init,
            input: '', loading: false,
            sidebarOpen: false, menuOpen: false, userOpen: false, morePopup: false,
            rowMenu: null, renamingId: null, renameValue: '',

            // Pop-up pengaturan session
            showSetup: false, pendingText: '',
            setup: { title: '', persona_id: null, topology: 't1' },

            boot() {
                this.$nextTick(() => { this.scrollDown(false); this.$refs.input?.focus(); });
            },

            get sortedSessions() {
                return [...this.sessions].sort((a, b) =>
                    (Number(b.is_pinned) - Number(a.is_pinned)) || (b.ts - a.ts));
            },
            get personaName() {
                const p = this.personas.find(p => p.id === this.personaId);
                return p ? p.name : 'Persona';
            },
            get title() {
                const s = this.sessions.find(s => s.id === this.currentId);
                return s ? s.title : 'Chat Baru';
            },

            url(tpl, id) { return tpl.replace('__ID__', id); },
            renderMd,

            async api(url, method, body) {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: body ? JSON.stringify(body) : undefined,
                });

                if (!res.ok) {
                    let detail = '';
                    try { const j = await res.json(); detail = j.message || j.detail || ''; } catch (_) {}
                    throw new Error(detail || ('HTTP ' + res.status));
                }

                return res.json();   // wajib ada
            },

            closeAll() {
                this.menuOpen = false; this.userOpen = false; this.morePopup = false;
                this.rowMenu = null; this.showSetup = false;
            },

            /* Chat baru: kalau sudah di draft kosong, tidak perlu reload. Tidak ada record dibuat. */
            newChat(e) {
                if (!this.currentId && !this.messages.length) {
                    e.preventDefault();
                    this.sidebarOpen = false;
                    this.$refs.input.focus();
                }
            },

            fitInput() {
                const el = this.$refs.input;
                el.style.height = 'auto';
                el.style.height = Math.min(el.scrollHeight, 160) + 'px';
            },

            scrollDown(smooth = true) {
                this.$nextTick(() => {
                    const el = this.$refs.scroller;
                    el.scrollTo({ top: el.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
                });
            },

            /* Klik kirim: chat baru -> tahan pesan, tampilkan form session dulu */
            send() {
                const text = this.input.trim();
                if (!text || this.loading) return;

                if (!this.currentId) {
                    this.openSetup(text);
                    return;
                }
                this.deliver(text);
            },

            openSetup(text) {
                this.pendingText = text;
                this.setup = {
                    title: text.replace(/\s+/g, ' ').slice(0, 50),
                    persona_id: this.personaId ?? (this.personas[0] ? this.personas[0].id : null),
                    topology: this.topology || 't1',
                };
                this.showSetup = true;
            },

            /* Simpan form -> session dibuat -> pesan yang ditahan dikirim ke agent */
            confirmSetup() {
                if (!this.setup.title.trim() || !this.setup.persona_id) return;
                this.showSetup = false;
                this.personaId = this.setup.persona_id;
                this.topology = this.setup.topology;
                this.deliver(this.pendingText);
            },

            async deliver(text) {
                this.input = '';
                this.$nextTick(() => this.fitInput());
                this.messages.push({ role: 'user', content: text });
                this.loading = true;
                this.scrollDown();

                try {
                    let data;
                    if (!this.currentId) {
                        // Pesan pertama -> session baru dibuat dari data form
                        data = await this.api(this.urls.store, 'POST', {
                            message: text,
                            title: this.setup.title.trim(),
                            persona_id: this.personaId,
                            topology: this.topology,
                        });
                        this.sessions.push(data.session);
                        this.currentId = data.session.id;
                        history.replaceState(null, '', data.session.url);
                    } else {
                        data = await this.api(this.url(this.urls.send, this.currentId), 'POST', { message: text });
                        const s = this.sessions.find(s => s.id === this.currentId);
                        if (s) s.ts = Date.now();
                    }
                    this.messages.push({ role: 'assistant', content: data.reply });
                } catch (e) {
                    this.messages.push({
                        role: 'assistant', error: true,
                        content: 'Maaf, persona agent belum bisa menjawab. ' + e.message,
                    });
                } finally {
                    this.loading = false;
                    this.scrollDown();
                }
            },

            /* ===== Menu session ===== */
            openRowMenu(e, s) {
                if (this.rowMenu && this.rowMenu.id === s.id) { this.rowMenu = null; return; }
                const r = e.currentTarget.getBoundingClientRect();
                let y = r.bottom + 4;
                if (y + 150 > window.innerHeight) y = r.top - 150 - 4;
                this.rowMenu = { id: s.id, x: Math.max(8, r.right - 176), y, pinned: s.is_pinned };
            },

            async togglePin(id) {
                this.rowMenu = null;
                const s = this.sessions.find(s => s.id === id);
                if (!s) return;
                const prev = s.is_pinned;
                s.is_pinned = !prev;
                try { await this.api(this.url(this.urls.pin, id), 'PATCH'); }
                catch (e) { s.is_pinned = prev; }
            },

            startRename(id) {
                this.rowMenu = null;
                const s = this.sessions.find(s => s.id === id);
                if (!s) return;
                this.renamingId = id;
                this.renameValue = s.title;
                this.$nextTick(() => {
                    const el = document.getElementById('rename-input');
                    el?.focus(); el?.select();
                });
            },

            async saveRename() {
                const id = this.renamingId;
                if (id === null) return;
                this.renamingId = null;
                const title = this.renameValue.trim();
                const s = this.sessions.find(s => s.id === id);
                if (!s || !title || title === s.title) return;
                const prev = s.title;
                s.title = title;
                try { await this.api(this.url(this.urls.rename, id), 'PATCH', { title }); }
                catch (e) { s.title = prev; }
            },

            async removeSession(id) {
                this.rowMenu = null;
                if (!confirm('Hapus session ini? Tindakan ini tidak dapat dibatalkan.')) return;
                try { await this.api(this.url(this.urls.destroy, id), 'DELETE'); }
                catch (e) { alert('Gagal menghapus session.'); return; }
                this.sessions = this.sessions.filter(s => s.id !== id);
                if (id === this.currentId) window.location.href = this.urls.index;
            },
        };
    }
</script>
</body>
</html>