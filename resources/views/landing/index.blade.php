@extends('layouts.landing')

@section('content')

@php
    $chatUrl = auth()->check() ? route('sessions.index') : route('login');
@endphp

{{-- ═════════ 1. HERO ═════════ --}}
<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden pa-bg">
    @include('partials.network-wave')

    <div class="absolute inset-x-0 bottom-0 h-40 pointer-events-none"
         style="background: linear-gradient(to bottom, transparent, var(--page-bg));"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 text-center pt-28 pb-[24vh]">
        <span class="inline-block py-1.5 px-4 rounded-full text-xs font-bold tracking-widest uppercase mb-8 border pa-border pa-surface pa-accent shadow-sm animate-fade-in-up">
            {{ __('landing.hero_badge') }}
        </span>

        <div class="animate-fade-in-up flex flex-col sm:flex-row items-center justify-center gap-4" style="animation-delay:.2s;">
            <a href="{{ $chatUrl }}"
               class="inline-flex items-center gap-2 px-8 py-4 rounded-xl bg-navy-700 hover:bg-navy-800 text-white dark:bg-white dark:text-navy-900 dark:hover:bg-gray-100 font-bold text-lg shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1">
                {{ __('landing.hero_start_chat') }}
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
               class="inline-flex items-center gap-2 px-6 py-4 rounded-xl border pa-border pa-surface pa-text font-semibold hover:opacity-80 transition-opacity">
                {{ __('landing.hero_learn_more') }}
            </a>
        </div>

        @guest
            <p class="mt-6 text-sm pa-muted animate-fade-in-up" style="animation-delay:.3s;">
                {{ __('landing.hero_guest_info') }}
                <a href="{{ route('login') }}" class="font-semibold pa-accent underline underline-offset-2">{{ __('landing.hero_login') }}</a>
                {{ __('landing.hero_or') }}
                <a href="{{ route('register') }}" class="font-semibold pa-accent underline underline-offset-2">{{ __('landing.hero_register') }}</a>.
            </p>
        @endguest
    </div>
</section>

