{{-- 3D Network Wave (horizontal, penuh kiri-kanan, tumbuh dari bawah) --}}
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

    // Warna (sama dengan palet login). bgRgb harus cocok dengan --page-bg
    const PALETTE = {
        light: { bg: '#f8fafc', bgRgb: '248, 250, 252', rgb: '30, 58, 95',   lineAlpha: 0.55, nodeAlpha: 0.9, glow: false },
        dark:  { bg: '#0b1530', bgRgb: '11, 21, 48',    rgb: '96, 150, 235', lineAlpha: 0.75, nodeAlpha: 1.0, glow: true  },
    };
    const getTheme = () => root.classList.contains('dark') ? PALETTE.dark : PALETTE.light;

    // Parameter mesh
    const SPACING = 170;   // jarak antar titik (unit dunia)
    const Z_NEAR  = 500;   // baris terdekat
    const Z_FAR   = 4200;  // baris terjauh (dekat horizon)
    const SPEED   = 0.6;

    let W = 0, H = 0, f = 1, horizonY = 0, camY = 1;
    let cols = 0, rows = 0, half = 0;
    let sx, sy;
    let rafId = null, inView = true;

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

        rows = Math.ceil((Z_FAR - Z_NEAR) / SPACING) + 1;
        const halfFar = (W / 2) / f * Z_FAR * 1.12;       // cukup lebar untuk menutup layar
        half = Math.ceil(halfFar / SPACING);
        cols = half * 2 + 1;

        sx = new Float32Array(rows * cols);
        sy = new Float32Array(rows * cols);
    }

    function height(x, z, t, k) {
        const amp = camY * (0.30 + 0.90 * k);             // makin jauh makin tinggi
        return amp * (
            0.55 * Math.sin(x * 0.0028 + t * 0.55) * Math.cos(z * 0.0021 - t * 0.40) +
            0.30 * Math.sin(x * 0.0061 - t * 0.80 + z * 0.0017) +
            0.15 * Math.sin(z * 0.0045 + t * 0.60)
        );
    }

    function render(t) {
        const theme = getTheme();

        ctx.fillStyle = theme.bg;
        ctx.fillRect(0, 0, W, H);

        // Proyeksi semua titik
        for (let r = 0; r < rows; r++) {
            const z = Z_NEAR + r * SPACING;
            const k = Math.min(1, (z - Z_NEAR) / (Z_FAR - Z_NEAR));
            for (let c = 0; c < cols; c++) {
                const x = (c - half) * SPACING;
                const y = height(x, z, t, k);
                const i = r * cols + c;
                sx[i] = W / 2 + (x / z) * f;
                sy[i] = horizonY + ((camY - y) / z) * f;
            }
        }

        // Garis (per baris, satu stroke)
        ctx.lineCap = 'round';
        for (let r = 0; r < rows; r++) {
            const depthT = r / (rows - 1);
            const fade = Math.pow(1 - depthT, 0.9) * 0.9 + 0.1;

            ctx.strokeStyle = `rgba(${theme.rgb}, ${(theme.lineAlpha * fade).toFixed(3)})`;
            ctx.lineWidth = 0.6 + 1.2 * (1 - depthT);
            ctx.beginPath();

            for (let c = 0; c < cols; c++) {
                const i = r * cols + c;
                if (c < cols - 1) {
                    ctx.moveTo(sx[i], sy[i]);
                    ctx.lineTo(sx[i + 1], sy[i + 1]);
                }
                if (r < rows - 1) {
                    const j = i + cols;
                    ctx.moveTo(sx[i], sy[i]);
                    ctx.lineTo(sx[j], sy[j]);
                    if (c < cols - 1) {
                        // diagonal selang-seling -> pola segitiga
                        if ((r + c) % 2 === 0) {
                            ctx.moveTo(sx[i], sy[i]);
                            ctx.lineTo(sx[j + 1], sy[j + 1]);
                        } else {
                            ctx.moveTo(sx[i + 1], sy[i + 1]);
                            ctx.lineTo(sx[j], sy[j]);
                        }
                    }
                }
            }
            ctx.stroke();
        }

        // Titik (node)
        for (let r = 0; r < rows; r++) {
            const z = Z_NEAR + r * SPACING;
            const depthT = r / (rows - 1);
            const fade = Math.pow(1 - depthT, 0.9) * 0.9 + 0.1;
            const rad = Math.min(4, Math.max(0.8, (f / z) * 1.7));

            if (theme.glow && depthT < 0.55) {
                ctx.fillStyle = `rgba(${theme.rgb}, ${(0.16 * fade).toFixed(3)})`;
                ctx.beginPath();
                for (let c = 0; c < cols; c++) {
                    const i = r * cols + c;
                    if (sx[i] < -20 || sx[i] > W + 20) continue;
                    ctx.moveTo(sx[i] + rad * 3, sy[i]);
                    ctx.arc(sx[i], sy[i], rad * 3, 0, Math.PI * 2);
                }
                ctx.fill();
            }

            ctx.fillStyle = `rgba(${theme.rgb}, ${(theme.nodeAlpha * fade).toFixed(3)})`;
            ctx.beginPath();
            for (let c = 0; c < cols; c++) {
                const i = r * cols + c;
                if (sx[i] < -10 || sx[i] > W + 10) continue;
                ctx.moveTo(sx[i] + rad, sy[i]);
                ctx.arc(sx[i], sy[i], rad, 0, Math.PI * 2);
            }
            ctx.fill();
        }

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