(function () {
    'use strict';

    const PARTICLE_COUNT = 28;
    const COLORS_DARK  = ['#c9a84c','#e8c97a','#f0d98a','#a07830','#ffe0a0'];
    const COLORS_LIGHT = ['#c9a84c','#d4a843','#b8922a','#e0c060','#c0a040'];

    let canvas, ctx, particles = [], animFrame, resizeTimer;

    function isDark() { return document.documentElement.classList.contains('dark'); }
    function getColors() { return isDark() ? COLORS_DARK : COLORS_LIGHT; }
    function rand(a, b) { return a + Math.random() * (b - a); }

    function createParticle() {
        const colors = getColors();
        return {
            x: rand(0, canvas.width),
            y: rand(0, canvas.height),
            r: rand(1.2, 3.2),
            color: colors[Math.floor(Math.random() * colors.length)],
            speedX: rand(-0.18, 0.18),
            speedY: rand(-0.28, -0.08),
            opacity: rand(0.25, 0.75),
            opacityDelta: rand(0.003, 0.008) * (Math.random() < 0.5 ? 1 : -1),
        };
    }

    function initParticles() {
        particles = [];
        for (let i = 0; i < PARTICLE_COUNT; i++) particles.push(createParticle());
    }

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        particles.forEach(p => {
            p.x += p.speedX;
            p.y += p.speedY;
            p.opacity += p.opacityDelta;
            if (p.opacity > 0.8 || p.opacity < 0.15) p.opacityDelta *= -1;
            if (p.y < -5) { p.y = canvas.height + 5; p.x = rand(0, canvas.width); }
            if (p.x < -5) p.x = canvas.width + 5;
            if (p.x > canvas.width + 5) p.x = -5;

            const glow = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r * 3);
            glow.addColorStop(0, p.color + 'cc');
            glow.addColorStop(0.5, p.color + '55');
            glow.addColorStop(1, p.color + '00');

            ctx.save();
            ctx.globalAlpha = p.opacity;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r * 3, 0, Math.PI * 2);
            ctx.fillStyle = glow;
            ctx.fill();
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = p.color;
            ctx.fill();
            ctx.restore();
        });

        animFrame = requestAnimationFrame(draw);
    }

    function resize() {
        canvas.width  = window.innerWidth;
        canvas.height = window.innerHeight;
    }

    function init() {
        if (document.getElementById('gold-particles-canvas')) return;
        canvas = document.createElement('canvas');
        canvas.id = 'gold-particles-canvas';
        document.body.prepend(canvas);
        ctx = canvas.getContext('2d');
        resize();
        initParticles();
        draw();

        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => { resize(); initParticles(); }, 200);
        });

        document.addEventListener('livewire:navigated', () => {
            if (animFrame) cancelAnimationFrame(animFrame);
            initParticles();
            draw();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();