{{-- ═════════ 2. ABOUT US ═════════ --}}
<section id="about" class="py-20 lg:py-28 pa-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

            <div class="w-full lg:w-[60%] relative">

                <style>
                    /* Tanpa kotak: tepi kanvas memudar halus ke latar halaman */
                    .ab-art{
                        -webkit-mask-image: radial-gradient(ellipse 55% 55% at 50% 50%, #000 70%, transparent 100%);
                                mask-image: radial-gradient(ellipse 55% 55% at 50% 50%, #000 70%, transparent 100%);
                    }
                </style>

                <div class="ab-art relative aspect-[4/3] w-full">
                    <canvas id="about-art" class="block w-full h-full" role="img"
                            aria-label="Ilustrasi 3D dari sudut pandang atas: seorang manusia berdiri di tengah, dikelilingi kartu persona agent yang terhubung oleh jaringan garis di lantai"></canvas>
                </div>

                <script>
                (function () {
                    var cv = document.getElementById('about-art');
                    if (!cv) return;
                    var ctx = cv.getContext('2d');
                    var host = cv.parentElement, root = document.documentElement;
                    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                    /* Palet: ink = garis/teks, dot = titik halftone manusia, acc = oranye (node & denyut data) */
                    var PL = { ink: '15,31,61',    dot: '30,52,98',    acc: '232,118,20', card: '255,255,255' };
                    var PD = { ink: '143,180,242', dot: '176,204,250', acc: '255,184,77', card: '11,22,46' };

                    var TAU = Math.PI * 2;
                    var Y0 = 0.62;          // azimut kamera (rad): kamera di sisi kanan-depan
                    var P0 = 0.80;          // sudut tunduk kamera (~46°): pandangan dari atas bangunan
                    var DIST = 9.2;         // jarak kamera ke titik fokus
                    var TY = 0.95;          // tinggi titik fokus (sekitar dada manusia)
                    var N_AG = 6;           // jumlah persona agent
                    var CW = 1.12, CH = 0.76; // ukuran kartu (satuan dunia)

                    var W = 0, H = 0, F = 1, cx = 0, cy = 0, dpr = 1, ku = 70, sq = 0.7;
                    var cX = 0, cY = 0, cZ = 0, fX = 0, fY = 0, fZ = 0, rX = 0, rZ = 0, uX = 0, uY = 0, uZ = 0;
                    var oX = 0, oY = 0, oZ = 0, oK = 1;
                    var raf = null, inView = true, t0 = performance.now();
                    var tgx = 0, tgy = 0, pox = 0, poy = 0;

                    function rng(seed) {
                        return function () {
                            seed |= 0; seed = seed + 0x6D2B79F5 | 0;
                            var t = Math.imul(seed ^ seed >>> 15, 1 | seed);
                            t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
                            return ((t ^ t >>> 14) >>> 0) / 4294967296;
                        };
                    }
                    function clamp(x, a, b) { return x < a ? a : x > b ? b : x; }

                    /* ===== Kamera perspektif 3D ===== */
                    function setCam(yaw, pit) {
                        var cp = Math.cos(pit), sp = Math.sin(pit);
                        cX = DIST * Math.sin(yaw) * cp;
                        cY = TY + DIST * sp;
                        cZ = DIST * Math.cos(yaw) * cp;
                        var fx = -cX, fy = TY - cY, fz = -cZ, l = Math.sqrt(fx * fx + fy * fy + fz * fz);
                        fX = fx / l; fY = fy / l; fZ = fz / l;
                        var rx = -fZ, rz = fX, rl = Math.sqrt(rx * rx + rz * rz);
                        rX = rx / rl; rZ = rz / rl;
                        uX = -rZ * fY; uY = rZ * fX - rX * fZ; uZ = rX * fY;
                    }
                    /* Proyeksi titik dunia → layar (hasil di oX, oY, oZ=kedalaman, oK=skala px/unit) */
                    function pr(x, y, z) {
                        var dx = x - cX, dy = y - cY, dz = z - cZ;
                        var zc = dx * fX + dy * fY + dz * fZ;
                        var k = F / zc;
                        oX = cx + (dx * rX + dz * rZ) * k;
                        oY = cy - (dx * uX + dy * uY + dz * uZ) * k;
                        oZ = zc; oK = k;
                    }

                    /* ===== Dunia: manusia (awan titik), kartu persona, jaringan lantai ===== */
                    var HX, HY, HZ, HNX, HNY, HNZ, BK = [];
                    var nodes = [], edgesBy = { minor: [], ring: [], main: [] }, cards = [], rpulses = [];

                    function buildWorld() {
                        var rand = rng(23);

                        /* --- Manusia: titik-titik di permukaan bentuk dasar, menghadap kamera --- */
                        var pts = [];
                        var cs = Math.cos(Y0), sn = Math.sin(Y0);
                        function add(x, y, z, nx, ny, nz) {
                            pts.push(x * cs + z * sn, y, -x * sn + z * cs, nx * cs + nz * sn, ny, -nx * sn + nz * cs);
                        }
                        function unit() {
                            var z = rand() * 2 - 1, a = rand() * TAU, r = Math.sqrt(1 - z * z);
                            return [r * Math.cos(a), z, r * Math.sin(a)];
                        }
                        function sphere(c, r, n, sy) {
                            for (var i = 0; i < n; i++) {
                                var u = unit();
                                add(c[0] + u[0] * r, c[1] + u[1] * r * (sy || 1), c[2] + u[2] * r, u[0], u[1], u[2]);
                            }
                        }
                        function cap(A, B, r0, r1, n) {
                            var dx = B[0] - A[0], dy = B[1] - A[1], dz = B[2] - A[2];
                            var L = Math.sqrt(dx * dx + dy * dy + dz * dz);
                            var ax = dx / L, ay = dy / L, az = dz / L;
                            var tx = 0, ty = 1, tz = 0;
                            if (Math.abs(ay) > 0.9) { tx = 1; ty = 0; }
                            var e1x = ay * tz - az * ty, e1y = az * tx - ax * tz, e1z = ax * ty - ay * tx;
                            var e1l = Math.sqrt(e1x * e1x + e1y * e1y + e1z * e1z);
                            e1x /= e1l; e1y /= e1l; e1z /= e1l;
                            var e2x = ay * e1z - az * e1y, e2y = az * e1x - ax * e1z, e2z = ax * e1y - ay * e1x;
                            for (var i = 0; i < n; i++) {
                                var m = rand();
                                if (m < 0.8) {
                                    var t = rand(), r = r0 + (r1 - r0) * t, th = rand() * TAU, c = Math.cos(th), s = Math.sin(th);
                                    var ux = e1x * c + e2x * s, uy = e1y * c + e2y * s, uz = e1z * c + e2z * s;
                                    add(A[0] + dx * t + ux * r, A[1] + dy * t + uy * r, A[2] + dz * t + uz * r, ux, uy, uz);
                                } else {
                                    var end = m < 0.9 ? 0 : 1, C = end ? B : A, rr = end ? r1 : r0, u = unit();
                                    var d = u[0] * ax + u[1] * ay + u[2] * az;
                                    if ((end === 0 && d > 0) || (end === 1 && d < 0)) { u[0] = -u[0]; u[1] = -u[1]; u[2] = -u[2]; }
                                    add(C[0] + u[0] * rr, C[1] + u[1] * rr, C[2] + u[2] * rr, u[0], u[1], u[2]);
                                }
                            }
                        }
                        function torso(y0, y1, r0, r1, sx0, sx1, sz, n) {
                            for (var i = 0; i < n; i++) {
                                var t = rand(), y = y0 + (y1 - y0) * t, r = r0 + (r1 - r0) * t, sx = sx0 + (sx1 - sx0) * t;
                                var th = rand() * TAU, c = Math.cos(th), s = Math.sin(th);
                                var nx = c / sx, nz = s / sz, nl = Math.sqrt(nx * nx + nz * nz + 0.01);
                                add(c * r * sx, y, s * r * sz, nx / nl, 0.1 / nl, nz / nl);
                            }
                        }

                        sphere([0, 1.80, 0.01], 0.15, 650, 1.1);                          // kepala
                        cap([0, 1.69, 0], [0, 1.58, 0], 0.056, 0.058, 150);               // leher
                        torso(1.58, 1.02, 0.17, 0.15, 1.45, 1.2, 0.76, 1500);             // badan
                        for (var sd = -1; sd <= 1; sd += 2) {
                            sphere([sd * 0.245, 1.52, 0], 0.075, 120);                    // bahu
                            cap([sd * 0.25, 1.52, 0], [sd * 0.29, 1.22, 0.02], 0.052, 0.045, 300);   // lengan atas
                            cap([sd * 0.29, 1.22, 0.02], [sd * 0.31, 0.96, 0.07], 0.045, 0.035, 300); // lengan bawah
                            sphere([sd * 0.31, 0.92, 0.08], 0.042, 80);                   // tangan
                            cap([sd * 0.085, 1.02, 0], [sd * 0.095, 0.55, 0.01], 0.085, 0.066, 480);  // paha
                            cap([sd * 0.095, 0.55, 0.01], [sd * 0.10, 0.09, 0], 0.062, 0.045, 420);   // betis
                            cap([sd * 0.10, 0.04, -0.02], [sd * 0.10, 0.04, 0.17], 0.04, 0.04, 80);   // kaki
                        }

                        var n = pts.length / 6;
                        HX = new Float32Array(n); HY = new Float32Array(n); HZ = new Float32Array(n);
                        HNX = new Float32Array(n); HNY = new Float32Array(n); HNZ = new Float32Array(n);
                        var lists = [[], [], [], [], [], []];
                        var Lx = -0.19, Ly = 1.1, Lz = 0.68, ll = Math.sqrt(Lx * Lx + Ly * Ly + Lz * Lz);
                        Lx /= ll; Ly /= ll; Lz /= ll;                                     // cahaya dari kiri-atas depan
                        for (var i = 0; i < n; i++) {
                            HX[i] = pts[i * 6]; HY[i] = pts[i * 6 + 1]; HZ[i] = pts[i * 6 + 2];
                            HNX[i] = pts[i * 6 + 3]; HNY[i] = pts[i * 6 + 4]; HNZ[i] = pts[i * 6 + 5];
                            var d = HNX[i] * Lx + HNY[i] * Ly + HNZ[i] * Lz;
                            var b = clamp(0.14 + 0.86 * Math.max(0, d), 0, 0.999);
                            lists[(b * 6) | 0].push(i);
                        }
                        BK = lists.map(function (a) { return Int32Array.from(a); });

                        /* --- Node lantai: 0 = manusia, 1..N = dasar tiap persona, sisanya node pendukung --- */
                        nodes = [{ x: 0, z: 0, k: 0 }];
                        var aCam = Math.PI / 2 - Y0;
                        for (var i = 0; i < N_AG; i++) {
                            var a = aCam + 0.5236 + i * TAU / N_AG, R = 2.7 + (i % 2) * 0.28;
                            nodes.push({ x: R * Math.cos(a), z: R * Math.sin(a), k: 1, a: a });
                        }
                        var tries = 0;
                        while (nodes.length < N_AG + 1 + 46 && tries++ < 3000) {
                            var r = 0.9 + 5.3 * Math.sqrt(rand()), aa = rand() * TAU;
                            var x = r * Math.cos(aa), z = r * Math.sin(aa), ok = true;
                            for (var q = 0; q < nodes.length; q++) {
                                var ddx = nodes[q].x - x, ddz = nodes[q].z - z;
                                if (ddx * ddx + ddz * ddz < 0.56) { ok = false; break; }
                            }
                            if (ok) nodes.push({ x: x, z: z, k: 2, hot: rand() < 0.22 });
                        }

                        /* --- Garis jaringan di lantai --- */
                        var seen = {};
                        function addEdge(a, b, kind) {
                            var key = a < b ? a + '_' + b : b + '_' + a;
                            if (seen[key]) return;
                            seen[key] = 1;
                            edgesBy[kind].push({ a: a, b: b });
                        }
                        for (var i = 1; i <= N_AG; i++) {
                            addEdge(0, i, 'main');                                       // manusia ↔ persona
                            addEdge(i, i % N_AG + 1, 'ring');                            // persona ↔ persona
                        }
                        for (var j = N_AG + 1; j < nodes.length; j++) {
                            var ds = [];
                            for (var i2 = 0; i2 < j; i2++) {
                                ds.push([Math.hypot(nodes[i2].x - nodes[j].x, nodes[i2].z - nodes[j].z), i2]);
                            }
                            ds.sort(function (p, q) { return p[0] - q[0]; });
                            var cnt = 2 + (rand() < 0.35 ? 1 : 0);
                            for (var m = 0; m < cnt && m < ds.length; m++) {
                                if (m === 0 || ds[m][0] < 3.4) addEdge(j, ds[m][1], 'minor');
                            }
                        }
                        var pool = edgesBy.minor.concat(edgesBy.ring);
                        rpulses = [];
                        for (var p = 0; p < 16; p++) {
                            rpulses.push({ e: pool[(rand() * pool.length) | 0], sp: 0.12 + rand() * 0.2, ph: rand() });
                        }

                        /* --- Kartu persona agent yang mengelilingi manusia --- */
                        cards = [];
                        var tcx = Math.sin(Y0), tcz = Math.cos(Y0);
                        for (var i = 0; i < N_AG; i++) {
                            var nd = nodes[i + 1];
                            var fx = 0.65 * tcx + 0.35 * (-Math.cos(nd.a)), fz = 0.65 * tcz + 0.35 * (-Math.sin(nd.a));
                            var fl = Math.sqrt(fx * fx + fz * fz); fx /= fl; fz /= fl;
                            cards.push({
                                i: i, x: nd.x, z: nd.z, y0: 1.15 + (i % 3) * 0.12,
                                rx: fz, rz: -fx,                                         // sumbu kanan kartu (terbaca tidak terbalik)
                                n1: 0.30 + rand() * 0.18, n2: 0.20 + rand() * 0.16,
                                rows: [0.35 + rand() * 0.45, 0.35 + rand() * 0.45, 0.30 + rand() * 0.40],
                                L1: 0, Lt: 0, d: 0, zc: 0
                            });
                        }
                    }

                    /* ===== Pengukuran kanvas ===== */
                    function build() {
                        var r = host.getBoundingClientRect();
                        W = Math.max(1, r.width); H = Math.max(1, r.height);
                        dpr = Math.min(window.devicePixelRatio || 1, 2);
                        cv.width = Math.round(W * dpr); cv.height = Math.round(H * dpr);
                        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                        cx = W / 2; cy = H * 0.49;
                        F = Math.min(H * 1.4, W * 1.02);
                    }

                    /* ===== Helper gambar ===== */
                    function glow(x, y, r, a, P, flat) {
                        var ry = flat ? sq : 1;
                        ctx.fillStyle = 'rgba(' + P.acc + ',' + (a * 0.14).toFixed(3) + ')';
                        ctx.beginPath(); ctx.ellipse(x, y, r * 3.2, r * 3.2 * ry, 0, 0, TAU); ctx.fill();
                        ctx.fillStyle = 'rgba(' + P.acc + ',' + (a * 0.30).toFixed(3) + ')';
                        ctx.beginPath(); ctx.ellipse(x, y, r * 1.8, r * 1.8 * ry, 0, 0, TAU); ctx.fill();
                        ctx.fillStyle = 'rgba(' + P.acc + ',' + (a * 0.95).toFixed(3) + ')';
                        ctx.beginPath(); ctx.ellipse(x, y, r, r * ry, 0, 0, TAU); ctx.fill();
                    }
                    function floorCircle(x, z, r, n) {
                        ctx.beginPath();
                        for (var i = 0; i <= n; i++) {
                            var a = i / n * TAU;
                            pr(x + r * Math.cos(a), 0, z + r * Math.sin(a));
                            if (i) ctx.lineTo(oX, oY); else ctx.moveTo(oX, oY);
                        }
                    }
                    function cpt(c, yc, a, b) { pr(c.x + c.rx * a, yc + b, c.z + c.rz * a); }
                    function seg(c, yc, a1, b1, a2, b2) {
                        cpt(c, yc, a1, b1); var x = oX, y = oY;
                        cpt(c, yc, a2, b2);
                        ctx.beginPath(); ctx.moveTo(x, y); ctx.lineTo(oX, oY); ctx.stroke();
                    }

                    /* ===== Lantai: grid, cincin, riak, garis jaringan, denyut, node ===== */
                    function floorPass(t, P, dark) {
                        var ink = P.ink, i, j, c;

                        // grid halus (memberi kesan bidang lantai / jalan)
                        ctx.lineWidth = 1;
                        ctx.strokeStyle = 'rgba(' + ink + ',0.05)';
                        ctx.beginPath();
                        for (i = -6; i <= 6; i++) {
                            var g = i * 0.9;
                            pr(g, 0, -5.4); ctx.moveTo(oX, oY); pr(g, 0, 5.4); ctx.lineTo(oX, oY);
                            pr(-5.4, 0, g); ctx.moveTo(oX, oY); pr(5.4, 0, g); ctx.lineTo(oX, oY);
                        }
                        ctx.stroke();

                        // cincin putus-putus
                        ctx.setLineDash([4, 7]);
                        ctx.strokeStyle = 'rgba(' + ink + ',0.14)';
                        var rr = [1.35, 2.85, 4.4];
                        for (i = 0; i < rr.length; i++) { floorCircle(0, 0, rr[i], 72); ctx.stroke(); }
                        ctx.setLineDash([]);

                        // riak yang memancar dari manusia
                        ctx.lineWidth = 1.4;
                        for (i = 0; i < 2; i++) {
                            var p = (t * 0.18 + i * 0.5) % 1;
                            ctx.strokeStyle = 'rgba(' + P.acc + ',' + ((1 - p) * (1 - p) * 0.4).toFixed(3) + ')';
                            floorCircle(0, 0, 0.4 + p * 5.0, 72); ctx.stroke();
                        }

                        // bayangan kartu & cahaya di bawah manusia
                        ctx.fillStyle = dark ? 'rgba(0,0,0,0.22)' : 'rgba(' + ink + ',0.07)';
                        for (i = 0; i < cards.length; i++) { floorCircle(cards[i].x, cards[i].z, 0.5, 28); ctx.fill(); }
                        ctx.fillStyle = 'rgba(' + P.acc + ',0.06)';
                        for (i = 0; i < 5; i++) { floorCircle(0, 0, 0.25 + i * 0.22, 36); ctx.fill(); }

                        // garis jaringan
                        var kinds = ['minor', 'ring', 'main'];
                        for (var ki = 0; ki < 3; ki++) {
                            var kind = kinds[ki], list = edgesBy[kind];
                            for (j = 0; j < list.length; j++) {
                                var A = nodes[list[j].a], B = nodes[list[j].b];
                                pr(A.x, 0, A.z); var ax = oX, ay = oY;
                                pr(B.x, 0, B.z);
                                var rm = (Math.hypot(A.x, A.z) + Math.hypot(B.x, B.z)) / 2;
                                var fade = clamp(1.2 - 0.17 * rm, 0.1, 1);
                                if (kind === 'main') {
                                    ctx.strokeStyle = 'rgba(' + P.acc + ',0.10)';
                                    ctx.lineWidth = ku * 0.05;
                                    ctx.beginPath(); ctx.moveTo(ax, ay); ctx.lineTo(oX, oY); ctx.stroke();
                                    ctx.strokeStyle = 'rgba(' + ink + ',0.62)';
                                    ctx.lineWidth = Math.max(1, ku * 0.016);
                                } else if (kind === 'ring') {
                                    ctx.strokeStyle = 'rgba(' + ink + ',' + (0.32 * fade).toFixed(3) + ')';
                                    ctx.lineWidth = Math.max(0.8, ku * 0.012);
                                } else {
                                    ctx.strokeStyle = 'rgba(' + ink + ',' + (0.2 * fade).toFixed(3) + ')';
                                    ctx.lineWidth = Math.max(0.6, ku * 0.009);
                                }
                                ctx.beginPath(); ctx.moveTo(ax, ay); ctx.lineTo(oX, oY); ctx.stroke();
                            }
                        }

                        // denyut data kecil di garis pendukung
                        for (i = 0; i < rpulses.length; i++) {
                            var rp = rpulses[i], pp = (t * rp.sp + rp.ph) % 1;
                            var PA = nodes[rp.e.a], PB = nodes[rp.e.b];
                            pr(PA.x + (PB.x - PA.x) * pp, 0, PA.z + (PB.z - PA.z) * pp);
                            glow(oX, oY, ku * 0.028, Math.sin(pp * Math.PI), P, true);
                        }

                        // denyut data manusia → persona (bagian di lantai)
                        for (i = 0; i < cards.length; i++) {
                            c = cards[i];
                            for (j = 0; j < 5; j++) {
                                var dd = c.d - j * 0.14;
                                if (dd >= 0 && dd < c.L1) {
                                    var f = dd / c.L1;
                                    pr(c.x * f, 0, c.z * f);
                                    glow(oX, oY, ku * 0.036 * (1 - j * 0.13), 1 - j * 0.2, P, true);
                                }
                            }
                        }

                        // node
                        for (i = 0; i < nodes.length; i++) {
                            var nd = nodes[i];
                            pr(nd.x, 0, nd.z);
                            var s = 1 + 0.2 * Math.sin(t * 2.2 + i * 1.7);
                            if (nd.k === 0) glow(oX, oY, ku * 0.11 * s, 1, P, true);
                            else if (nd.k === 1) glow(oX, oY, ku * 0.08 * s, 1, P, true);
                            else if (nd.hot) glow(oX, oY, ku * 0.034 * s, 0.9, P, true);
                            else {
                                ctx.fillStyle = 'rgba(' + ink + ',0.55)';
                                ctx.beginPath(); ctx.ellipse(oX, oY, ku * 0.028, ku * 0.028 * sq, 0, 0, TAU); ctx.fill();
                            }
                        }
                    }

                    /* ===== Manusia (awan titik halftone 3D) ===== */
                    function drawHuman(P, dark) {
                        ctx.fillStyle = 'rgba(' + P.dot + ',0.92)';
                        for (var b = 0; b < 6; b++) {
                            var lv = (b + 0.5) / 6, f = (dark ? lv : 1 - lv) * 0.8 + 0.2;
                            var idx = BK[b], rw = 0.017 * (0.5 + f * 0.75);
                            ctx.beginPath();
                            for (var j = 0; j < idx.length; j++) {
                                var i = idx[j], x = HX[i], y = HY[i], z = HZ[i];
                                if (HNX[i] * (cX - x) + HNY[i] * (cY - y) + HNZ[i] * (cZ - z) < -0.12) continue; // sisi belakang
                                pr(x, y, z);
                                var r = Math.max(0.45, oK * rw);
                                ctx.moveTo(oX + r, oY);
                                ctx.arc(oX, oY, r, 0, TAU);
                            }
                            ctx.fill();
                        }
                    }

                    /* Cincin pindai yang naik-turun & penanda oranye di atas kepala */
                    function humanFx(t, P) {
                        var sy = 1.0 + Math.sin(t * 0.6) * 0.85;
                        ctx.strokeStyle = 'rgba(' + P.acc + ',' + (0.65 - 0.3 * Math.abs(Math.sin(t * 0.6))).toFixed(3) + ')';
                        ctx.lineWidth = Math.max(1, ku * 0.014);
                        ctx.beginPath();
                        for (var i = 0; i <= 48; i++) {
                            var a = i / 48 * TAU;
                            pr(0.5 * Math.cos(a), sy, 0.5 * Math.sin(a));
                            if (i) ctx.lineTo(oX, oY); else ctx.moveTo(oX, oY);
                        }
                        ctx.stroke();

                        var my = 2.38 + Math.sin(t * 1.5) * 0.04;
                        pr(0, 2.03, 0); var hx = oX, hy = oY;
                        pr(0, my, 0);
                        ctx.strokeStyle = 'rgba(' + P.acc + ',0.45)';
                        ctx.lineWidth = Math.max(0.8, ku * 0.01);
                        ctx.beginPath(); ctx.moveTo(hx, hy); ctx.lineTo(oX, oY); ctx.stroke();
                        glow(oX, oY, ku * 0.05, 1, P, false);
                    }

                    /* ===== Kartu persona agent ===== */
                    function drawCard(c, t, P, dark) {
                        var yc = c.y0 + Math.sin(t * 0.8 + c.i * 1.3) * 0.05, yb = yc - CH / 2, i, th;
                        pr(c.x, yc, c.z); var kc = oK;

                        // tiang penghubung lantai → kartu
                        pr(c.x, 0, c.z); var sx = oX, sy = oY;
                        pr(c.x, yb, c.z);
                        ctx.strokeStyle = 'rgba(' + P.ink + ',0.5)';
                        ctx.lineWidth = Math.max(0.8, kc * 0.012);
                        ctx.beginPath(); ctx.moveTo(sx, sy); ctx.lineTo(oX, oY); ctx.stroke();
                        for (i = 0; i < 5; i++) {                                         // denyut naik ke kartu
                            var dd = c.d - i * 0.14;
                            if (dd >= c.L1 && dd <= c.Lt) {
                                pr(c.x, yb * (dd - c.L1) / (c.Lt - c.L1), c.z);
                                glow(oX, oY, kc * 0.034 * (1 - i * 0.13), 1 - i * 0.2, P, false);
                            }
                        }

                        // badan kartu
                        ctx.beginPath();
                        cpt(c, yc, -CW / 2, CH / 2); ctx.moveTo(oX, oY);
                        cpt(c, yc,  CW / 2, CH / 2); ctx.lineTo(oX, oY);
                        cpt(c, yc,  CW / 2, -CH / 2); ctx.lineTo(oX, oY);
                        cpt(c, yc, -CW / 2, -CH / 2); ctx.lineTo(oX, oY);
                        ctx.closePath();
                        ctx.fillStyle = 'rgba(' + P.card + ',' + (dark ? 0.9 : 0.93) + ')';
                        ctx.fill();
                        ctx.strokeStyle = 'rgba(' + P.ink + ',0.55)';
                        ctx.lineWidth = Math.max(1, kc * 0.012);
                        ctx.lineJoin = 'round';
                        ctx.stroke();

                        ctx.lineCap = 'round';

                        // tab aksen di sudut kiri atas
                        ctx.strokeStyle = 'rgba(' + P.acc + ',0.95)';
                        ctx.lineWidth = Math.max(1.4, kc * 0.026);
                        seg(c, yc, -CW / 2 + 0.06, CH / 2 - 0.045, -CW / 2 + 0.3, CH / 2 - 0.045);

                        // ikon wajah
                        var fcx = -0.33, fcy = 0.10, fr = 0.17;
                        ctx.beginPath();
                        for (i = 0; i <= 22; i++) {
                            th = i / 22 * TAU;
                            cpt(c, yc, fcx + fr * Math.cos(th), fcy + fr * Math.sin(th));
                            if (i) ctx.lineTo(oX, oY); else ctx.moveTo(oX, oY);
                        }
                        ctx.fillStyle = 'rgba(' + P.ink + ',0.08)'; ctx.fill();
                        ctx.strokeStyle = 'rgba(' + P.ink + ',0.75)';
                        ctx.lineWidth = Math.max(1, kc * 0.013);
                        ctx.stroke();
                        ctx.fillStyle = 'rgba(' + P.ink + ',0.85)';
                        for (var e = -1; e <= 1; e += 2) {                                // mata
                            cpt(c, yc, fcx + e * 0.06, fcy + 0.04);
                            ctx.beginPath(); ctx.arc(oX, oY, Math.max(0.8, kc * 0.017), 0, TAU); ctx.fill();
                        }
                        ctx.beginPath();                                                  // senyum
                        for (i = 0; i <= 10; i++) {
                            th = (0.2 + 0.6 * i / 10) * Math.PI;
                            cpt(c, yc, fcx + 0.09 * Math.cos(th), fcy + 0.04 - 0.08 * Math.sin(th));
                            if (i) ctx.lineTo(oX, oY); else ctx.moveTo(oX, oY);
                        }
                        ctx.stroke();
                        cpt(c, yc, fcx + 0.135, fcy + 0.135);                             // titik "AI" oranye
                        glow(oX, oY, Math.max(1.2, kc * 0.02), 1, P, false);

                        // keterangan: nama & peran (garis)
                        ctx.strokeStyle = 'rgba(' + P.ink + ',0.85)';
                        ctx.lineWidth = Math.max(1.4, kc * 0.03);
                        seg(c, yc, -0.10, 0.17, -0.10 + c.n1, 0.17);
                        ctx.strokeStyle = 'rgba(' + P.ink + ',0.42)';
                        ctx.lineWidth = Math.max(1, kc * 0.018);
                        seg(c, yc, -0.10, 0.06, -0.10 + c.n2, 0.06);

                        // pemisah + baris detail
                        ctx.strokeStyle = 'rgba(' + P.ink + ',0.18)';
                        ctx.lineWidth = Math.max(0.7, kc * 0.008);
                        seg(c, yc, -0.50, -0.12, 0.50, -0.12);
                        for (i = 0; i < 3; i++) {
                            var by = -0.19 - i * 0.075;
                            ctx.strokeStyle = 'rgba(' + P.ink + ',0.5)';
                            ctx.lineWidth = Math.max(0.9, kc * 0.014);
                            seg(c, yc, -0.37, by, -0.37 + c.rows[i], by);
                            cpt(c, yc, -0.44, by);
                            ctx.fillStyle = 'rgba(' + P.acc + ',0.95)';
                            ctx.beginPath(); ctx.arc(oX, oY, Math.max(0.9, kc * 0.014), 0, TAU); ctx.fill();
                        }
                        ctx.lineCap = 'butt';
                    }

                    /* ===== Satu frame ===== */
                    function draw(t) {
                        var dark = root.classList.contains('dark');
                        var P = dark ? PD : PL, i;

                        setCam(Y0 + Math.sin(t * 0.15) * 0.08 + pox, P0 + Math.sin(t * 0.11) * 0.018 + poy);
                        ku = F / DIST; sq = Math.max(0.2, -fY);
                        ctx.clearRect(0, 0, W, H);

                        for (i = 0; i < cards.length; i++) {                              // jalur denyut tiap kartu
                            var c = cards[i];
                            c.L1 = Math.sqrt(c.x * c.x + c.z * c.z);
                            c.Lt = c.L1 + c.y0 - CH / 2;
                            c.d = ((t * 0.2 + i * 0.17) % 1.25) * c.Lt;
                            pr(c.x, c.y0, c.z); c.zc = oZ;
                        }
                        pr(0, 1.0, 0); var hz = oZ;

                        floorPass(t, P, dark);

                        var order = cards.slice().sort(function (a, b) { return b.zc - a.zc; });
                        for (i = 0; i < order.length; i++) if (order[i].zc >= hz) drawCard(order[i], t, P, dark);   // di belakang manusia
                        drawHuman(P, dark);
                        humanFx(t, P);
                        for (i = 0; i < order.length; i++) if (order[i].zc < hz) drawCard(order[i], t, P, dark);    // di depan manusia
                    }

                    /* ===== Kontrol animasi ===== */
                    function frame(now) {
                        pox += (tgx - pox) * 0.05; poy += (tgy - poy) * 0.05;
                        draw((now - t0) / 1000 + 20);
                        raf = requestAnimationFrame(frame);
                    }
                    function play()  { if (!reduce && raf === null && inView && !document.hidden) raf = requestAnimationFrame(frame); }
                    function pause() { if (raf !== null) { cancelAnimationFrame(raf); raf = null; } }
                    function still() { if (raf === null) draw((performance.now() - t0) / 1000 + 20); }

                    buildWorld(); build(); still(); play();

                    if (!reduce) {                                                        // parallax halus mengikuti kursor
                        host.addEventListener('pointermove', function (e) {
                            var r = host.getBoundingClientRect();
                            tgx = ((e.clientX - r.left) / r.width - 0.5) * 0.24;
                            tgy = ((e.clientY - r.top) / r.height - 0.5) * -0.08;
                        });
                        host.addEventListener('pointerleave', function () { tgx = 0; tgy = 0; });
                    }

                    var rt;
                    new ResizeObserver(function () {
                        clearTimeout(rt);
                        rt = setTimeout(function () { build(); still(); }, 150);
                    }).observe(host);
                    new IntersectionObserver(function (e) { inView = e[0].isIntersecting; inView ? play() : pause(); }).observe(host);
                    document.addEventListener('visibilitychange', function () { document.hidden ? pause() : play(); });
                    new MutationObserver(still).observe(root, { attributes: true, attributeFilter: ['class'] });
                })();
                </script>
            </div>

            <div class="w-full lg:w-[40%]">
                <h2 class="text-sm font-bold tracking-widest uppercase pa-accent mb-2">{{ __('landing.about_badge') }}</h2>
                <h3 class="text-3xl md:text-4xl font-display font-bold pa-text mb-6 leading-tight">
                    {{ __('landing.about_title') }}
                </h3>
                <p class="pa-muted mb-4 leading-relaxed">
                    {{ __('landing.about_p1') }}
                </p>
                <p class="pa-muted leading-relaxed">
                    {{ __('landing.about_p2') }}
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ 3. PERSONA AGENT (teks kiri 60%, carousel kanan 40%) ═════════ --}}
<section id="persona" class="pa-white pa-light py-20 lg:py-28 border-y pa-border overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

            {{-- Kolom KIRI (60%) — Teks --}}
            <div class="w-full lg:w-[60%]">
                <h2 class="text-sm font-bold tracking-widest uppercase pa-accent mb-2">{{ __('landing.persona_badge') }}</h2>
                <h3 class="text-3xl md:text-4xl font-display font-bold pa-text mb-6 leading-tight">
                    {{ __('landing.persona_title') }}
                </h3>
                <p class="pa-muted mb-6 leading-relaxed">
                    {{ __('landing.persona_desc') }}
                </p>

                <ul class="space-y-4">
                    @foreach ([
                        [__('landing.persona_feature1_title'), __('landing.persona_feature1_desc')],
                        [__('landing.persona_feature2_title'), __('landing.persona_feature2_desc')],
                        [__('landing.persona_feature3_title'), __('landing.persona_feature3_desc')],
                    ] as [$title, $desc])
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 pa-accent shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <div>
                                <p class="font-semibold pa-text">{{ $title }}</p>
                                <p class="text-sm pa-muted">{{ $desc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Kolom KANAN (40%) — Carousel Persona --}}
            <div class="w-full lg:w-[40%] relative" x-data="personaCarousel()" x-init="init()">

                <template x-if="personas.length === 0">
                    <div class="w-full max-w-sm mx-auto rounded-3xl border-2 border-gray-200 dark:border-navy-700 bg-white dark:bg-navy-900 shadow-2xl flex items-center justify-center" style="height: 460px;">
                        <p class="text-sm pa-muted">{{ app()->getLocale() === 'en' ? 'Loading personas...' : 'Memuat persona...' }}</p>
                    </div>
                </template>

                <template x-if="personas.length > 0">
                    <div>
                        <div class="relative w-full max-w-sm mx-auto" style="height: 460px; perspective: 1600px;">
                            <template x-for="(p, i) in personas" :key="p.id">
                                <div
                                    x-show="isVisible(i)"
                                    @click="goTo(i)"
                                    :class="cardClass(i)"
                                    :style="cardStyle(i)"
                                    class="absolute inset-0 rounded-3xl border-2 bg-white dark:bg-navy-900 shadow-2xl p-6 flex flex-col cursor-pointer will-change-transform"
                                    style="transition: transform 0.7s cubic-bezier(0.34, 1.2, 0.64, 1), opacity 0.5s ease, filter 0.5s ease;"
                                >
                                    <div class="flex items-start justify-between gap-3 mb-4">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-[10px] font-semibold uppercase tracking-wider text-navy-600 dark:text-navy-400 mb-1.5 truncate" x-text="p.occupation"></p>
                                            <h4 class="text-xl font-display font-bold text-navy-900 dark:text-white leading-tight line-clamp-2" x-text="p.name"></h4>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 truncate" x-text="p.location"></p>
                                        </div>
                                        <div class="w-14 h-14 rounded-full bg-navy-100 dark:bg-navy-800 flex items-center justify-center shrink-0">
                                            <span class="text-xl font-bold text-navy-700 dark:text-navy-300" x-text="p.name?.charAt(0) || '?'"></span>
                                        </div>
                                    </div>

                                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed line-clamp-6 flex-1" x-text="p.description || p.role"></p>

                                    <a :href="`/personas/${p.id}`"
                                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold transition shadow-md self-start mt-4"
                                       x-show="isCenter(i)">
                                        {{ __('landing.persona_view_detail') }}
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    </a>
                                </div>
                            </template>
                        </div>

                        <div x-show="personas.length > 1" class="flex items-center justify-between mt-6 max-w-sm mx-auto">
                            <button @click="prev()"
                                    class="w-11 h-11 rounded-full bg-white dark:bg-navy-800 border border-gray-300 dark:border-navy-700 shadow-md flex items-center justify-center text-navy-700 dark:text-navy-300 hover:bg-navy-50 dark:hover:bg-navy-700 hover:scale-110 active:scale-95 transition-all"
                                    title="{{ app()->getLocale() === 'en' ? 'Previous' : 'Sebelumnya' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </button>

                            <div class="flex items-center gap-2">
                                <template x-for="(p, i) in personas" :key="'dot-'+p.id">
                                    <button @click="goTo(i)"
                                            :class="i === currentIndex ? 'bg-navy-700 dark:bg-navy-300 w-7' : 'bg-gray-300 dark:bg-navy-700 w-2'"
                                            class="h-2 rounded-full transition-all duration-300"></button>
                                </template>
                            </div>

                            <button @click="next()"
                                    class="w-11 h-11 rounded-full bg-white dark:bg-navy-800 border border-gray-300 dark:border-navy-700 shadow-md flex items-center justify-center text-navy-700 dark:text-navy-300 hover:bg-navy-50 dark:hover:bg-navy-700 hover:scale-110 active:scale-95 transition-all"
                                    title="{{ app()->getLocale() === 'en' ? 'Next' : 'Selanjutnya' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

        </div>
    </div>
