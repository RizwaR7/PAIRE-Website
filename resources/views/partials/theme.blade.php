{{-- Tema bersama: variabel warna, init dark mode, dan toggle. Include di <head> setelah @vite --}}
<script>
    (function () {
        try {
            const stored = localStorage.getItem('paire-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}

        // Toggle lewat event delegation (tombol dengan id="theme-toggle")
        document.addEventListener('click', function (e) {
            if (!e.target.closest('#theme-toggle')) return;
            const html = document.documentElement;
            const next = html.classList.contains('dark') ? 'light' : 'dark';
            html.classList.toggle('dark', next === 'dark');
            try { localStorage.setItem('paire-theme', next); } catch (err) {}
            window.dispatchEvent(new CustomEvent('paire-theme-change', { detail: { mode: next } }));
        });
    })();
</script>

<style>
    :root {
        color-scheme: light;
        --page-bg:     #f8fafc;
        --page-bg-alt: #eef2f7;
        --surface:     #ffffff;
        --nav-bg:      rgba(248, 250, 252, 0.85);
        --border:      #dbe3ee;
        --text-main:   #0f1f3d;
        --text-muted:  #475569;
        --accent:      #2f4f8f;

        /* Dropdown / menu */
        --menu-bg:           #f4f6fa;   /* putih redup */
        --menu-hover:        #e6ebf3;
        --menu-danger-hover: #fbe9e9;
    }
    html.dark {
        color-scheme: dark;
        --page-bg:     #0b1530;
        --page-bg-alt: #0e1936;
        --surface:     #101c3d;
        --nav-bg:      rgba(11, 21, 48, 0.85);
        --border:      rgba(134, 166, 219, 0.16);
        --text-main:   #ffffff;
        --text-muted:  #a3b1cc;
        --accent:      #86a6db;

        --menu-bg:           #101c3d;
        --menu-hover:        #1a2a55;
        --menu-danger-hover: rgba(248, 113, 113, 0.14);
    }

    .pa-bg      { background-color: var(--page-bg); }
    .pa-bg-alt  { background-color: var(--page-bg-alt); }
    .pa-surface { background-color: var(--surface); }
    .pa-nav     { background-color: var(--nav-bg); }
    .pa-border  { border-color: var(--border); }
    .pa-text    { color: var(--text-main); }
    .pa-muted   { color: var(--text-muted); }
    .pa-accent  { color: var(--accent); }
    .pa-bg, .pa-bg-alt, .pa-surface, .pa-nav, .pa-border, .pa-text, .pa-muted, .pa-accent {
        transition: background-color .3s, border-color .3s, color .3s;
    }

    /* ===== Dropdown profile ===== */
    .pa-menu { background-color: var(--menu-bg); }
    .pa-menu-item { transition: background-color .15s; }
    .pa-menu-item:hover { background-color: var(--menu-hover); }
    .pa-menu-item.is-danger:hover { background-color: var(--menu-danger-hover); }

    /* ===== Section yang SELALU putih (mode siang & malam) =====
       .pa-light mengunci variabel ke palet siang, jadi pa-text / pa-muted /
       pa-surface / pa-border di dalamnya tetap gelap & terang walau mode malam. */
    .pa-white { background-color: #ffffff; }
    .pa-light {
        color-scheme: light;
        --surface:    #f8fafc;
        --border:     #dbe3ee;
        --text-main:  #0f1f3d;
        --text-muted: #475569;
        --accent:     #2f4f8f;
    }

    html { scroll-behavior: smooth; scroll-padding-top: 5rem; }
    [x-cloak] { display: none !important; }
    @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
</style>