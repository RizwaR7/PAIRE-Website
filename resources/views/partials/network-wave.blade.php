{{-- 3D Network Wave (horizontal, penuh kiri-kanan, tumbuh dari bawah)
     Kepadatan bervariasi: klaster rapat + area renggang yang bergeser pelan,
     ukuran node beragam (bokeh), debu halus, node kuning tersebar sampai depan,
     dan komet putih-emas yang meluncur mengikuti garis jaringan. --}}
<canvas id="wave-canvas"
        class="absolute inset-0 w-full h-full"
        style="pointer-events: none;"
        aria-hidden="true"></canvas>

<script>
(function () {
    const canvas = document.getElementById('wave-canvas');
    if (!canvas) return;

    const host = canvas.parentElement;
    const ctx = canvas.getContext('2d');
    const root = document.documentElement;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Warna. bgRgb harus cocok dengan --page-bg. gold = aksen kuning.
    // headMix = seberapa putih kepala komet (di latar terang dibatasi agar tetap terlihat)
    const PALETTE = {
        light: { bg: '#f8fafc', bgRgb: '248, 250, 252', rgb: '30, 58, 95',   gold: '226, 140, 12', goldN: [226, 140, 12], headMix: 0.6, lineAlpha: 0.55, nodeAlpha: 0.9, glow: false },
        dark:  { bg: '#0b1530', bgRgb: '11, 21, 48',    rgb: '96, 150, 235', gold: '255, 200, 90', goldN: [255, 200, 90], headMix: 1.0, lineAlpha: 0.75, nodeAlpha: 1.0, glow: true  },
    };
    const getTheme = () => root.classList.contains('dark') ? PALETTE.dark : PALETTE.light;

    // Parameter mesh
    const SPACING = 170;    // jarak titik lapisan utama (unit dunia)
    const FINE    = 85;     // jarak titik lapisan rapat (muncul hanya di klaster padat)
    const Z_NEAR  = 500;    // baris terdekat
    const Z_FAR   = 4200;   // baris terjauh (dekat horizon)
    const Z_FINE  = 3400;   // lapisan rapat berhenti di sini (lebih jauh terlalu kecil)
    const SPEED   = 0.6;
    const DRIFT   = 140;    // kecepatan klaster kepadatan bergeser ke samping
    const N_DUST  = 700;
    const ZR = Z_FAR - Z_NEAR;
    const TAU = Math.PI * 2;
    const NB = 3, NQ = 4;   // pita kedalaman × tingkat kepadatan untuk batching garis

    // Parameter komet
    const TRAIL = 3.6;      // panjang ekor (dalam jumlah segmen garis)
    const MAX_PATH = 8;     // simpanan node jalur komet

    let W = 0, H = 0, f = 1, horizonY = 0, camY = 1;
    let coarse = null, fine = null, dust = null;
    let hotIdx = [], comets = [];
    let rafId = null, inView = true, lastT = null;

    const segs = [];
    for (let i = 0; i < 2 * NB * NQ; i++) segs.push([]);
    const goldSegs = [];
    const nodeB = [[], [], [], [], []];
    const dustB = [[], [], [], []];
    const glowB = [], bokeh = [], hots = [];

    function rng(seed) {
        return function () {
            seed |= 0; seed = seed + 0x6D2B79F5 | 0;
            let t = Math.imul(seed ^ seed >>> 15, 1 | seed);
            t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
            return ((t ^ t >>> 14) >>> 0) / 4294967296;
        };
    }
    function clamp(x, a, b) { return x < a ? a : x > b ? b : x; }
    function smooth(e0, e1, x) { const t = clamp((x - e0) / (e1 - e0), 0, 1); return t * t * (3 - 2 * t); }

    /* Medan kepadatan 0..1 — klaster rapat & area renggang, bergeser pelan ke samping */
    function dens(x, z, t) {
        const xs = x + t * DRIFT;
        const d = 0.5 + 0.5 * (
            0.50 * Math.sin(xs * 0.0012 + 1.3) * Math.sin(z * 0.0017 + 0.4) +
            0.30 * Math.sin(xs * 0.0029 + z * 0.0014 + 2.1) +
            0.20 * Math.sin(z * 0.0043 - xs * 0.0021 + 0.7)
        );
        return clamp((d - 0.28) / 0.44, 0, 1);
    }

    function height(x, z, t, k) {
        const amp = camY * (0.30 + 0.90 * k) * 0.85;      // makin jauh makin tinggi
        return amp * (
            0.55 * Math.sin(x * 0.0028 + t * 0.55) * Math.cos(z * 0.0021 - t * 0.40) +
            0.30 * Math.sin(x * 0.0061 - t * 0.80 + z * 0.0017) +
            0.15 * Math.sin(z * 0.0045 + t * 0.60) +
            0.35 * Math.sin(x * 0.0013 + t * 0.35) * Math.cos(z * 0.0012 + 0.8)   // ombak besar
        );
    }

    /* hotNear/hotFar: peluang node kuning di baris dekat vs jauh.
       Node kuning disebar merata (bukan acak murni) di area yang terlihat layar,
       sehingga bagian depan pun selalu kebagian. */
    function makeLayer(rand, spacing, zMax, jit, hotNear, hotFar, sizeBase, sizeVar, sizePow) {
        const rows = Math.ceil((zMax - Z_NEAR) / spacing) + 1;
        const half = Math.ceil((W / 2) / f * zMax * 1.12 / spacing);
        const cols = half * 2 + 1, n = rows * cols;
        const L = {
            rows, cols, half, spacing, n,
            x: new Float32Array(n), z: new Float32Array(n), size: new Float32Array(n),
            ph: new Float32Array(n), hot: new Uint8Array(n), diag: new Uint8Array(n),
            sx: new Float32Array(n), sy: new Float32Array(n), a: new Float32Array(n),
        };
        for (let r = 0; r < rows; r++) {
            for (let c = 0; c < cols; c++) {
                const i = r * cols + c;
                L.x[i] = (c - half) * spacing + (rand() - 0.5) * 2 * jit * spacing;
                L.z[i] = Math.max(Z_NEAR * 0.92, Z_NEAR + r * spacing + (rand() - 0.5) * 2 * jit * spacing);
                L.size[i] = sizeBase + Math.pow(rand(), sizePow) * sizeVar;
                L.ph[i] = rand() * TAU;
                L.diag[i] = rand() < 0.5 ? 1 : 0;
            }
        }
        for (let r = 0; r < rows; r++) {
            const zr = Z_NEAR + r * spacing;
            const depthT = Math.min(1, (zr - Z_NEAR) / ZR);
            const p = hotFar + (hotNear - hotFar) * Math.pow(1 - depthT, 1.6);
            const visH = (W / 2) / f * zr * 1.05;
            let acc = rand();
            for (let c = 0; c < cols; c++) {
                const i = r * cols + c;
                let isHot = false;
                if (Math.abs(L.x[i]) <= visH) { acc += p; if (acc >= 1) { acc -= 1; isHot = true; } }
                else if (rand() < p * 0.25) isHot = true;
                if (isHot) { L.hot[i] = 1; L.size[i] = 1.3 + rand() * 1.1; }
            }
        }
        return L;
    }

    function layout() {
        const r = host.getBoundingClientRect();
        W = Math.max(1, r.width);
        H = Math.max(1, r.height);

        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = W * dpr;
        canvas.height = H * dpr;
        canvas.style.width = W + 'px';
        canvas.style.height = H + 'px';
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        f = Math.max(W, 900) * 0.8;                       // focal length
        horizonY = H * (W < 768 ? 0.50 : 0.42);           // atas horizon = area kosong
        camY = (H - horizonY) * Z_NEAR / f * 1.25;        // baris terdekat tepat di bawah layar

        const rand = rng(7);
        coarse = makeLayer(rand, SPACING, Z_FAR,  0.30, 0.34, 0.07, 0.7, 3.2, 3.2);
        fine   = makeLayer(rand, FINE,    Z_FINE, 0.30, 0.05, 0.015, 0.5, 1.2, 4.0);
        fine.size.forEach((s, i, a) => { if (fine.hot[i]) a[i] = 1.0; });

        hotIdx = [];
        for (let i = 0; i < coarse.n; i++) if (coarse.hot[i]) hotIdx.push(i);

        // debu halus tersebar acak
        const halfX = (W / 2) / f * 1.12;
        dust = { n: N_DUST, x: new Float32Array(N_DUST), z: new Float32Array(N_DUST),
                 size: new Float32Array(N_DUST) };
        for (let i = 0; i < N_DUST; i++) {
            const z = Z_NEAR + Math.pow(rand(), 0.8) * ZR;
            dust.z[i] = z;
            dust.x[i] = (rand() * 2 - 1) * halfX * z;
            dust.size[i] = 0.5 + rand() * 0.9;
        }

        // komet: berjalan menyusuri garis jaringan
        const nc = clamp(Math.round(W / 280), 3, 5);
        comets = [];
        for (let i = 0; i < nc; i++) {
            const cm = { state: 'wait', wait: Math.random() * 6, path: [], u: 0, spd: 1, drift: 0,
                         age: 0, dieT: 0, base: theme_gold(Math.random()) };
            comets.push(cm);
            if (reduceMotion) { spawnComet(cm); cm.u = Math.random(); cm.age = 1; }
        }
    }

    /* Warna dasar komet: emas, sebagian condong ke kuning pucat agar tidak monoton */
    function theme_gold(warm) {
        const g = getTheme().goldN;
        return [g[0] + (255 - g[0]) * 0.5 * warm, g[1] + (232 - g[1]) * 0.5 * warm, g[2] + (150 - g[2]) * 0.5 * warm];
    }

    /* ===== Komet ===== */
    function neighborsUp(L, i) {
        const cols = L.cols, r = (i / cols) | 0, c = i - r * cols, out = [];
        if (r === 0) return out;
        const up = i - cols;
        out.push(up);
        if (c > 0 && L.diag[up - 1]) out.push(up - 1);
        if (c < cols - 1 && !L.diag[up]) out.push(up + 1);
        return out;
    }

    function nextNode(L, cm) {
        const P = cm.path, cur = P[P.length - 1], prev = P[P.length - 2], cols = L.cols;
        const c0 = cur % cols;
        const up = neighborsUp(L, cur);
        if (!up.length) return -1;
        if (Math.random() < 0.12 && cm.drift !== 0) {            // sesekali melipir ke samping
            const lat = c0 + cm.drift;
            if (lat >= 0 && lat < cols && cur + cm.drift !== prev) return cur + cm.drift;
        }
        let pick = -1;
        if (Math.random() < 0.6) for (let k = 0; k < up.length; k++) if ((up[k] % cols) - c0 === cm.drift) pick = up[k];
        if (pick < 0) pick = up[(Math.random() * up.length) | 0];
        return pick;
    }

    function spawnComet(cm) {
        const L = coarse, cols = L.cols, rows = L.rows;
        for (let tries = 0; tries < 6; tries++) {
            let start = -1;
            if (Math.random() < 0.55 && hotIdx.length) {          // sebagian lahir dari node kuning
                start = hotIdx[(Math.random() * hotIdx.length) | 0];
                if (((start / cols) | 0) < 3) start = -1;
            }
            if (start < 0) {
                const r = 5 + ((Math.random() * (rows - 7)) | 0);
                const visCols = Math.ceil((W / 2) / f * (Z_NEAR + r * SPACING) / SPACING);
                const c = clamp(L.half + Math.round((Math.random() * 2 - 1) * visCols), 0, cols - 1);
                start = r * cols + c;
            }
            cm.drift = [-1, 0, 1][(Math.random() * 3) | 0];
            cm.path = [start];
            const nx = nextNode(L, cm);
            if (nx < 0) continue;
            cm.path.push(nx);
            cm.u = 0;
            cm.spd = 1.3 + Math.random() * 1.4;
            cm.age = 0; cm.dieT = 0;
            cm.base = theme_gold(Math.random());
            cm.state = 'run';
            return;
        }
        cm.state = 'wait'; cm.wait = 0.5;
    }

    function updateComets(dt) {
        const L = coarse;
        for (let i = 0; i < comets.length; i++) {
            const cm = comets[i];
            if (cm.state === 'wait') { cm.wait -= dt; if (cm.wait <= 0) spawnComet(cm); continue; }
            if (cm.state === 'die') {
                cm.dieT += dt;
                if (cm.dieT >= 0.45) { cm.state = 'wait'; cm.wait = 2 + Math.random() * 5; }
                continue;
            }
            cm.age += dt; cm.u += dt * cm.spd;
            while (cm.u >= 1) {
                const nxt = nextNode(L, cm);
                if (nxt < 0) { cm.u = 1; cm.state = 'die'; cm.dieT = 0; break; }
                cm.u -= 1; cm.path.push(nxt);
                if (cm.path.length > MAX_PATH) cm.path.shift();
            }
            if (cm.state === 'run' && L.sy[cm.path[cm.path.length - 1]] > H + 90) { cm.state = 'die'; cm.dieT = 0; }
        }
    }

    const pcx0 = [], pcy0 = [], pcx1 = [], pcy1 = [], pca = [], pcc = [];

    function drawComet(cm, theme) {
        const L = coarse, P = cm.path, m = P.length;
        if (m < 2 || cm.state === 'wait') return;
        let a = Math.min(1, cm.age / 0.5);
        if (cm.state === 'die') a *= 1 - cm.dieT / 0.45;
        if (a <= 0.01) return;

        const sx = L.sx, sy = L.sy, Zs = L.z;
        const a1 = P[m - 2], b1 = P[m - 1], u = cm.u;
        const hx = sx[a1] + (sx[b1] - sx[a1]) * u, hy = sy[a1] + (sy[b1] - sy[a1]) * u;
        const zh = Zs[a1] + (Zs[b1] - Zs[a1]) * u;
        const core = clamp((f / zh) * 0.8, 1.1, 3.2), glowW = core * 3.4;
        const g = cm.base, mixMax = theme.headMix;

        // kumpulkan potongan ekor dari kepala mundur menyusuri jalur
        let n = 0, x0 = hx, y0 = hy, d0 = 0;
        for (let k = m - 2; k >= 0 && d0 < TRAIL; k--) {
            const x1 = sx[P[k]], y1 = sy[P[k]];
            const len = (k === m - 2) ? u : 1;
            if (len <= 0) { x0 = x1; y0 = y1; continue; }
            const d1 = d0 + len;
            for (let s = 0; s < 3; s++) {
                const f0 = s / 3, f1 = (s + 1) / 3;
                const dm = d0 + (d1 - d0) * ((f0 + f1) / 2);
                if (dm >= TRAIL) break;
                const w = 1 - dm / TRAIL, t = Math.pow(w, 2.2) * mixMax;
                pcx0[n] = x0 + (x1 - x0) * f0; pcy0[n] = y0 + (y1 - y0) * f0;
                pcx1[n] = x0 + (x1 - x0) * f1; pcy1[n] = y0 + (y1 - y0) * f1;
                pca[n] = a * Math.pow(w, 1.5);
                pcc[n] = ((g[0] + (255 - g[0]) * t) | 0) + ', ' + ((g[1] + (255 - g[1]) * t) | 0) + ', ' + ((g[2] + (255 - g[2]) * t) | 0);
                n++;
            }
            x0 = x1; y0 = y1; d0 = d1;
        }

        // pendar lembut (ujung rata agar tidak ada manik di sambungan)
        ctx.lineCap = 'butt';
        ctx.lineWidth = glowW;
        for (let i = 0; i < n; i++) {
            ctx.strokeStyle = `rgba(${pcc[i]}, ${(pca[i] * 0.2).toFixed(3)})`;
            ctx.beginPath(); ctx.moveTo(pcx0[i], pcy0[i]); ctx.lineTo(pcx1[i], pcy1[i]); ctx.stroke();
        }
        // inti garis yang menyala
        ctx.lineCap = 'round';
        for (let i = 0; i < n; i++) {
            const w = 0.55 + 0.45 * (1 - i / Math.max(1, n));
            ctx.lineWidth = core * w;
            ctx.strokeStyle = `rgba(${pcc[i]}, ${Math.min(1, pca[i]).toFixed(3)})`;
            ctx.beginPath(); ctx.moveTo(pcx0[i], pcy0[i]); ctx.lineTo(pcx1[i], pcy1[i]); ctx.stroke();
        }

        // kepala: inti putih + halo emas
        const rh = clamp((f / zh) * 2.0, 2, 6.5);
        ctx.fillStyle = `rgba(${theme.gold}, ${(0.18 * a).toFixed(3)})`;
        ctx.beginPath(); ctx.arc(hx, hy, rh * 4.2, 0, TAU); ctx.fill();
        ctx.fillStyle = `rgba(${theme.gold}, ${(0.38 * a).toFixed(3)})`;
        ctx.beginPath(); ctx.arc(hx, hy, rh * 2.2, 0, TAU); ctx.fill();
        ctx.fillStyle = `rgba(255, 255, 255, ${Math.min(1, a).toFixed(3)})`;
        ctx.beginPath(); ctx.arc(hx, hy, rh * 0.9, 0, TAU); ctx.fill();
        ctx.strokeStyle = `rgba(${theme.gold}, ${(0.9 * a).toFixed(3)})`;
        ctx.lineWidth = 1;
        ctx.beginPath(); ctx.arc(hx, hy, rh * 0.9, 0, TAU); ctx.stroke();
    }

    /* Proyeksikan satu lapisan & hitung "kehadiran" tiap titik (alpha 0..1) */
    function updateLayer(L, t, isFine) {
        const n = L.n, X = L.x, Z = L.z, SX = L.sx, SY = L.sy, A = L.a;
        for (let i = 0; i < n; i++) {
            const zi = Z[i], xi = X[i];
            const dn = dens(xi, zi, t);
            const a = isFine ? smooth(0.55, 0.85, dn) : 0.4 + 0.6 * dn;
            if (isFine && a < 0.03) { A[i] = 0; continue; }
            A[i] = a;
            const k = Math.min(1, (zi - Z_NEAR) / ZR);
            const y = height(xi, zi, t, k);
            SX[i] = W / 2 + (xi / zi) * f;
            SY[i] = horizonY + ((camY - y) / zi) * f;
        }
    }

    function link(L, thr, base, i, j) {
        const a = L.a;
        if (a[i] <= thr || a[j] <= thr) return;
        const sx = L.sx, x1 = sx[i], x2 = sx[j];
        if ((x1 < -60 && x2 < -60) || (x1 > W + 60 && x2 > W + 60)) return;
        const arr = (L.hot[i] || L.hot[j])
            ? goldSegs
            : segs[base + Math.min(NQ - 1, (Math.min(a[i], a[j]) * NQ) | 0)];
        arr.push(x1, L.sy[i], x2, L.sy[j]);
    }

    function collectEdges(L, isFine) {
        const rows = L.rows, cols = L.cols, a = L.a, diag = L.diag;
        const thr = isFine ? 0.03 : -1;
        for (let r = 0; r < rows; r++) {
            const zr = Z_NEAR + r * L.spacing;
            const band = Math.min(NB - 1, Math.floor((zr - Z_NEAR) / ZR * NB));
            const base = ((isFine ? 1 : 0) * NB + band) * NQ;
            for (let c = 0; c < cols; c++) {
                const i = r * cols + c;
                if (a[i] <= thr) continue;
                if (c < cols - 1) link(L, thr, base, i, i + 1);
                if (r < rows - 1) {
                    link(L, thr, base, i, i + cols);
                    if (c < cols - 1) {
                        if (diag[i]) link(L, thr, base, i, i + cols + 1);
                        else link(L, thr, base, i + 1, i + cols);
                    }
                }
            }
        }
    }

    function collectNodes(L, isFine, theme, t) {
        const n = L.n, a = L.a, SX = L.sx, SY = L.sy, Z = L.z;
        const maxR = isFine ? 2.4 : 12;
        for (let i = 0; i < n; i++) {
            const ai = a[i];
            if (ai <= (isFine ? 0.03 : 0)) continue;
            const x = SX[i], y = SY[i];
            if (x < -30 || x > W + 30 || y < -30 || y > H + 30) continue;
            const z = Z[i], depthT = (z - Z_NEAR) / ZR;
            const fade = Math.pow(1 - depthT, 0.9) * 0.9 + 0.1;
            const rad = Math.min(maxR, Math.max(0.7, (f / z) * 1.7 * L.size[i]));
            if (L.hot[i]) { hots.push(x, y, clamp(rad * 1.2, 2, 6), fade, L.ph[i]); continue; }
            const alpha = fade * ai * (0.8 + 0.2 * Math.sin(t * 1.6 + L.ph[i]));
            if (rad > 5) { bokeh.push(x, y, rad, alpha); continue; }
            nodeB[Math.min(4, (alpha * 5) | 0)].push(x, y, rad);
            if (theme.glow && !isFine && depthT < 0.45) glowB.push(x, y, rad * 3);
        }
    }

    function collectDust(t) {
        const n = dust.n, X = dust.x, Z = dust.z;
        for (let i = 0; i < n; i++) {
            const z = Z[i], x = X[i];
            const k = Math.min(1, (z - Z_NEAR) / ZR);
            const y = height(x, z, t, k);
            const sx = W / 2 + (x / z) * f, sy = horizonY + ((camY - y) / z) * f;
            if (sx < -10 || sx > W + 10 || sy < -10 || sy > H + 10) continue;
            const dn = dens(x, z, t), fade = Math.pow(1 - k, 0.9) * 0.9 + 0.1;
            const q = Math.min(3, ((0.25 + 0.75 * dn) * fade * 4) | 0);
            dustB[q].push(sx, sy, Math.max(0.5, Math.min(1.8, (f / z) * 0.9 * dust.size[i])));
        }
    }

    function fillBatch(arr) {
        ctx.beginPath();
        for (let z = 0; z < arr.length; z += 3) {
            ctx.moveTo(arr[z] + arr[z + 2], arr[z + 1]);
            ctx.arc(arr[z], arr[z + 1], arr[z + 2], 0, TAU);
        }
        ctx.fill();
    }

    function render(t) {
        const theme = getTheme();
        let i, q;

        const dt = lastT === null ? 0 : clamp((t - lastT) / SPEED, 0, 0.1);   // detik nyata
        lastT = t;

        ctx.fillStyle = theme.bg;
        ctx.fillRect(0, 0, W, H);

        // reset buffer
        for (i = 0; i < segs.length; i++) segs[i].length = 0;
        goldSegs.length = 0; glowB.length = 0; bokeh.length = 0; hots.length = 0;
        for (i = 0; i < 5; i++) nodeB[i].length = 0;
        for (i = 0; i < 4; i++) dustB[i].length = 0;

        updateLayer(coarse, t, false);
        updateLayer(fine, t, true);
        if (!reduceMotion) updateComets(dt);
        collectEdges(coarse, false);
        collectEdges(fine, true);
        collectNodes(coarse, false, theme, t);
        collectNodes(fine, true, theme, t);
        collectDust(t);

        // Garis biru (dibatch per pita kedalaman × kepadatan)
        ctx.lineCap = 'round';
        for (let fn = 0; fn < 2; fn++) {
            for (let b = 0; b < NB; b++) {
                const bc = (b + 0.5) / NB, fade = Math.pow(1 - bc, 0.9) * 0.9 + 0.1;
                ctx.lineWidth = (0.6 + 1.2 * (1 - bc)) * (fn ? 0.7 : 1);
                for (q = 0; q < NQ; q++) {
                    const arr = segs[(fn * NB + b) * NQ + q];
                    if (!arr.length) continue;
                    const alpha = theme.lineAlpha * fade * (0.22 + 0.78 * (q + 0.5) / NQ) * (fn ? 0.8 : 1);
                    ctx.strokeStyle = `rgba(${theme.rgb}, ${alpha.toFixed(3)})`;
                    ctx.beginPath();
                    for (let z = 0; z < arr.length; z += 4) {
                        ctx.moveTo(arr[z], arr[z + 1]);
                        ctx.lineTo(arr[z + 2], arr[z + 3]);
                    }
                    ctx.stroke();
                }
            }
        }

        // Garis kuning (menempel pada node kuning)
        if (goldSegs.length) {
            ctx.strokeStyle = `rgba(${theme.gold}, 0.42)`;
            ctx.lineWidth = 1.1;
            ctx.beginPath();
            for (let z = 0; z < goldSegs.length; z += 4) {
                ctx.moveTo(goldSegs[z], goldSegs[z + 1]);
                ctx.lineTo(goldSegs[z + 2], goldSegs[z + 3]);
            }
            ctx.stroke();
        }

        // Debu halus
        for (q = 0; q < 4; q++) {
            if (!dustB[q].length) continue;
            ctx.fillStyle = `rgba(${theme.rgb}, ${(0.12 + 0.2 * q).toFixed(3)})`;
            fillBatch(dustB[q]);
        }

        // Cahaya lembut di mode gelap
        if (glowB.length) {
            ctx.fillStyle = `rgba(${theme.rgb}, 0.11)`;
            fillBatch(glowB);
        }

        // Bokeh: node besar yang "tidak fokus"
        for (i = 0; i < bokeh.length; i += 4) {
            const x = bokeh[i], y = bokeh[i + 1], r = bokeh[i + 2], a = bokeh[i + 3];
            ctx.fillStyle = `rgba(${theme.rgb}, ${(0.12 * a).toFixed(3)})`;
            ctx.beginPath(); ctx.arc(x, y, r, 0, TAU); ctx.fill();
            ctx.strokeStyle = `rgba(${theme.rgb}, ${(0.28 * a).toFixed(3)})`;
            ctx.lineWidth = 1;
            ctx.beginPath(); ctx.arc(x, y, r, 0, TAU); ctx.stroke();
        }

        // Node biru
        for (q = 0; q < 5; q++) {
            if (!nodeB[q].length) continue;
            ctx.fillStyle = `rgba(${theme.rgb}, ${(((q + 0.5) / 5) * theme.nodeAlpha).toFixed(3)})`;
            fillBatch(nodeB[q]);
        }

        // Node kuning berpendar + riak sonar
        ctx.lineWidth = 1;
        for (i = 0; i < hots.length; i += 5) {
            const x = hots[i], y = hots[i + 1], r = hots[i + 2], fade = hots[i + 3], ph = hots[i + 4];
            const tw = 0.65 + 0.35 * Math.sin(t * 3.2 + ph);
            const pr = (t * 0.45 + ph / TAU) % 1;
            ctx.strokeStyle = `rgba(${theme.gold}, ${(0.35 * (1 - pr) * fade).toFixed(3)})`;
            ctx.beginPath(); ctx.arc(x, y, r * (1.6 + 4.5 * pr), 0, TAU); ctx.stroke();
            ctx.fillStyle = `rgba(${theme.gold}, ${(0.12 * fade * tw).toFixed(3)})`;
            ctx.beginPath(); ctx.arc(x, y, r * 4.5, 0, TAU); ctx.fill();
            ctx.fillStyle = `rgba(${theme.gold}, ${(0.28 * fade * tw).toFixed(3)})`;
            ctx.beginPath(); ctx.arc(x, y, r * 2.4, 0, TAU); ctx.fill();
            ctx.fillStyle = `rgba(${theme.gold}, ${Math.min(1, 0.95 * fade + 0.1).toFixed(3)})`;
            ctx.beginPath(); ctx.arc(x, y, r, 0, TAU); ctx.fill();
        }

        // Komet putih-emas yang meluncur di sepanjang garis jaringan
        if (theme.glow) ctx.globalCompositeOperation = 'lighter';
        for (i = 0; i < comets.length; i++) drawComet(comets[i], theme);
        ctx.globalCompositeOperation = 'source-over';
        ctx.lineCap = 'butt';

        // Pudarkan bagian atas supaya area atas tetap bersih
        const g = ctx.createLinearGradient(0, 0, 0, horizonY);
        g.addColorStop(0, `rgba(${theme.bgRgb}, 1)`);
        g.addColorStop(1, `rgba(${theme.bgRgb}, 0)`);
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, W, horizonY);
    }

    function frame(now) {
        render(now * 0.001 * SPEED);
        rafId = requestAnimationFrame(frame);
    }

    function play() {
        if (reduceMotion || rafId !== null || !inView || document.hidden) return;
        rafId = requestAnimationFrame(frame);
    }
    function pause() {
        if (rafId !== null) { cancelAnimationFrame(rafId); rafId = null; }
    }

    function redrawStatic() {
        if (rafId === null) render(performance.now() * 0.001 * SPEED);
    }

    // Respons instan saat class "dark" berubah
    new MutationObserver(redrawStatic).observe(root, { attributes: true, attributeFilter: ['class'] });

    // Resize mengikuti ukuran hero
    let resizeTimer;
    new ResizeObserver(() => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => { layout(); redrawStatic(); }, 120);
    }).observe(host);

    // Hemat baterai: berhenti saat hero tidak terlihat / tab tidak aktif
    new IntersectionObserver((entries) => {
        inView = entries[0].isIntersecting;
        inView ? play() : pause();
    }).observe(host);
    document.addEventListener('visibilitychange', () => document.hidden ? pause() : play());

    layout();
    if (reduceMotion) render(3); else play();
})();
</script>