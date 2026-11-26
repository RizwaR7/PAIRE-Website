<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PAIRE') }} — @yield('title', 'Login')</title>

    {{-- Init tema SEBELUM render agar tidak berkedip --}}
    <script>
        (function () {
            try {
                const stored = localStorage.getItem('paire-theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ═══════════════════════════════════════════════
           PALET WARNA (ubah di sini saja)
           --page-bg harus SAMA dengan PALETTE.bg di network-bg
           ═══════════════════════════════════════════════ */
        :root {
            color-scheme: light;

            --page-bg:        #f8fafc;
            --card-bg:        rgba(248, 250, 252, 0.88);
            --card-border:    #e2e8f0;
            --card-shadow:    0 25px 50px -12px rgba(30, 58, 95, 0.18);

            --text-main:      #0f1f3d;
            --text-muted:     #64748b;
            --text-label:     #1e293b;

            --field-bg:       #ffffff;
            --field-border:   #d5dce8;
            --field-text:     #0f172a;
            --field-placeholder: #94a3b8;
            --field-focus:    #2f4f8f;
            --field-ring:     rgba(47, 79, 143, 0.20);

            --link:           #2f4f8f;
            --link-hover:     #14284a;
        }

        html.dark {
            color-scheme: dark;

            --page-bg:        #0b1530;
            --card-bg:        rgba(11, 21, 48, 0.88);
            --card-border:    rgba(134, 166, 219, 0.16);
            --card-shadow:    0 25px 50px -12px rgba(0, 0, 0, 0.65);

            --text-main:      #ffffff;
            --text-muted:     #94a3b8;
            --text-label:     #e2e8f0;

            --field-bg:       #111d3f;
            --field-border:   rgba(134, 166, 219, 0.22);
            --field-text:     #f1f5f9;
            --field-placeholder: #6b7a99;
            --field-focus:    #5a82c8;
            --field-ring:     rgba(90, 130, 200, 0.30);

            --link:           #86a6db;
            --link-hover:     #bcd0f0;
        }

        /* ═══════════ Background halaman ═══════════ */
        .page-bg { background-color: var(--page-bg); transition: background-color .3s; }

        /* ═══════════ Card ═══════════ */
        .auth-card {
            background-color: var(--card-bg);
            border: 1px solid var(--card-border);
            box-shadow: var(--card-shadow);
            color: var(--text-main);
            -webkit-backdrop-filter: blur(16px);
            backdrop-filter: blur(16px);
            transition: background-color .3s, border-color .3s, color .3s, box-shadow .3s;
        }

        /* Teks di dalam card */
        .auth-card h1, .auth-card h2, .auth-card h3 { color: var(--text-main); }
        .auth-card p, .auth-card small, .auth-card .text-muted { color: var(--text-muted); }
        .auth-card label, .auth-card .form-label {
            color: var(--text-label);
            font-weight: 500;
        }

        /* Input */
        .auth-card input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="hidden"]),
        .auth-card select,
        .auth-card textarea {
            background-color: var(--field-bg);
            color: var(--field-text);
            border: 1px solid var(--field-border);
            border-radius: 0.75rem;
            transition: background-color .3s, color .3s, border-color .2s, box-shadow .2s;
        }
        .auth-card input::placeholder,
        .auth-card textarea::placeholder { color: var(--field-placeholder); }

        .auth-card input:focus,
        .auth-card select:focus,
        .auth-card textarea:focus {
            outline: none;
            border-color: var(--field-focus);
            box-shadow: 0 0 0 3px var(--field-ring);
        }

        /* Checkbox / radio */
        .auth-card input[type="checkbox"],
        .auth-card input[type="radio"] {
            accent-color: var(--field-focus);
            border-color: var(--field-border);
        }

        /* Link (kecuali yang berbentuk tombol) */
        .auth-card a:not([class*="bg-"]) { color: var(--link); transition: color .2s; }
        .auth-card a:not([class*="bg-"]):hover { color: var(--link-hover); }

        /* Autofill browser: cegah warna kuning/putih yang merusak tema */
        .auth-card input:-webkit-autofill,
        .auth-card input:-webkit-autofill:hover,
        .auth-card input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--field-text);
            -webkit-box-shadow: 0 0 0 1000px var(--field-bg) inset;
            caret-color: var(--field-text);
            transition: background-color 9999s ease-out 0s;
        }

        /* Pesan error validasi tetap terbaca di kedua mode */
        .auth-card .text-red-600, .auth-card .text-red-500 { color: #dc2626; }
        html.dark .auth-card .text-red-600,
        html.dark .auth-card .text-red-500 { color: #f87171; }
    </style>
</head>
<body class="page-bg font-sans antialiased text-gray-900 dark:text-gray-100 transition-colors duration-300 overflow-x-hidden">

    {{-- ═══════════════ BACKGROUND NETWORK ═══════════════ --}}
    <div class="page-bg fixed inset-0 z-0">
        @include('partials.network-bg')
        {{-- Overlay gradient agar teks lebih terbaca --}}
        <div class="absolute inset-0 pointer-events-none
                    bg-gradient-to-br from-white/60 via-white/20 to-transparent
                    dark:from-navy-950/80 dark:via-navy-950/40 dark:to-transparent"></div>
    </div>

    {{-- ═══════════════ KONTEN UTAMA ═══════════════ --}}
    <div class="relative z-10 min-h-screen flex flex-col p-6 lg:p-10">

        {{-- Header --}}
        <header class="flex items-center justify-between w-full mb-auto">
            <a href="/" class="flex items-center gap-2 font-display font-bold text-xl
                               text-navy-900 dark:text-white transition-colors">
                <span class="w-8 h-8 rounded-lg bg-navy-600 flex items-center justify-center text-white text-sm shadow-md">
                    P
                </span>
                PAIRE
            </a>

            <div class="flex items-center gap-4">
                <a href="/" class="text-sm font-semibold flex items-center gap-1 transition-colors
                        text-navy-900 dark:text-gray-300
                        hover:text-navy-600 dark:hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span class="hidden sm:inline">{{ __('auth.back_to_website') }}</span>
                </a>

                {{-- Toggle Theme --}}
                {{-- Language Switcher (IDN/ENG) --}}
                @include('partials.language-switcher')

                <button type="button" id="theme-toggle"
                        class="p-2 rounded-full border border-gray-200 dark:border-navy-800
                               bg-white/80 dark:bg-navy-900/80 backdrop-blur-sm
                               text-gray-500 dark:text-gray-400
                               hover:bg-gray-100 dark:hover:bg-navy-800
                               transition shadow-sm"
                        aria-label="Toggle theme">
                    {{-- Ikon matahari (tampil saat dark) --}}
                    <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    {{-- Ikon bulan (tampil saat light) --}}
                    <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
            </div>
        </header>

        {{-- Body --}}
        <main class="flex-1 flex flex-col lg:flex-row items-center justify-between gap-10 w-full max-w-7xl mx-auto py-12">

            {{-- Kiri: Tagline (desktop) --}}
            <div class="hidden lg:block w-1/2 max-w-lg animate-fade-in-up">
                <h1 class="font-display font-bold text-5xl xl:text-6xl leading-[1.15] mb-6
                           text-navy-900 dark:text-white transition-colors duration-300">
                    {{ __('auth.panel_title_line1') }}<br>
                    {{ __('auth.panel_title_line2') }}<br>
                    {{ __('auth.panel_title_line3') }}
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-300 transition-colors duration-300">
                    {{ __('auth.panel_desc') }}
                </p>
            </div>

            {{-- Kanan: Card Form (warna diatur lewat CSS variable di atas) --}}
            <div class="w-full lg:w-[440px] animate-fade-in">
                <div class="auth-card rounded-3xl p-6 sm:p-8">

                    @yield('content')

                </div>
            </div>
        </main>

        {{-- Footer --}}
        <footer class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mt-auto">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
            {{ __('auth.footer_status') }} · v1.0
        </footer>
    </div>

    {{-- Theme toggle --}}
    <script>
        (function () {
            const html = document.documentElement;

            function setTheme(mode) {
                html.classList.toggle('dark', mode === 'dark');
                try { localStorage.setItem('paire-theme', mode); } catch (e) {}
                window.dispatchEvent(new CustomEvent('paire-theme-change', { detail: { mode } }));
            }

            document.getElementById('theme-toggle')?.addEventListener('click', () => {
                setTheme(html.classList.contains('dark') ? 'light' : 'dark');
            });

            // Ikuti OS hanya jika user belum memilih manual
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                let stored = null;
                try { stored = localStorage.getItem('paire-theme'); } catch (err) {}
                if (!stored) html.classList.toggle('dark', e.matches);
            });
        })();
    </script>
</body>
</html>
