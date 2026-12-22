<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $current?->title ?? __('chat.new_chat_title') }} — PAIRE</title>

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

        /* Mode malam: kolom input dan tombol kirim putih */
        html.dark .composer {
            background: #ffffff; border-color: #dbe3ee;
            box-shadow: 0 4px 20px -8px rgba(0, 0, 0, .45);
        }
        html.dark .composer:focus-within {
            border-color: #5a82c8; box-shadow: 0 0 0 3px rgba(134, 166, 219, .35);
        }
        html.dark .composer textarea { color: #0f1f3d; }
        html.dark .composer textarea::placeholder { color: #64748b; }
        html.dark .send-btn { background: #ffffff; color: #0f1f3d; border: 1px solid #cbd5e1; }
        html.dark .send-btn:hover:not(:disabled) { background: #eef2f7; }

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
        .proj-head {
            display: flex; align-items: center; gap: .5rem; width: 100%;
            padding: .5rem .5rem; border-radius: .75rem; font-size: .8125rem; font-weight: 700;
            color: var(--text-main); text-align: left; transition: background-color .15s;
        }
        .proj-head:hover { background: var(--hover); }
        .proj-count {
            margin-left: auto; font-size: .6875rem; font-weight: 600; padding: .05rem .45rem;
            border-radius: 9999px; background: var(--hover); color: var(--text-muted);
        }
        .opt-card {
            display: block; padding: .65rem .8rem; border-radius: .75rem; cursor: pointer;
            border: 1px solid var(--border); background: var(--surface); transition: border-color .15s, background-color .15s;
        }
        .opt-card.is-on { border-color: var(--accent); background: var(--hover); }
        .opt-card.is-disabled { opacity: .5; cursor: not-allowed; }
        .sec-title {
            display: flex; align-items: center; gap: .6rem; margin-bottom: .75rem;
            font-size: .6875rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--text-muted);
        }
        .sec-title::before, .sec-title::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .chip {
            padding: .3rem .75rem; border-radius: 9999px; font-size: .75rem; font-weight: 600;
            background: var(--hover); color: var(--accent); border: 1px solid var(--border);
        }

        /* ===== Dropdown persona kustom + kartu detail ===== */
        .dd-btn {
            display: flex; align-items: center; justify-content: space-between; gap: .5rem; width: 100%;
            padding: .5rem .75rem; border-radius: .6rem; font-size: .8125rem; font-weight: 600; text-align: left;
            background: var(--surface); color: var(--text-main); border: 1px solid var(--border);
        }
        .dd-btn:disabled { opacity: .5; cursor: not-allowed; }
        .dd-list {
            position: absolute; left: 0; right: 0; top: 100%; margin-top: .25rem; z-index: 30;
            max-height: 14rem; overflow-y: auto; border-radius: .75rem; padding: .25rem;
        }
        .dd-item {
            display: flex; align-items: center; justify-content: space-between; gap: .5rem; width: 100%;
            padding: .45rem .6rem; border-radius: .5rem; font-size: .8125rem; text-align: left; color: var(--text-main);
        }
        .dd-item:hover, .dd-item.is-hover { background: var(--hover); }
        .dd-item.is-on { font-weight: 700; color: var(--accent); }
        .help-card {
            position: fixed; z-index: 120; width: 20rem; max-width: calc(100vw - 1rem);
            max-height: calc(100vh - 1.5rem); overflow-y: auto;
            padding: .85rem 1rem; border-radius: 1rem;
        }
        .help-pop {
            position: absolute; left: 0; right: 0; bottom: 100%; margin-bottom: .5rem; z-index: 30;
            padding: .75rem .9rem; border-radius: .9rem; pointer-events: none;
        }
        .kv-row { display: flex; gap: .5rem; font-size: .75rem; line-height: 1.45; }
        .kv-row dt { flex: 0 0 6.5rem; color: var(--text-muted); }
        .kv-row dd { flex: 1; color: var(--text-main); }

        /* ===== Form "Buat persona baru" ===== */
        .cp-chip {
            padding: .3rem .7rem; border-radius: 9999px; font-size: .75rem; font-weight: 600;
            background: var(--surface); color: var(--text-main); border: 1px solid var(--border);
            transition: background-color .15s, border-color .15s;
        }
        .cp-chip:hover:not(:disabled) { background: var(--hover); }
        .cp-chip.is-on { background: var(--accent); color: var(--page-bg); border-color: var(--accent); }
        .cp-chip:disabled { opacity: .45; cursor: not-allowed; }
        /* Animasi saat persona dibuat */
        @keyframes cp-rot { to { transform: rotate(360deg); } }
        @keyframes cp-slide { 0% { left: -40%; } 100% { left: 100%; } }
        @keyframes cp-breathe { 0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(47, 79, 143, .35); } 50% { transform: scale(1.06); box-shadow: 0 0 0 10px rgba(47, 79, 143, 0); } }
        .cp-spinner {
            display: inline-block; flex-shrink: 0; width: 1.1rem; height: 1.1rem; border-radius: 9999px;
            border: 3px solid var(--border); border-top-color: var(--accent); animation: cp-rot .8s linear infinite;
        }
        .cp-spinner.on-dark { border-color: rgba(255, 255, 255, .35); border-top-color: #fff; }
        .cp-bar { position: relative; height: 4px; border-radius: 9999px; overflow: hidden; background: var(--hover); }
        .cp-bar::after {
            content: ''; position: absolute; top: 0; bottom: 0; width: 40%; border-radius: 9999px;
            background: var(--accent); animation: cp-slide 1.3s ease-in-out infinite;
        }
        .cp-pulse { animation: cp-breathe 1.6s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) { .cp-spinner, .cp-bar::after, .cp-pulse { animation-duration: 3s; } }
        .cp-label { display: block; font-size: .75rem; font-weight: 600; color: var(--text-main); margin-bottom: .3rem; }
    </style>
</head>
<body class="pa-bg pa-text font-sans antialiased overflow-hidden">

@php
    // Teks untuk fitur project (ID / EN)
    $isEn = app()->getLocale() === 'en';
    $L = fn ($id, $en) => $isEn ? $en : $id;
    $projectList = collect($projects ?? []);

    // Menu yang sama dipakai di dropdown sidebar dan popup titik tiga
    $menuItems = [
        [__('common.nav_dashboard'),    route('dashboard'),       'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z'],
        [__('common.nav_chat_session'), route('sessions.index'),  'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
        [__('common.nav_projects'),     route('projects.index'),  'M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z'],
        [__('common.nav_user_story'),   route('userstory.index'), 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        [__('common.nav_persona'),      route('personas.index'),  'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        [__('common.nav_guide'),        route('guide.index'),     'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        [__('common.nav_home'),         route('home'),            'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
    ];

    // Session dianggap sudah diakhiri bila ended_at ada dan tidak lebih lama dari pesan terakhir
    $lastMsgAt = $current ? $messages->max('created_at') : null;
    $endedNow  = $current && $current->ended_at && (! $lastMsgAt || $current->ended_at >= $lastMsgAt);

    $init = [
        'currentId' => $current?->getKey(),
        'ended'     => (bool) $endedNow,
        'personaId' => $current?->persona_id ?? optional($personas->first())['id'] ?? null,
        'topology'  => $current?->topology ?? 't1',
        'language'  => $current?->chatLanguage() ?? ($isEn ? 'en' : 'id'),
        'uiLanguage' => $isEn ? 'en' : 'id',
        'personas'  => $personas->values(),
        'projects'  => $projectList->map(fn ($p) => [
            'id'          => data_get($p, 'id'),
            'name'        => data_get($p, 'name'),
            'description' => data_get($p, 'description'),
            'domain'      => data_get($p, 'domain'),
            'ready'       => (int) data_get($p, 'ready_documents', 0),
        ])->values(),
        'domainLabels' => collect(config('domains.list'))->mapWithKeys(fn ($d) => [$d => __('domains.labels.' . $d)])->all(),
        'unspecifiedDomain' => config('domains.unspecified'),
        'preselectProject' => (int) request('project', 0),
        'sessions'  => $sessions->map(fn ($s) => [
            'id'         => $s->getKey(),
            'title'      => $s->title,
            'is_pinned'  => (bool) $s->is_pinned,
            'project_id' => $s->project_id ?? null,
            'language'   => $s->chatLanguage(),
            'ts'         => $s->updated_at->timestamp * 1000,
        ])->values(),
        'ui' => [
            'noProject'       => $L('Tanpa Project', 'No Project'),
            'sessionHistory'  => __('chat.session_history'),
            'emptyProject'    => $L('Belum ada session', 'No sessions yet'),
            'sessionsCount'   => $L(':n session', ':n sessions'),
        ],
        'messages'  => $messages->map(fn ($m) => [
            'role'    => $m->role,
            'content' => $m->message,
        ])->values(),
        'urls' => [
            'index'   => route('sessions.index'),
            'createProject' => route('projects.create', ['from' => 'chat']),
            'store'   => route('sessions.store'),
            'show'    => route('sessions.show', '__ID__'),
            'send'    => route('sessions.messages.store', '__ID__'),
            'pin'     => route('sessions.pin', '__ID__'),
            'rename'  => route('sessions.rename', '__ID__'),
            'destroy' => route('sessions.destroy', '__ID__'),
            'end'     => route('sessions.end', '__ID__'),
            'export'  => route('sessions.export', '__ID__'),
            'personaPreview' => route('personas.preview'),
            'customPersona'        => route('custom-personas.store'),
            'customPersonaOptions' => route('custom-personas.options'),
        ],
        'help' => trans('setup_help'),
        // Persona buatan user: teks form + nilai yang dikirim ke server (selalu Bahasa Indonesia)
        'cp'              => trans('custom_persona'),
        'educationValues' => trans('custom_persona.education_options', [], 'id'),
        'languageValues'  => trans('custom_persona.language_options', [], 'id'),
        'occupationValues' => trans('custom_persona.occupation_options', [], 'id'),
        'householdValues'  => trans('custom_persona.household_options', [], 'id'),
        'ageRanges'       => [[18, 25], [26, 35], [36, 45], [46, 55], [56, 65], [66, 75]],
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

        {{-- 2. New Chat (mode malam: putih) --}}
        <div class="px-3">
            <a href="{{ route('sessions.index') }}" @click="newChat($event)"
               class="flex items-center justify-center gap-2 w-full px-3 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 dark:bg-white dark:hover:bg-gray-200 text-white dark:text-navy-900 text-sm font-semibold transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                New Chat
            </a>
        </div>

        {{-- 3. Riwayat session (scroll) --}}
        <div class="flex-1 min-h-0 overflow-y-auto px-3 mt-5 pb-2" @scroll.passive="rowMenu = null">
            <template x-if="!sessions.length && !projects.length">
                <p class="px-2 text-sm pa-muted">{{ __('chat.no_sessions') }}</p>
            </template>

            {{-- Grup: Project -> Session, lalu session tanpa project --}}
            <div class="space-y-3">
                <template x-for="g in groups" :key="g.key">
                    <div>
                        {{-- Header project (bisa expand/collapse) --}}
                        <template x-if="g.project">
                            <button type="button" class="proj-head" @click="toggleProject(g.project.id)" :aria-expanded="isExpanded(g.project.id)">
                                <svg class="w-4 h-4 shrink-0 pa-muted transition-transform" :class="isExpanded(g.project.id) && 'rotate-90'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                <svg class="w-4 h-4 shrink-0 pa-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg>
                                <span class="truncate" x-text="g.project.name"></span>
                                <span class="proj-count" x-text="g.sessions.length"></span>
                            </button>
                        </template>

                        {{-- Pemisah session tanpa project --}}
                        <template x-if="!g.project">
                            <p class="px-2 mb-2 text-[11px] font-semibold uppercase tracking-wider pa-muted" x-text="g.label"></p>
                        </template>

                        <div x-show="!g.project || isExpanded(g.project.id)" x-cloak
                             class="space-y-0.5" :class="g.project && 'ml-4 pl-2 mt-0.5 border-l pa-border'">
                            <template x-for="s in g.sessions" :key="s.id">
                                <div class="group relative">
                                    <template x-if="renamingId !== s.id">
                                        <a :href="url(urls.show, s.id)" class="side-item" :class="s.id === currentId && 'is-active'">
                                            <svg x-show="s.is_pinned" class="w-3.5 h-3.5 shrink-0 pa-accent" fill="currentColor" viewBox="0 0 24 24"><path d="M16 9V4l1 0c.55 0 1-.45 1-1s-.45-1-1-1H7c-.55 0-1 .45-1 1s.45 1 1 1l1 0v5c0 1.66-1.34 3-3 3v2h5.97v7l1 1 1-1v-7H19v-2c-1.66 0-3-1.34-3-3z"/></svg>
                                            <svg x-show="!s.is_pinned && !g.project" class="w-3.5 h-3.5 shrink-0 pa-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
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
                                            @click.prevent="openRowMenu($event, s)" aria-label="{{ __('chat.aria_session_options') }}">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.7"/><circle cx="12" cy="12" r="1.7"/><circle cx="12" cy="19" r="1.7"/></svg>
                                    </button>
                                </div>
                            </template>

                            <p x-show="g.project && !g.sessions.length" class="px-2 py-1 text-xs pa-muted" x-text="ui.emptyProject"></p>
                        </div>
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
            <span x-text="rowMenu && rowMenu.pinned ? '{{ __('chat.unpin') }}' : '{{ __('chat.pin') }}'"></span>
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
                <button type="button" class="lg:hidden p-2 -ml-1 pa-muted" @click="sidebarOpen = true" aria-label="{{ __('chat.aria_open_sidebar') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-sm sm:text-base font-semibold pa-text truncate" x-text="title"></h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                {{-- Persona & topologi dipilih lewat pop-up; di sini hanya ditampilkan --}}
                <template x-if="currentId && currentProject">
                    <span class="chip hidden sm:inline-block max-w-[10rem] truncate" x-text="'📁 ' + currentProject.name"></span>
                </template>
                <template x-if="currentId">
                    <span class="chip" x-text="personaName + ' · ' + topology.toUpperCase() + ' · ' + language.toUpperCase()"></span>
                </template>

                {{-- Language Switcher (IDN/ENG) --}}
                @include('partials.language-switcher')

                <button type="button" id="theme-toggle" aria-label="{{ __('chat.aria_toggle_theme') }}"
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
                    <h2 class="text-2xl sm:text-3xl font-display font-bold pa-text mb-2">{{ __('chat.empty_title') }}</h2>
                    <p class="pa-muted max-w-md mx-auto">{{ __('chat.empty_desc') }}</p>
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
                        <span class="typing" aria-label="{{ __('chat.aria_persona_typing') }}"><span></span><span></span><span></span></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Input --}}
        <div class="shrink-0 px-3 sm:px-5 pb-4 pt-2">
            <div class="max-w-3xl mx-auto flex items-end gap-2">

                <div class="composer relative flex-1">
                    <textarea x-ref="input" x-model="input" rows="1" placeholder="{{ __('chat.input_placeholder') }}"
                              @input="fitInput()"
                              @keydown.enter="if (!$event.shiftKey && !$event.isComposing) { $event.preventDefault(); send(); }"></textarea>
                    <button type="button" class="send-btn" @click="send()" :disabled="!input.trim() || loading" aria-label="{{ __('chat.aria_send') }}">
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
                                <span class="text-xs font-medium leading-snug">{{ __('chat.export_pdf') }}</span>
                            </a>
                        </div>
                    </div>

                    <button type="button" class="dots-btn" :class="morePopup && 'is-open'" @click="morePopup = !morePopup" aria-label="{{ __('chat.aria_more_menu') }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
                    </button>
                </div>
            </div>
            <p class="text-center text-[11px] pa-muted mt-2">{{ __('chat.disclaimer') }}</p>
        </div>
    </div>

    {{-- ═════════════ POP-UP PENGATURAN SESSION ═════════════
         Muncul saat pesan pertama dikirim. Pesan ditahan sampai form disimpan. --}}
    <div x-show="showSetup" x-cloak x-transition.opacity
         class="fixed inset-0 z-[80] flex items-center justify-center p-4 bg-black/50"
         @click.self="creating || (showSetup = false)">
        <div class="flex items-start justify-center gap-4 w-full">
        <div class="pop w-full max-w-md max-h-[92vh] overflow-y-auto rounded-2xl p-6" @click.stop>
            <h3 class="text-lg font-display font-bold pa-text">{{ __('chat.setup_title') }}</h3>
            <p class="text-sm pa-muted mt-1 mb-5">{{ __('chat.setup_desc') }}</p>

            {{-- ===== PROJECT (OPSIONAL) — di atas ===== --}}
            <div class="sec-title">{{ $L('Project (opsional)', 'Project (optional)') }}</div>

            <div class="space-y-2 mb-6">
                {{-- Tanpa project --}}
                <label class="opt-card" :class="setup.project_mode === 'none' && 'is-on'">
                    <span class="flex items-center gap-2.5 text-sm font-semibold pa-text">
                        <input type="radio" value="none" x-model="setup.project_mode" style="accent-color: var(--accent)">
                        {{ $L('Tanpa Project', 'No Project') }}
                    </span>
                </label>

                {{-- Project yang ada --}}
                <label class="opt-card" :class="[setup.project_mode === 'existing' && 'is-on', !projects.length && 'is-disabled']">
                    <span class="flex items-center gap-2.5 text-sm font-semibold pa-text">
                        <input type="radio" value="existing" x-model="setup.project_mode" @change="ensureProject()" :disabled="!projects.length" style="accent-color: var(--accent)">
                        {{ $L('Gunakan Project yang Ada', 'Use an Existing Project') }}
                    </span>
                    <div x-show="setup.project_mode === 'existing'" x-cloak class="mt-2.5">
                        <select x-model.number="setup.project_id" @change="setup.project_id = Number($event.target.value) || null" class="persona-select w-full">
                            <option value="" disabled :selected="!setup.project_id">{{ $L('Pilih project…', 'Select a project…') }}</option>
                            <template x-for="p in projects" :key="p.id">
                                <option :value="p.id" :selected="p.id === setup.project_id" x-text="p.name"></option>
                            </template>
                        </select>
                    </div>
                    <p x-show="!projects.length" class="mt-1.5 ml-6 text-xs pa-muted">{{ $L('Belum ada project.', 'No projects yet.') }}</p>
                </label>

                {{-- Project baru: diarahkan ke halaman create project yang lengkap (domain, tujuan, knowledge) --}}
                <a :href="urls.createProject" class="opt-card block" style="text-decoration:none">
                    <span class="flex items-center gap-2.5 text-sm font-semibold pa-text">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        {{ $L('Buat Project Baru', 'Create a New Project') }}
                    </span>
                    <span class="block mt-1 ml-6 text-xs pa-muted">{{ $L('Anda akan diarahkan ke halaman pembuatan project (domain, tujuan, knowledge).', 'You will be taken to the project creation page (domain, goal, knowledge).') }}</span>
                </a>
            </div>

            {{-- ===== DETAIL SESSION ===== --}}
            <div class="sec-title">{{ $L('Detail Session', 'Session Details') }}</div>

            <label class="block text-sm font-medium pa-text mb-1.5">{{ __('chat.setup_name_label') }}</label>
            <input type="text" maxlength="80" x-model="setup.title" class="rename-input mb-4"
                   @keydown.enter.prevent="submitSetup()">

            <label class="block text-sm font-medium pa-text mb-1.5">{{ __('chat.setup_persona_label') }}</label>

            {{-- Pilih persona yang ada ATAU buat persona baru dari demografi --}}
            <div class="grid grid-cols-2 gap-2 mb-3">
                <template x-for="m in [{c:'existing', n: cp.mode_existing}, {c:'create', n: cp.mode_create}]" :key="m.c">
                    <button type="button" @click="setPersonaMode(m.c)" :disabled="creating"
                            class="py-2 px-2 rounded-xl text-xs font-semibold border transition-colors disabled:opacity-60"
                            :style="setup.persona_mode === m.c
                                ? 'background: var(--accent); color: var(--page-bg); border-color: var(--accent)'
                                : 'background: var(--surface); color: var(--text-main); border-color: var(--border)'"
                            x-text="m.n"></button>
                </template>
            </div>

            <div x-show="setup.persona_mode === 'existing'">
            {{-- Dropdown kustom: kursor di atas nama persona menampilkan deskripsi & identitasnya --}}
            <div class="relative mb-1" @click.outside="personaOpen = false; hoverPersonaId = null"
                 @keydown.escape.stop="personaOpen = false; hoverPersonaId = null">
                <button type="button" class="dd-btn" :disabled="!availablePersonas.length"
                        @click="togglePersonaList()" aria-haspopup="listbox" :aria-expanded="personaOpen">
                    <span class="truncate" x-text="selectedPersona ? selectedPersona.name : '—'"></span>
                    <svg class="w-4 h-4 shrink-0 pa-muted transition-transform" :class="personaOpen && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="personaOpen" x-cloak class="dd-list pop" role="listbox" @mouseleave="scheduleHidePersona()">
                    <template x-for="p in availablePersonas" :key="p.id">
                        <button type="button" role="option" class="dd-item"
                                :class="[p.id === setup.persona_id && 'is-on', hoverPersonaId === p.id && 'is-hover']"
                                :aria-selected="p.id === setup.persona_id"
                                @mouseenter="showPersonaCard(p, $event)" @focus="showPersonaCard(p, $event)"
                                @click="pickPersona(p)">
                            <span class="truncate" x-text="p.name"></span>
                            <svg x-show="p.id === setup.persona_id" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </button>
                    </template>
                </div>
            </div>
            {{-- Ringkasan persona terpilih (juga untuk layar sentuh yang tidak punya hover) --}}
            <p x-show="selectedPreview && selectedPreview.description" x-cloak
               class="text-xs pa-muted mb-1 line-clamp-2" x-text="selectedPreview ? selectedPreview.description : ''"></p>
            <p x-show="personaFilterActive" x-cloak class="text-xs pa-muted mb-1">
                {{ __('domains.persona_filtered_hint') }} <strong x-text="domainLabels[setupProjectDomain] || setupProjectDomain"></strong>.
            </p>
            <p x-show="!availablePersonas.length" class="text-xs text-red-500 mb-3">{{ __('chat.setup_no_persona') }}</p>
            <div class="mb-4"></div>
            </div>

            {{-- ===== Form persona baru (demografi wajib semua) ===== --}}
            <div x-show="setup.persona_mode === 'create'" x-cloak class="mb-4">
                <p class="text-xs pa-muted mb-3 leading-relaxed" x-text="cp.intro"></p>

                <p x-show="setup.project_mode !== 'existing'" class="text-xs text-red-500 mb-3" x-text="cp.need_project"></p>
                <p x-show="setup.project_mode === 'existing' && setupProject && setupProject.ready < 1" x-cloak
                   class="text-xs text-red-500 mb-3" x-text="cp.need_knowledge"></p>
                <p x-show="setup.project_mode === 'existing' && setupProject && setupProject.ready >= 1" x-cloak
                   class="text-xs pa-muted mb-1" x-text="cp.knowledge_info.replace(':n', setupProject ? setupProject.ready : 0)"></p>
                <p x-show="setup.project_mode === 'existing' && setupProject && setupProject.ready === 1" x-cloak
                   class="text-xs pa-muted mb-3" x-text="cp.knowledge_few"></p>
                <p x-show="!cpOptions && !cpOptionsLoading" x-cloak class="text-xs text-red-500 mb-3" x-text="cp.options_failed"></p>

                <fieldset :disabled="creating" class="space-y-3 border-0 p-0 m-0 min-w-0" :class="creating && 'opacity-60'">
                    <div class="sec-title">{{ __('custom_persona.sec_demo') }}</div>

                    <div>
                        <label class="cp-label" x-text="cp.age_label"></label>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="(r, i) in ageRanges" :key="i">
                                <button type="button" class="cp-chip" :class="newPersona.age_idx === i && 'is-on'"
                                        @click="newPersona.age_idx = i" x-text="r[0] + '–' + r[1]"></button>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="cp-label" x-text="cp.gender"></label>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="g in [{c:'male', n: cp.male}, {c:'female', n: cp.female}]" :key="g.c">
                                <button type="button" class="cp-chip" :class="newPersona.gender === g.c && 'is-on'"
                                        @click="newPersona.gender = g.c" x-text="g.n"></button>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="cp-label" x-text="cp.residence"></label>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="r in [{c:'urban', n: cp.urban}, {c:'rural', n: cp.rural}, {c:'suburban', n: cp.suburban}, {c:'other', n: cp.other}]" :key="r.c">
                                <button type="button" class="cp-chip" :class="newPersona.residence === r.c && 'is-on'"
                                        @click="newPersona.residence = r.c" x-text="r.n"></button>
                            </template>
                        </div>
                        <input x-show="newPersona.residence === 'other'" x-cloak type="text" maxlength="80" x-model="newPersona.residence_other"
                               class="rename-input mt-2" :placeholder="cp.residence_other_ph">
                    </div>

                    <div>
                        <label class="cp-label" x-text="cp.education"></label>
                        <select x-model="newPersona.education" class="persona-select w-full">
                            <option value="" x-text="cp.select_ph"></option>
                            <template x-for="(v, i) in educationValues" :key="v">
                                <option :value="v" x-text="cp.education_options[i]"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="cp-label" x-text="cp.occupation"></label>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="(v, i) in occupationValues" :key="v">
                                <button type="button" class="cp-chip" :class="newPersona.occupation === v && 'is-on'"
                                        @click="newPersona.occupation = v" x-text="cp.occupation_options[i]"></button>
                            </template>
                            <button type="button" class="cp-chip" :class="newPersona.occupation === '__other' && 'is-on'"
                                    @click="newPersona.occupation = '__other'" x-text="cp.other"></button>
                        </div>
                        <input x-show="newPersona.occupation === '__other'" x-cloak type="text" maxlength="100" x-model="newPersona.occupation_other"
                               class="rename-input mt-2" :placeholder="cp.occupation_other_ph">
                    </div>

                    <div>
                        <label class="cp-label" x-text="cp.household"></label>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="(v, i) in householdValues" :key="v">
                                <button type="button" class="cp-chip" :class="newPersona.household === v && 'is-on'"
                                        @click="newPersona.household = v" x-text="cp.household_options[i]"></button>
                            </template>
                            <button type="button" class="cp-chip" :class="newPersona.household === '__other' && 'is-on'"
                                    @click="newPersona.household = '__other'" x-text="cp.other"></button>
                        </div>
                        <input x-show="newPersona.household === '__other'" x-cloak type="text" maxlength="120" x-model="newPersona.household_other"
                               class="rename-input mt-2" :placeholder="cp.household_other_ph">
                    </div>

                    <div>
                        <label class="cp-label" x-text="cp.languages"></label>
                        <div class="flex flex-wrap gap-1.5 mb-2">
                            <template x-for="(v, i) in languageValues" :key="v">
                                <button type="button" class="cp-chip" :class="newPersona.languages.includes(v) && 'is-on'"
                                        @click="toggleLanguage(v)" x-text="cp.language_options[i]"></button>
                            </template>
                        </div>
                        <input type="text" maxlength="120" x-model="newPersona.language_other" class="rename-input" :placeholder="cp.language_other_ph">
                    </div>

                    <div class="sec-title pt-1">{{ __('custom_persona.sec_style') }}</div>

                    <template x-for="g in [{k:'tone', n: cp.tone}, {k:'formality', n: cp.formality}, {k:'verbosity', n: cp.verbosity}]" :key="g.k">
                        <div>
                            <label class="cp-label" x-text="g.n"></label>
                            <select x-model="newPersona[g.k]" class="persona-select w-full">
                                <option value="" x-text="cp.select_ph"></option>
                                <template x-for="o in ((cpOptions && cpOptions[g.k]) || [])" :key="o.code">
                                    <option :value="o.code" x-text="o[uiLanguage] || o.id"></option>
                                </template>
                            </select>
                        </div>
                    </template>

                    <div>
                        <label class="cp-label">
                            <span x-text="cp.personality"></span>
                            <span class="font-normal pa-muted" x-text="' · ' + cp.personality_hint.replace(':max', cpMaxPersonality)"></span>
                        </label>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="o in ((cpOptions && cpOptions.personality) || [])" :key="o.code">
                                <button type="button" class="cp-chip" :class="newPersona.personality.includes(o.code) && 'is-on'"
                                        :disabled="!newPersona.personality.includes(o.code) && newPersona.personality.length >= cpMaxPersonality"
                                        @click="togglePersonality(o.code)" x-text="o[uiLanguage] || o.id"></button>
                            </template>
                        </div>
                    </div>
                </fieldset>

                <div x-show="creating" x-cloak class="mt-3 rounded-xl p-3 border pa-border" style="background: var(--hover)" role="status" aria-live="polite">
                    <div class="flex items-center gap-2.5">
                        <span class="cp-spinner"></span>
                        <p class="text-xs font-semibold pa-text" x-text="cp.steps[creatingStep]"></p>
                    </div>
                    <div class="cp-bar mt-2.5"></div>
                    <p class="text-[11px] pa-muted mt-2" x-text="cp.elapsed.replace(':s', creatingSecs)"></p>
                    <p class="text-[11px] pa-muted mt-1 leading-relaxed" x-text="cp.creating"></p>
                </div>
                <p x-show="createError" x-cloak class="text-xs text-red-500 mt-3 leading-relaxed" x-text="createError"></p>
            </div>

            <label class="block text-sm font-medium pa-text mb-1.5">{{ __('chat.setup_topology_label') }}</label>
            <p class="text-xs pa-muted mb-2 leading-relaxed" x-text="help.topology.intro"></p>
            <div class="relative mb-4">
                {{-- Kartu penjelasan: muncul saat kursor/fokus berada di salah satu pilihan --}}
                <div x-show="topoHover" x-cloak x-transition.opacity.duration.120ms class="help-pop pop" role="tooltip">
                    <template x-if="topoHover">
                        <div>
                            <p class="text-sm font-bold pa-text">
                                <span x-text="topoHover.toUpperCase()"></span> — <span x-text="help.topology.items[topoHover].name"></span>
                            </p>
                            <p class="text-xs pa-muted mt-1 leading-relaxed" x-text="help.topology.items[topoHover].desc"></p>
                            <p class="text-xs pa-text mt-1.5 leading-relaxed">
                                <strong x-text="help.topology.best_label"></strong>
                                <span x-text="help.topology.items[topoHover].best"></span>
                            </p>
                        </div>
                    </template>
                </div>

                {{-- Kartu hanya terkait tombol: keluar dari deretan tombol (atas, bawah, samping) = kartu hilang --}}
                <div class="grid grid-cols-3 gap-2" @mouseleave="topoHover = null">
                    <template x-for="t in ['t1','t2','t3']" :key="t">
                        <button type="button" @click="setup.topology = t"
                                @mouseenter="topoHover = t" @focus="topoHover = t" @blur="topoHover = null"
                                class="py-2 px-1 rounded-xl text-sm font-semibold border transition-colors"
                                :style="setup.topology === t
                                    ? 'background: var(--accent); color: var(--page-bg); border-color: var(--accent)'
                                    : 'background: var(--surface); color: var(--text-main); border-color: var(--border)'">
                            <span class="block" x-text="t.toUpperCase()"></span>
                            <span class="block text-[10px] font-normal leading-tight opacity-80" x-text="help.topology.items[t].name"></span>
                        </button>
                    </template>
                </div>
                <p class="mt-2 text-xs pa-muted leading-relaxed" x-text="help.topology.items[setup.topology].desc"></p>
                <p class="mt-1 text-[11px] pa-muted opacity-70" x-text="help.topology.hint"></p>
            </div>

            <label class="block text-sm font-medium pa-text mb-1.5">{{ $L('Bahasa percakapan', 'Conversation language') }}</label>
            <div class="grid grid-cols-2 gap-2 mb-1">
                <template x-for="l in [{c:'id',n:'Bahasa Indonesia'},{c:'en',n:'English'}]" :key="l.c">
                    <button type="button" @click="setup.language = l.c"
                            class="py-2.5 rounded-xl text-sm font-semibold border transition-colors"
                            :style="setup.language === l.c
                                ? 'background: var(--accent); color: var(--page-bg); border-color: var(--accent)'
                                : 'background: var(--surface); color: var(--text-main); border-color: var(--border)'"
                            x-text="l.n"></button>
                </template>
            </div>
            <p class="text-xs pa-muted mb-6">{{ $L('Persona akan menjawab dalam bahasa ini, apa pun bahasa pertanyaan Anda. Tidak bisa diubah setelah session dibuat.', 'The persona answers in this language whatever language you ask in. It cannot be changed after the session is created.') }}</p>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showSetup = false" :disabled="creating"
                        class="px-4 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)] disabled:opacity-40 disabled:cursor-not-allowed">{{ __('chat.cancel') }}</button>
                <button type="button" @click="submitSetup()"
                        :disabled="!canSubmitSetup"
                        class="px-4 py-2 rounded-xl text-sm font-semibold bg-navy-700 hover:bg-navy-800 text-white disabled:opacity-40 disabled:cursor-not-allowed">
                    <span class="inline-flex items-center gap-2">
                        <span x-show="creating" x-cloak class="cp-spinner on-dark"></span>
                        <span x-text="creating ? cp.creating_short : (setup.persona_mode === 'create' ? cp.start_create : '{{ $L('Mulai Chat', 'Start Chat') }}')"></span>
                    </span>
                </button>
            </div>
        </div>

        {{-- Pratinjau persona: ikut berubah otomatis mengikuti isian demografi (hanya mode "buat", layar lebar) --}}
        <aside :class="setup.persona_mode === 'create' ? 'hidden lg:block' : 'hidden'"
               class="pop w-72 shrink-0 self-start max-h-[92vh] overflow-y-auto rounded-2xl p-5" @click.stop aria-live="polite">
            <p class="sec-title" x-text="cp.pv_title"></p>

            <div class="flex items-center gap-3">
                <div class="w-14 h-14 shrink-0 rounded-full flex items-center justify-center text-3xl font-bold border"
                     :class="creating && 'cp-pulse'"
                     :style="newPersona.gender === 'female' ? 'background:#fce7f3;color:#be185d;border-color:#f9a8d4'
                           : newPersona.gender === 'male' ? 'background:#dbeafe;color:#1d4ed8;border-color:#93c5fd'
                           : 'background:var(--hover);color:var(--text-muted);border-color:var(--border)'"
                     x-text="newPersona.gender === 'female' ? '♀' : (newPersona.gender === 'male' ? '♂' : '?')"></div>
                <div class="min-w-0">
                    <p class="text-sm font-bold pa-text truncate" x-text="cp.pv_name"></p>
                    <p class="text-xs pa-muted" x-text="pvAge ? (pvAge + ' ' + cp.years) : cp.pv_empty"></p>
                </div>
            </div>

            <div class="mt-3">
                <div class="h-1.5 rounded-full overflow-hidden" style="background: var(--hover)">
                    <div class="h-full rounded-full transition-all duration-300" style="background: var(--accent)" :style="'width:' + pvPercent + '%'"></div>
                </div>
                <p class="text-[11px] pa-muted mt-1" x-text="pvDone + ' / ' + pvTotal + ' ' + cp.pv_progress"></p>
            </div>

            <dl class="space-y-1.5 mt-3">
                <template x-for="row in pvRows" :key="row.k">
                    <div class="kv-row">
                        <dt x-text="row.label"></dt>
                        <dd :class="!row.value && 'pa-muted'" x-text="row.value || '—'"></dd>
                    </div>
                </template>
            </dl>

            <p class="sec-title mt-4 mb-2" x-text="cp.pv_style"></p>
            <dl class="space-y-1.5">
                <template x-for="row in pvStyleRows" :key="row.k">
                    <div class="kv-row">
                        <dt x-text="row.label"></dt>
                        <dd :class="!row.value && 'pa-muted'" x-text="row.value || '—'"></dd>
                    </div>
                </template>
            </dl>
            <div class="flex flex-wrap gap-1.5 mt-2" x-show="pvPersonality.length" x-cloak>
                <template x-for="n in pvPersonality" :key="n">
                    <span class="chip" x-text="n"></span>
                </template>
            </div>

            <p class="text-[11px] pa-muted mt-4 leading-relaxed" x-text="cp.pv_note"></p>
        </aside>
        </div>
    </div>

    {{-- Kartu detail persona (muncul di samping daftar saat kursor di atas nama persona) --}}
    <div x-show="personaOpen && hoverPersona" x-cloak x-transition.opacity.duration.100ms
         class="help-card pop" :style="personaCardStyle" role="tooltip"
         @mouseenter="cancelHidePersona()" @mouseleave="scheduleHidePersona()" @click.stop>
        <template x-if="hoverPersona">
            <div>
                <div class="flex items-start justify-between gap-2">
                    <p class="text-sm font-bold pa-text" x-text="hoverPersona.name"></p>
                    <span x-show="hoverPersona.domain && domainLabels[hoverPersona.domain]" x-cloak class="chip shrink-0"
                          x-text="domainLabels[hoverPersona.domain]"></span>
                </div>

                <template x-if="!previewsLoaded && previewsLoading">
                    <p class="text-xs pa-muted mt-2" x-text="help.persona.loading"></p>
                </template>

                <template x-if="previewsLoaded || !previewsLoading">
                    <div>
                        <p class="sec-title mt-3 mb-1.5" x-text="help.persona.description"></p>
                        <p class="text-xs pa-text leading-relaxed whitespace-pre-line"
                           x-text="(hoverPreview && hoverPreview.description) || help.persona.no_description"></p>

                        <p class="sec-title mt-3 mb-1.5" x-text="help.persona.identity"></p>
                        <template x-if="hoverPreview && hoverPreview.identity && hoverPreview.identity.length">
                            <dl class="space-y-1">
                                <template x-for="row in hoverPreview.identity" :key="row.label">
                                    <div class="kv-row"><dt x-text="row.label"></dt><dd x-text="row.value"></dd></div>
                                </template>
                            </dl>
                        </template>
                        <p x-show="!hoverPreview || !hoverPreview.identity || !hoverPreview.identity.length" x-cloak
                           class="text-xs pa-muted" x-text="help.persona.no_identity"></p>

                        <p x-show="previewsPending" x-cloak class="text-[11px] pa-muted mt-2 opacity-80" x-text="help.persona.translating"></p>
                    </div>
                </template>
            </div>
        </template>
    </div>

    {{-- ═════════════ MODAL KONFIRMASI: CHAT TANPA PROJECT ═════════════ --}}
    <div x-show="confirmNoProject" x-cloak x-transition.opacity
         class="fixed inset-0 z-[90] flex items-center justify-center p-4 bg-black/60"
         @click.self="confirmNoProject = false">
        <div class="pop w-full max-w-sm rounded-2xl p-6" @click.stop role="dialog" aria-modal="true">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 shrink-0 rounded-full flex items-center justify-center bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold pa-text">{{ $L('Konfirmasi', 'Confirmation') }}</h3>
                    <p class="mt-1 text-sm pa-muted">{{ $L('Anda akan memulai chat TANPA project. Session ini tidak akan terhubung dengan session lain.', 'You are about to start a chat WITHOUT a project. This session will not be linked to any other session.') }}</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" @click="confirmNoProject = false"
                        class="px-4 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)]">{{ __('chat.cancel') }}</button>
                <button type="button" @click="proceedNoProject()"
                        class="px-4 py-2 rounded-xl text-sm font-semibold bg-navy-700 hover:bg-navy-800 text-white">
                    {{ $L('Ya, Lanjutkan', 'Yes, Continue') }}
                </button>
            </div>
        </div>
    </div>

    {{-- ═════════════ MODAL: MENINGGALKAN SESSION (Akhiri / Pause / Batal) ═════════════ --}}
    <div x-show="leaveDlg" x-cloak x-transition.opacity
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60"
         @click.self="chooseLeave('cancel')">
        <div class="pop w-full max-w-md rounded-2xl p-6" @click.stop role="dialog" aria-modal="true">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 shrink-0 rounded-full flex items-center justify-center bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-base font-bold pa-text">{{ $L('Tinggalkan session ini?', 'Leave this session?') }}</h3>
                    <p class="mt-1 text-sm pa-muted">{{ $L('Pilih apa yang terjadi pada session ini sebelum Anda pergi.', 'Choose what happens to this session before you leave.') }}</p>
                    <ul class="mt-3 space-y-1.5 text-sm pa-muted">
                        <li><strong class="pa-text">{{ $L('Akhiri', 'End') }}</strong> — {{ $L('wawancara sudah selesai. Waktu selesai dicatat sekarang.', 'the interview is finished. The end time is recorded now.') }}</li>
                        <li><strong class="pa-text">Pause</strong> — {{ $L('akan dilanjutkan nanti. Waktu selesai di transkrip memakai waktu pesan terakhir.', 'you will continue later. The transcript uses the time of the last message as the end time.') }}</li>
                    </ul>
                </div>
            </div>
            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <button type="button" @click="chooseLeave('cancel')" :disabled="leaveBusy"
                        class="px-4 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)] disabled:opacity-40 disabled:cursor-not-allowed">{{ __('chat.cancel') }}</button>
                <button type="button" @click="chooseLeave('pause')" :disabled="leaveBusy"
                        class="px-4 py-2 rounded-xl text-sm font-semibold border pa-border pa-text hover:bg-[var(--hover)] disabled:opacity-40 disabled:cursor-not-allowed">Pause</button>
                <button type="button" @click="chooseLeave('end')" :disabled="leaveBusy"
                        class="px-4 py-2 rounded-xl text-sm font-semibold bg-navy-700 hover:bg-navy-800 text-white disabled:opacity-40 disabled:cursor-not-allowed">
                    <span class="inline-flex items-center gap-2">
                        <span x-show="leaveBusy" x-cloak class="cp-spinner on-dark"></span>
                        {{ $L('Akhiri', 'End') }}
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Hardcoded translations (safe, no Blade parsing)
    window.__chatI18n = (document.documentElement.lang === 'en') ? {
        newChatTitle:    'New Chat',
        personaFallback: 'Persona',
        errorReply:      'Sorry, the persona agent could not answer.',
        deleteConfirm:   'Delete this session? This action cannot be undone.',
        deleteFailed:    'Failed to delete session.',
        endFailed:       'Failed to end the session. Try again, or choose Pause.',
    } : {
        newChatTitle:    'Chat Baru',
        personaFallback: 'Persona',
        errorReply:      'Maaf, persona agent belum bisa menjawab.',
        deleteConfirm:   'Hapus session ini? Tindakan ini tidak dapat dibatalkan.',
        deleteFailed:    'Gagal menghapus session.',
        endFailed:       'Gagal mengakhiri session. Coba lagi, atau pilih Pause.',
    };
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

            // Pop-up saat meninggalkan session (Akhiri / Pause / Batal)
            leaveDlg: false, leaveHref: null, leaveForm: null, leaveBusy: false,

            // Pop-up pengaturan session
            showSetup: false, pendingText: '', confirmNoProject: false,
            setup: {
                title: '', persona_id: null, topology: 't1', language: 'id',
                project_mode: 'none', project_id: null,
                new_project_name: '', new_project_description: '',
                persona_mode: 'existing',
            },

            // Persona buatan user (form demografi di pop-up)
            creating: false, createError: '', cpOptions: null, cpOptionsLoading: false,
            creatingSecs: 0, creatingTimer: null,
            newPersona: {
                age_idx: null, gender: '', residence: '', residence_other: '', education: '',
                occupation: '', occupation_other: '', household: '', household_other: '',
                languages: [], language_other: '',
                tone: '', formality: '', verbosity: '', personality: [],
            },

            // Bantuan di pop-up: dropdown persona + kartu detail, penjelasan topologi
            personaOpen: false, hoverPersonaId: null, personaCardStyle: '', personaHideTimer: null,
            previews: {}, previewsLoaded: false, previewsLoading: false, previewsPending: false,
            topoHover: null,

            // Sidebar: project yang sedang terbuka { [id]: true }
            expanded: {},

            boot() {
                this.$watch('setup.project_id', () => this.syncPersona());
                this.$watch('setup.project_mode', () => this.syncPersona());
                try { this.expanded = JSON.parse(localStorage.getItem('pa_proj_open') || '{}') || {}; } catch (_) { this.expanded = {}; }
                const cur = this.sessions.find(s => s.id === this.currentId);
                if (cur && cur.project_id) this.expanded[cur.project_id] = true;
                this.$nextTick(() => { this.scrollDown(false); this.$refs.input?.focus(); });

                // Cegat perpindahan halaman di dalam aplikasi (tahap capture: jalan sebelum handler lain)
                window.addEventListener('click', e => this.interceptLeave(e), true);
                window.addEventListener('submit', e => this.interceptLogout(e), true);
            },

            /* ===== Sidebar: grup Project -> Session ===== */
            sortSessions(list) {
                return [...list].sort((a, b) =>
                    (Number(b.is_pinned) - Number(a.is_pinned)) || (b.ts - a.ts));
            },
            get groups() {
                const out = [];
                const latest = list => list.reduce((m, s) => Math.max(m, s.ts || 0), 0);

                const projectGroups = this.projects.map(p => {
                    const list = this.sortSessions(this.sessions.filter(s => s.project_id === p.id));
                    return { key: 'p' + p.id, project: p, label: p.name, sessions: list, last: latest(list) };
                }).sort((a, b) => (b.last - a.last) || String(a.project.name).localeCompare(String(b.project.name)));
                out.push(...projectGroups);

                const known = new Set(this.projects.map(p => p.id));
                const standalone = this.sortSessions(this.sessions.filter(s => !s.project_id || !known.has(s.project_id)));
                if (standalone.length) {
                    out.push({
                        key: 'standalone', project: null, sessions: standalone,
                        label: this.projects.length ? this.ui.noProject : this.ui.sessionHistory,
                    });
                }
                return out;
            },
            get currentProject() {
                const s = this.sessions.find(s => s.id === this.currentId);
                return s && s.project_id ? (this.projects.find(p => p.id === s.project_id) || null) : null;
            },
            isExpanded(id) { return !!this.expanded[id]; },
            toggleProject(id) {
                this.expanded[id] = !this.expanded[id];
                try { localStorage.setItem('pa_proj_open', JSON.stringify(this.expanded)); } catch (_) {}
            },

            get sortedSessions() {
                return [...this.sessions].sort((a, b) =>
                    (Number(b.is_pinned) - Number(a.is_pinned)) || (b.ts - a.ts));
            },
            get personaName() {
                const p = this.personas.find(p => p.id === this.personaId);
                return p ? p.name : window.__chatI18n.personaFallback;
            },
            get title() {
                const s = this.sessions.find(s => s.id === this.currentId);
                return s ? s.title : window.__chatI18n.newChatTitle;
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
                if (this.creating) return;
                if (this.leaveDlg) { this.chooseLeave('cancel'); return; }
                if (this.confirmNoProject) { this.confirmNoProject = false; return; }
                if (this.personaOpen) { this.personaOpen = false; this.hoverPersonaId = null; return; }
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
                const pre = this.projects.find(p => p.id === this.preselectProject);
                this.setup = {
                    title: text.replace(/\s+/g, ' ').slice(0, 50),
                    persona_id: this.personaId ?? (this.personas[0] ? this.personas[0].id : null),
                    topology: this.topology || 't1',
                    language: this.uiLanguage || 'id',
                    project_mode: pre ? 'existing' : 'none',
                    project_id: pre ? pre.id : null,
                    new_project_name: '', new_project_description: '',
                    persona_mode: 'existing',
                };
                this.createError = '';
                this.syncPersona();
                this.personaOpen = false; this.hoverPersonaId = null; this.topoHover = null;
                this.loadPreviews();
                this.showSetup = true;
            },

            /* Mode "project yang ada": pastikan project_id terisi (select bisa tampak terpilih padahal model masih null) */
            ensureProject() {
                if (this.setup.project_mode === 'existing' && !this.setup.project_id && this.projects.length) {
                    this.setup.project_id = this.projects[0].id;
                }
            },

            /* Domain project yang sedang dipilih di pop-up (null = tanpa project / domain tidak ditentukan) */
            get setupProjectDomain() {
                if (this.setup.project_mode !== 'existing') return null;
                const p = this.projects.find(x => x.id === this.setup.project_id);
                const d = p ? (p.domain || null) : null;
                return d && d !== this.unspecifiedDomain ? d : null;
            },
            get personaFilterActive() { return !!this.setupProjectDomain; },

            /* Persona yang cocok: domain sama, atau persona tanpa domain. Tanpa filter = semua. */
            get availablePersonas() {
                const d = this.setupProjectDomain;
                if (!d) return this.personas;
                return this.personas.filter(p => !p.domain || p.domain === d);
            },

            /* ===== Dropdown persona + kartu detail ===== */
            get selectedPersona() { return this.personas.find(p => p.id === this.setup.persona_id) || null; },
            get hoverPersona() { return this.personas.find(p => p.id === this.hoverPersonaId) || null; },
            previewOf(id) { return this.previews[id] || null; },
            get selectedPreview() { return this.previewOf(this.setup.persona_id); },
            get hoverPreview() { return this.previewOf(this.hoverPersonaId); },

            togglePersonaList() {
                this.personaOpen = !this.personaOpen;
                this.hoverPersonaId = null;
                if (this.personaOpen) this.loadPreviews();
            },
            pickPersona(p) {
                this.setup.persona_id = p.id;
                this.personaOpen = false;
                this.hoverPersonaId = null;
            },

            /* Kartu tetap "solid" selama kursor berada di nama persona ATAU di kartunya; hilang setelah jeda singkat
               bila kursor di luar keduanya (jeda memberi waktu kursor menyeberangi celah antara daftar dan kartu). */
            scheduleHidePersona() {
                clearTimeout(this.personaHideTimer);
                this.personaHideTimer = setTimeout(() => { this.hoverPersonaId = null; }, 200);
            },
            cancelHidePersona() { clearTimeout(this.personaHideTimer); },

            /* Posisi kartu: di kanan daftar bila muat, kalau tidak di kiri, kalau tidak di bawah layar penuh. */
            showPersonaCard(p, e) {
                this.cancelHidePersona();
                this.hoverPersonaId = p.id;
                const item = e.currentTarget.getBoundingClientRect();
                const list = e.currentTarget.parentElement.getBoundingClientRect();
                const W = 320, gap = 8, vw = window.innerWidth, vh = window.innerHeight;

                if (vw - list.right >= W + gap + 8)      this.personaCardStyle = `left:${list.right + gap}px; top:.75rem`;
                else if (list.left >= W + gap + 8)       this.personaCardStyle = `left:${list.left - gap - W}px; top:.75rem`;
                else                                     this.personaCardStyle = 'left:.5rem; right:.5rem; bottom:.5rem; width:auto';
            },

            /* Ambil deskripsi + identitas semua persona sekali (bahasa antarmuka), dari database / cache terjemahan. */
            async loadPreviews() {
                if (this.previewsLoaded || this.previewsLoading) return;
                this.previewsLoading = true;
                try {
                    const res = await fetch(this.urls.personaPreview + '?lang=' + encodeURIComponent(this.uiLanguage), {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (res.ok) {
                        const j = await res.json();
                        this.previews = { ...this.previews, ...(j.personas || {}) };   // gabung: preview persona baru tidak hilang
                        this.previewsPending = !!j.pending;
                        this.previewsLoaded = !j.pending;     // masih diterjemahkan -> coba lagi saat pop-up dibuka berikutnya
                    }
                } catch (_) { /* kartu tetap tampil tanpa detail */ }
                finally { this.previewsLoading = false; }
            },

            /* Jaga persona terpilih tetap valid saat project berganti */
            syncPersona() {
                const list = this.availablePersonas;
                if (!list.some(p => p.id === this.setup.persona_id)) {
                    this.setup.persona_id = list[0] ? list[0].id : null;
                }
            },

            /* ===== Persona buatan user ===== */
            get setupProject() { return this.projects.find(x => x.id === this.setup.project_id) || null; },
            get cpMaxPersonality() { return (this.cpOptions && this.cpOptions.max_personality) || 4; },
            get cpLanguages() {
                const extra = String(this.newPersona.language_other || '').split(/[,;\n]/).map(s => s.trim().slice(0, 60)).filter(Boolean);
                return [...new Set([...this.newPersona.languages, ...extra])];
            },
            /* Cermin aturan server: semua demografi wajib. */
            get cpOccupation() { const n = this.newPersona; return n.occupation === '__other' ? n.occupation_other.trim() : n.occupation; },
            get cpHousehold() { const n = this.newPersona; return n.household === '__other' ? n.household_other.trim() : n.household; },
            get cpResidenceText() {
                const n = this.newPersona;
                if (n.residence === 'other') return n.residence_other.trim();
                return { urban: this.cp.urban, rural: this.cp.rural, suburban: this.cp.suburban }[n.residence] || '';
            },
            get cpAge() { const i = this.newPersona.age_idx; return i === null ? null : this.ageRanges[i]; },

            /* ----- Pratinjau persona (panel kanan) ----- */
            get pvAge() { const a = this.cpAge; return a ? a[0] + '–' + a[1] : ''; },
            optLabel(group, code) {
                const o = ((this.cpOptions && this.cpOptions[group]) || []).find(x => x.code === code);
                return o ? (o[this.uiLanguage] || o.id) : '';
            },
            get pvRows() {
                const n = this.newPersona;
                const idx = (list, v, labels) => { const i = list.indexOf(v); return i >= 0 ? labels[i] : ''; };
                const occ = n.occupation === '__other' ? n.occupation_other.trim() : idx(this.occupationValues, n.occupation, this.cp.occupation_options);
                const hh = n.household === '__other' ? n.household_other.trim() : idx(this.householdValues, n.household, this.cp.household_options);
                const langs = this.cpLanguages.map(v => { const i = this.languageValues.indexOf(v); return i >= 0 ? this.cp.language_options[i] : v; });
                const edu = idx(this.educationValues, n.education, this.cp.education_options);
                return [
                    { k: 'age', label: this.cp.age_label, value: this.pvAge ? this.pvAge + ' ' + this.cp.years : '' },
                    { k: 'gender', label: this.cp.gender, value: n.gender ? this.cp[n.gender] : '' },
                    { k: 'res', label: this.cp.residence, value: this.cpResidenceText },
                    { k: 'edu', label: this.cp.education, value: edu },
                    { k: 'occ', label: this.cp.occupation, value: occ },
                    { k: 'hh', label: this.cp.household, value: hh },
                    { k: 'lang', label: this.cp.languages, value: langs.join(', ') },
                ];
            },
            get pvStyleRows() {
                const n = this.newPersona;
                return [
                    { k: 'tone', label: this.cp.tone, value: this.optLabel('tone', n.tone) },
                    { k: 'form', label: this.cp.formality, value: this.optLabel('formality', n.formality) },
                    { k: 'verb', label: this.cp.verbosity, value: this.optLabel('verbosity', n.verbosity) },
                ];
            },
            get pvPersonality() { return this.newPersona.personality.map(c => this.optLabel('personality', c)).filter(Boolean); },
            get pvTotal() { return 11; },
            get pvDone() {
                const n = this.newPersona;
                return [!!this.cpAge, !!n.gender, !!this.cpResidenceText, !!n.education, !!this.cpOccupation, !!this.cpHousehold,
                        this.cpLanguages.length > 0, !!n.tone, !!n.formality, !!n.verbosity, n.personality.length > 0].filter(Boolean).length;
            },
            get pvPercent() { return Math.round(this.pvDone / this.pvTotal * 100); },

            get cpValid() {
                const n = this.newPersona;
                if (!this.cpOptions) return false;
                if (!this.cpAge) return false;
                if (!n.gender || !this.cpResidenceText || !n.education) return false;
                if (!this.cpOccupation || !this.cpHousehold) return false;
                const langs = this.cpLanguages;
                if (langs.length < 1 || langs.length > 5) return false;
                if (!n.tone || !n.formality || !n.verbosity) return false;
                return n.personality.length >= 1 && n.personality.length <= this.cpMaxPersonality;
            },
            setPersonaMode(mode) {
                if (this.creating) return;
                this.setup.persona_mode = mode;
                this.createError = '';
                this.personaOpen = false; this.hoverPersonaId = null;
                if (mode === 'create') {
                    this.loadCpOptions();
                    // Persona baru dibentuk dari knowledge project: otomatis pakai "project yang ada" bila tersedia
                    if (this.setup.project_mode !== 'existing' && this.projects.length) {
                        this.setup.project_mode = 'existing';
                        this.ensureProject();
                    }
                }
            },
            async loadCpOptions() {
                if (this.cpOptions || this.cpOptionsLoading) return;
                this.cpOptionsLoading = true;
                try {
                    const res = await fetch(this.urls.customPersonaOptions, { headers: { 'Accept': 'application/json' } });
                    if (res.ok) this.cpOptions = await res.json();
                } catch (_) { /* pesan "options_failed" tampil */ }
                finally { this.cpOptionsLoading = false; }
            },
            toggleLanguage(v) {
                const a = this.newPersona.languages;
                const i = a.indexOf(v);
                if (i >= 0) a.splice(i, 1); else a.push(v);
            },
            togglePersonality(code) {
                const a = this.newPersona.personality;
                const i = a.indexOf(code);
                if (i >= 0) a.splice(i, 1);
                else if (a.length < this.cpMaxPersonality) a.push(code);
            },
            /* Tahap yang ditampilkan saat menunggu: perkiraan berdasarkan lama proses, bukan laporan langsung dari server. */
            get creatingStep() {
                const s = this.creatingSecs;
                return s < 12 ? 0 : (s < 40 ? 1 : (s < 75 ? 2 : 3));
            },
            /* Buat persona (server: bukti dari knowledge + 2 panggilan LLM) lalu langsung lanjut memulai chat */
            async createPersonaAndStart() {
                if (!this.canSubmitSetup || this.creating) return;
                this.creating = true; this.createError = '';
                this.creatingSecs = 0;
                clearInterval(this.creatingTimer);
                this.creatingTimer = setInterval(() => { this.creatingSecs++; }, 1000);
                const n = this.newPersona;
                try {
                    const data = await this.api(this.urls.customPersona, 'POST', {
                        project_id: this.setup.project_id,
                        demographics: {
                            age_min: this.cpAge[0], age_max: this.cpAge[1],
                            gender: n.gender, residence: n.residence,
                            residence_other: n.residence === 'other' ? n.residence_other.trim() : null,
                            education: n.education,
                            occupation: this.cpOccupation, household: this.cpHousehold,
                            languages: this.cpLanguages,
                        },
                        style: { tone: n.tone, formality: n.formality, verbosity: n.verbosity, personality: [...n.personality] },
                    });
                    const p = data.persona;
                    this.personas.push({ id: p.id, name: p.name, domain: p.domain || null });
                    this.previews[p.id] = p.preview;
                    this.setup.persona_mode = 'existing';
                    this.setup.persona_id = p.id;
                    clearInterval(this.creatingTimer);
                    this.creating = false;
                    this.confirmSetup();
                } catch (e) {
                    this.createError = e.message;
                    clearInterval(this.creatingTimer);
                    this.creating = false;
                }
            },

            get canSubmitSetup() {
                const s = this.setup;
                if (s.persona_mode === 'create') {
                    if (this.creating || !s.title.trim() || s.project_mode !== 'existing' || !s.project_id) return false;
                    const p = this.setupProject;
                    return !!p && p.ready >= 1 && this.cpValid;
                }
                if (!s.title.trim() || !s.persona_id) return false;
                if (s.project_mode === 'existing') return !!s.project_id;
                if (s.project_mode === 'new') return !!s.new_project_name.trim();
                return true;
            },

            /* Tombol "Mulai Chat": tanpa project -> minta konfirmasi dulu */
            submitSetup() {
                if (!this.canSubmitSetup) return;
                if (this.setup.persona_mode === 'create') { this.createPersonaAndStart(); return; }
                if (this.setup.project_mode === 'none') { this.confirmNoProject = true; return; }
                this.confirmSetup();
            },
            proceedNoProject() {
                this.confirmNoProject = false;
                this.confirmSetup();
            },

            /* Simpan form -> session dibuat -> pesan yang ditahan dikirim ke agent */
            confirmSetup() {
                if (!this.canSubmitSetup) return;
                this.showSetup = false;
                this.personaId = this.setup.persona_id;
                this.topology = this.setup.topology;
                this.language = this.setup.language || 'id';
                this.deliver(this.pendingText);
            },

            async deliver(text) {
                this.ended = false;
                this.input = '';
                this.$nextTick(() => this.fitInput());
                this.messages.push({ role: 'user', content: text });
                this.loading = true;
                this.scrollDown();

                try {
                    let data;
                    if (!this.currentId) {
                        // Pesan pertama -> session baru dibuat dari data form
                        const mode = this.setup.project_mode;
                        data = await this.api(this.urls.store, 'POST', {
                            message: text,
                            title: this.setup.title.trim(),
                            persona_id: this.personaId,
                            topology: this.topology,
                            language: this.language,
                            project_id: mode === 'existing' ? this.setup.project_id : null,
                            new_project_name: mode === 'new' ? this.setup.new_project_name.trim() : null,
                            new_project_description: mode === 'new' ? (this.setup.new_project_description.trim() || null) : null,
                        });

                        // Tentukan project session ini (dari respons server, fallback ke pilihan form)
                        let pid = data.session.project_id ?? (data.project ? data.project.id : null)
                            ?? (mode === 'existing' ? this.setup.project_id : null);
                        if (mode === 'new' && pid && !this.projects.find(p => p.id === pid)) {
                            this.projects.push({
                                id: pid,
                                name: data.project?.name ?? this.setup.new_project_name.trim(),
                                description: data.project?.description ?? this.setup.new_project_description.trim(),
                            });
                        }
                        if (pid) {
                            this.expanded[pid] = true;
                            try { localStorage.setItem('pa_proj_open', JSON.stringify(this.expanded)); } catch (_) {}
                        }

                        this.sessions.push({ ...data.session, project_id: pid });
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
                        content: window.__chatI18n.errorReply + ' ' + e.message,
                    });
                } finally {
                    this.loading = false;
                    this.scrollDown();
                }
            },

            /* ===== Meninggalkan session: pop-up Akhiri / Pause / Batal =====
               Hanya untuk perpindahan di dalam aplikasi (tautan menu, New Chat, session lain, logout).
               Menutup tab / refresh / tombol Back tidak bisa dicegat dengan pop-up sendiri = dianggap Pause. */
            needsLeavePrompt() {
                return !!this.currentId && this.messages.length > 0 && !this.ended;
            },
            interceptLeave(e) {
                if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (!a || a.target === '_blank' || a.hasAttribute('download')) return;
                if (this.leaveDlg || !this.needsLeavePrompt()) return;
                let u;
                try { u = new URL(a.href, window.location.href); } catch (_) { return; }
                if (u.protocol !== 'http:' && u.protocol !== 'https:') return;
                if (u.pathname.includes('/export')) return;                                   // unduh PDF: tetap di halaman
                if (u.pathname === window.location.pathname && u.search === window.location.search) return;
                e.preventDefault(); e.stopPropagation();
                this.askLeave(u.href, null);
            },
            interceptLogout(e) {
                const f = e.target;
                if (!f || f.tagName !== 'FORM' || e.defaultPrevented || this.leaveDlg || !this.needsLeavePrompt()) return;
                let p;
                try { p = new URL(f.action, window.location.href).pathname; } catch (_) { return; }
                if (!/\/logout\/?$/.test(p)) return;
                e.preventDefault();
                this.askLeave(null, f);
            },
            askLeave(href, form) {
                this.menuOpen = false; this.userOpen = false; this.morePopup = false; this.rowMenu = null; this.sidebarOpen = false;
                this.leaveHref = href; this.leaveForm = form; this.leaveDlg = true;
            },
            async chooseLeave(action) {
                if (this.leaveBusy) return;
                if (action === 'cancel') { this.leaveDlg = false; this.leaveHref = null; this.leaveForm = null; return; }
                if (action === 'end') {
                    this.leaveBusy = true;
                    try {
                        await this.api(this.url(this.urls.end, this.currentId), 'POST');
                        this.ended = true;
                    } catch (e) {
                        this.leaveBusy = false;
                        paToast(window.__chatI18n.endFailed, 'error');
                        return;                      // dialog tetap terbuka: pengguna bisa coba lagi atau pilih Pause
                    }
                    this.leaveBusy = false;
                }
                const href = this.leaveHref, form = this.leaveForm;
                this.leaveDlg = false; this.leaveHref = null; this.leaveForm = null;
                if (form) form.submit(); else if (href) window.location.href = href;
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

            /* Hapus session: modal konfirmasi web + toast (menggantikan confirm/alert browser) */
            async removeSession(id) {
                this.rowMenu = null;
                const ok = await paConfirm({ message: window.__chatI18n.deleteConfirm });
                if (!ok) return;

                try { await this.api(this.url(this.urls.destroy, id), 'DELETE'); }
                catch (e) { paToast(window.__chatI18n.deleteFailed, 'error'); return; }

                this.sessions = this.sessions.filter(s => s.id !== id);
                paToast(window.PA_UI ? PA_UI.deleted : 'OK', 'success');
                if (id === this.currentId) setTimeout(() => { window.location.href = this.urls.index; }, 700);
            },
        };
    }
</script>

@include('partials.ui-feedback')
</body>
</html>