</section>

{{-- ═════════ 4. HOW WE WORK ═════════ --}}
<section id="how-we-work" class="py-20 lg:py-28 pa-bg">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-bold tracking-widest uppercase pa-accent mb-2">{{ __('landing.how_badge') }}</h2>
            <h3 class="text-3xl md:text-4xl font-display font-bold pa-text mb-4">{{ __('landing.how_title') }}</h3>
            <p class="pa-muted">{{ __('landing.how_desc') }}</p>
        </div>

        <div class="relative">
            <div class="absolute left-[19px] top-2 bottom-2 w-0.5 bg-gradient-to-b from-navy-600 via-navy-400 to-navy-200 dark:from-navy-300 dark:via-navy-500 dark:to-navy-800"></div>

            @foreach ([
                [__('landing.how_step1_title'), __('landing.how_step1_desc')],
                [__('landing.how_step2_title'), __('landing.how_step2_desc')],
                [__('landing.how_step3_title'), __('landing.how_step3_desc')],
                [__('landing.how_step4_title'), __('landing.how_step4_desc')],
                [__('landing.how_step5_title'), __('landing.how_step5_desc')],
            ] as $i => [$title, $desc])
                <div class="relative pl-16 {{ $loop->last ? '' : 'pb-10' }}">
                    <div class="absolute left-0 top-0 w-10 h-10 rounded-full pa-surface border-2 border-navy-600 dark:border-navy-300 flex items-center justify-center font-display font-bold pa-accent shadow">
                        {{ $i + 1 }}
                    </div>
                    <div class="rounded-2xl pa-surface border pa-border p-5 shadow-sm">
                        <h4 class="text-lg font-bold pa-text mb-1">{{ $title }}</h4>
                        <p class="text-sm pa-muted leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ 5. CONTACT US ═════════ --}}
