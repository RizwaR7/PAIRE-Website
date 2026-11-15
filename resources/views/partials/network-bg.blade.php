{{-- Network animation background --}}
<canvas id="network-canvas"
        class="absolute inset-0 w-full h-full"
        style="pointer-events: none;"
        aria-hidden="true"></canvas>

<script>
(function () {
    const canvas = document.getElementById('network-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const root = document.documentElement;

    let width = 0, height = 0, nodes = [], animationId = null;

    const CONFIG = {
        nodeCount: 80,
        maxDistance: 180,
        nodeRadius: 2,
        speed: 0.4,
    };

    // Palet warna per mode (RGB disimpan terpisah agar alpha bisa dihitung cepat)
    const PALETTE = {
        light: {
            bg:        '#f8fafc',          // putih/terang
            rgb:       '30, 58, 95',       // Navy gelap
            nodeAlpha: 0.80,
            lineAlpha: 0.35,
        },
        dark: {
            bg:        '#0b1530',          // navy gelap (samakan dengan navy-950)
            rgb:       '96, 150, 235',     // Navy terang / menyala
            nodeAlpha: 0.90,
            lineAlpha: 0.45,
        },
    };

    let theme = root.classList.contains('dark') ? PALETTE.dark : PALETTE.light;

    function applyTheme() {
        theme = root.classList.contains('dark') ? PALETTE.dark : PALETTE.light;
        // Gambar ulang segera, juga saat animasi sedang dijeda
        if (animationId === null) render();
    }

    // Respons instan saat class "dark" ditambah/dihapus dari <html>
    new MutationObserver(applyTheme).observe(root, {
        attributes: true,
        attributeFilter: ['class'],
    });

    function resize() {
        width = window.innerWidth;
        height = window.innerHeight;

        const dpr = window.devicePixelRatio || 1;
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        canvas.style.width = width + 'px';
        canvas.style.height = height + 'px';
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function initNodes() {
        nodes = [];
        for (let i = 0; i < CONFIG.nodeCount; i++) {
            nodes.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: (Math.random() - 0.5) * CONFIG.speed,
                vy: (Math.random() - 0.5) * CONFIG.speed,
                radius: CONFIG.nodeRadius * (0.7 + Math.random() * 0.8),
            });
        }
    }

    function render() {
        // Background (ikut mode)
        ctx.fillStyle = theme.bg;
        ctx.fillRect(0, 0, width, height);

        // Garis
        ctx.lineWidth = 1;
        for (let i = 0; i < nodes.length; i++) {
            for (let j = i + 1; j < nodes.length; j++) {
                const dx = nodes[i].x - nodes[j].x;
                const dy = nodes[i].y - nodes[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);

                if (dist < CONFIG.maxDistance) {
                    const alpha = (1 - dist / CONFIG.maxDistance) * theme.lineAlpha;
                    ctx.strokeStyle = `rgba(${theme.rgb}, ${alpha.toFixed(3)})`;
                    ctx.beginPath();
                    ctx.moveTo(nodes[i].x, nodes[i].y);
                    ctx.lineTo(nodes[j].x, nodes[j].y);
                    ctx.stroke();
                }
            }
        }

        // Titik
        ctx.fillStyle = `rgba(${theme.rgb}, ${theme.nodeAlpha})`;
        for (const node of nodes) {
            ctx.beginPath();
            ctx.arc(node.x, node.y, node.radius, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    function update() {
        for (const node of nodes) {
            node.x += node.vx;
            node.y += node.vy;

            if (node.x < 0 || node.x > width)  node.vx *= -1;
            if (node.y < 0 || node.y > height) node.vy *= -1;
        }
    }

    function loop() {
        render();
        update();
        animationId = requestAnimationFrame(loop);
    }

    function stop() {
        if (animationId !== null) {
            cancelAnimationFrame(animationId);
            animationId = null;
        }
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function start() {
        stop();
        resize();
        initNodes();
        if (reduceMotion) {
            render(); // tampilkan frame statis
        } else {
            loop();
        }
    }

    // Hemat baterai: jeda saat tab tidak terlihat
    document.addEventListener('visibilitychange', () => {
        if (reduceMotion) return;
        if (document.hidden) stop();
        else if (animationId === null) loop();
    });

    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(start, 250);
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
</script>