@php
    $mapQuery = 'Universitas Palangka Raya, Jl. Yos Sudarso, Palangka Raya';
    $mapEmbed = 'https://maps.google.com/maps?q=' . urlencode($mapQuery) . '&z=16&output=embed';
    $mapLink  = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery);

    $contacts = [
        ['Email',     'renaldirizwar@gmail.com', 'mailto:renaldirizwar@gmail.com', 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ['WhatsApp',  '085821762771',            'https://wa.me/6285821762771',    'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
        ['Instagram', '@xavion.vien',            'https://instagram.com/xavion.vien', 'M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207'],
    ];
@endphp

<section id="contact" class="pa-white pa-light py-20 lg:py-28">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <h2 class="text-sm font-bold tracking-widest uppercase pa-accent mb-2">{{ __('landing.contact_badge') }}</h2>
            <h3 class="text-3xl md:text-4xl font-display font-bold pa-text mb-4">{{ __('landing.contact_title') }}</h3>
            <p class="pa-muted max-w-xl mx-auto">{{ __('landing.contact_desc') }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            @foreach ($contacts as [$label, $value, $href, $icon])
                <a href="{{ $href }}" target="_blank" rel="noopener"
                   class="group rounded-2xl pa-surface border pa-border p-6 text-center shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-navy-100 flex items-center justify-center text-navy-700 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider pa-muted mb-1">{{ $label }}</p>
                    <p class="font-semibold pa-text break-words">{{ $value }}</p>
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">
            <div class="lg:col-span-3 rounded-2xl overflow-hidden border pa-border shadow-sm min-h-[320px] h-80 lg:h-auto">
                <iframe
                    src="{{ $mapEmbed }}"
                    title="Lokasi Universitas Palangka Raya"
                    class="w-full h-full min-h-[320px] border-0"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div class="lg:col-span-2 rounded-2xl pa-surface border pa-border p-6 sm:p-8 flex flex-col justify-center shadow-sm">
                <div class="w-12 h-12 mb-5 rounded-xl bg-navy-100 flex items-center justify-center text-navy-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <p class="text-xs font-semibold uppercase tracking-wider pa-muted mb-2">{{ __('landing.contact_address_label') }}</p>
                <p class="pa-text leading-relaxed mb-6">
                    {{ __('landing.contact_address') }}
                </p>
                <a href="{{ $mapLink }}" target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-2 self-start px-5 py-2.5 rounded-lg bg-navy-700 hover:bg-navy-800 text-white text-sm font-semibold transition-colors shadow-sm">
                    {{ __('landing.contact_open_maps') }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ Alpine.js — Persona Carousel ═════════
     Fase 1: kartu tujuan keluar menyamping ke sisinya (di lapisan paling atas).
     Fase 2: kartu itu masuk ke tengah, kartu lama mundur ke sisi seberang. --}}
<script>
function personaCarousel() {
    const REDUCED = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const OUT_MS = REDUCED ? 0 : 380;   // durasi fase 1 (keluar)
    const IN_MS  = REDUCED ? 0 : 750;   // durasi fase 2 (masuk ke tengah)

    return {
        personas: [],
        currentIndex: 0,
        lifting: null,      // index kartu yang sedang keluar menyamping (fase 1)
        liftDir: 1,         // -1 = keluar ke kiri, 1 = keluar ke kanan
        settling: null,     // index kartu yang sedang masuk ke tengah (fase 2)
        busy: false,
        paused: false,
        autoTimer: null,
        touchX: 0,

        init() {
            fetch('{{ route("landing.personas") }}')
                .then(r => r.json())
                .then(d => { this.personas = d; this.startAuto(); })
                .catch(err => console.error('Gagal load persona:', err));
        },

        /* Selisih posisi kartu terhadap kartu tengah (melingkar) */
        getOffset(i) {
            const total = this.personas.length;
            let offset = i - this.currentIndex;
            if (offset > total / 2) offset -= total;
            if (offset < -total / 2) offset += total;
            return offset;
        },

        isCenter(i) { return this.getOffset(i) === 0 && this.lifting === null; },

        cardClass(i) {
            const offset = this.getOffset(i);
            const side = Math.abs(offset) === 1;
            let cls = offset === 0
                ? 'border-navy-600 dark:border-navy-400 cursor-default'
                : side
                    ? 'border-navy-300 dark:border-navy-600 cursor-pointer'
                    : 'border-gray-200 dark:border-navy-700 pointer-events-none';
            if (this.busy) cls += ' pointer-events-none';
            return cls;
        },

        cardStyle(i) {
            const offset = this.getOffset(i);
            const FAST = 'transition: transform .38s cubic-bezier(.4,0,.2,1), opacity .3s ease, filter .3s ease;';
            const SLOW = 'transition: transform .7s cubic-bezier(.22,1,.36,1), opacity .5s ease, filter .5s ease;';

            // Fase 1: kartu tujuan keluar menyamping, di atas semua kartu
            if (this.lifting === i) {
                const d = this.liftDir;
                return `z-index:40; ${FAST} opacity:1; filter:blur(0);
                        transform: translateX(${d * 62}%) translateY(-6px) rotate(${d * 9}deg) scale(.95);`;
            }

            // Fase 2: kartu yang baru ke tengah tetap di atas selama menetap
            const z = this.settling === i ? 40 : offset === 0 ? 30 : Math.abs(offset) === 1 ? 20 : 10;

            if (offset === 0) {
                return `z-index:${z}; ${SLOW} opacity:1; filter:blur(0);
                        transform: translateX(0) translateY(0) rotate(0deg) scale(1);`;
            }
            if (offset === -1) {
                return `z-index:${z}; ${SLOW} opacity:.65; filter:blur(.5px);
                        transform: translateX(-32px) translateY(-8px) rotate(-7deg) scale(.88);`;
            }
            if (offset === 1) {
                return `z-index:${z}; ${SLOW} opacity:.65; filter:blur(.5px);
                        transform: translateX(32px) translateY(-8px) rotate(7deg) scale(.88);`;
            }
            return `z-index:${z}; ${SLOW} opacity:0; filter:blur(3px);
                    transform: translateX(0) translateY(20px) rotate(0deg) scale(.6);`;
        },

        /* Pindah ke kartu tujuan dengan animasi dua fase */
        go(target) {
            const n = this.personas.length;
            if (n < 2 || this.busy || target === this.currentIndex) return;

            const offset = this.getOffset(target);
            this.liftDir = offset < 0 ? -1 : 1;
            this.busy = true;
            this.lifting = target;                       // fase 1: keluar menyamping

            setTimeout(() => {
                this.currentIndex = target;              // fase 2: masuk ke tengah
                this.lifting = null;
                this.settling = target;

                setTimeout(() => {
                    this.settling = null;
                    this.busy = false;
                }, IN_MS);
            }, OUT_MS);
        },

        next() { this.go((this.currentIndex + 1) % this.personas.length); this.resetAuto(); },
        prev() { this.go((this.currentIndex - 1 + this.personas.length) % this.personas.length); this.resetAuto(); },
        goTo(i) { if (i !== this.currentIndex) { this.go(i); this.resetAuto(); } },

        swipe(endX) {
            const dx = endX - this.touchX;
            if (Math.abs(dx) < 50) return;
            dx < 0 ? this.next() : this.prev();
        },

        startAuto() {
            if (this.personas.length < 2) return;
            clearInterval(this.autoTimer);
            this.autoTimer = setInterval(() => {
                if (!this.paused && !this.busy && !document.hidden) {
                    this.go((this.currentIndex + 1) % this.personas.length);
                }
            }, 12000);
        },
        resetAuto() { this.startAuto(); },
    }
}
</script>

@endsection