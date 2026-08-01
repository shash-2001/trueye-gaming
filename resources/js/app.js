// TrueYe Gaming — site-wide behaviour (no framework, just vanilla JS)

// Navbar: solid background after scrolling
const header = document.getElementById('site-header');
if (header) {
    const onScroll = () => {
        header.classList.toggle('glass', window.scrollY > 50);
        header.classList.toggle('py-3', window.scrollY > 50);
        header.classList.toggle('py-5', window.scrollY <= 50);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

// Mobile menu toggle
const menuBtn = document.getElementById('mobile-menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
if (menuBtn && mobileMenu) {
    menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
}

// Scroll reveal animations
const revealEls = document.querySelectorAll('.reveal');
if (revealEls.length) {
    const io = new IntersectionObserver((entries) => {
        for (const e of entries) {
            if (e.isIntersecting) {
                e.target.classList.add('revealed');
                io.unobserve(e.target);
            }
        }
    }, { threshold: 0.12 });
    revealEls.forEach((el) => io.observe(el));
}

// FAQ accordions
document.querySelectorAll('[data-faq-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const body = btn.nextElementSibling;
        const isOpen = !body.classList.contains('hidden');
        btn.closest('[data-faq-list]')?.querySelectorAll('[data-faq-body]').forEach((b) => b.classList.add('hidden'));
        btn.closest('[data-faq-list]')?.querySelectorAll('[data-faq-toggle] svg').forEach((s) => s.classList.remove('rotate-180'));
        if (!isOpen) {
            body.classList.remove('hidden');
            btn.querySelector('svg')?.classList.add('rotate-180');
        }
    });
});

// Live slots: poll the JSON endpoint and re-render matrix cells in place
const slotsBoard = document.getElementById('live-slots-board');
if (slotsBoard) {
    const date = slotsBoard.dataset.date;

    // Must mirror the icon map in resources/views/pages/booking.blade.php
    const STATUS_ICONS = {
        available: { d: 'M5 13l4 4L19 7', short: 'Open' },
        booked: { d: 'M6 6l12 12M18 6L6 18', short: 'Booked' },
        reserved: { d: 'M12 7v5l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0Z', short: 'Held' },
        maintenance: { d: 'M14.5 3.5a3.5 3.5 0 00-4.79 4.79L4 14v3h3l5.71-5.71a3.5 3.5 0 004.79-4.79l-2.5 2.5-2-2 2.5-2.5z', short: 'Maint.' },
        past: { d: 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 1020.354 15.354z', short: 'Closed' },
    };

    const updateOpenCount = () => {
        const counter = document.getElementById('open-count');
        if (counter) counter.textContent = document.querySelectorAll('.slot-cell.slot-available').length;
    };

    const refresh = async () => {
        try {
            const res = await fetch(`/api/slots?date=${date}`, { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            for (const consoleData of data.consoles) {
                let openHere = 0;
                for (const slot of consoleData.slots) {
                    const el = document.querySelector(`[data-slot="${consoleData.id}-${slot.start}"]`);
                    if (slot.status === 'available') openHere++;
                    if (!el) continue;
                    const icon = STATUS_ICONS[slot.status] || STATUS_ICONS.available;
                    el.className = `slot-cell slot-${slot.status}`;
                    el.title = slot.label;
                    const path = el.querySelector('path');
                    if (path) path.setAttribute('d', icon.d);
                    const textEl = el.querySelector('[data-slot-text]');
                    if (textEl) textEl.textContent = icon.short;
                }
                const chip = document.querySelector(`[data-station-chip="${consoleData.id}"]`);
                if (chip) {
                    chip.textContent = `${openHere}/${consoleData.slots.length} open`;
                    chip.classList.toggle('is-full', openHere === 0);
                }
            }
            updateOpenCount();
            const banner = document.getElementById('closed-banner');
            if (banner) {
                banner.style.display = data.is_open ? 'none' : '';
                const text = document.getElementById('closed-banner-text');
                if (text) text.textContent = `We're closed right now — ${data.next_open_label}. You can still browse and plan ahead below.`;
            }
            const stamp = document.getElementById('slots-updated-at');
            if (stamp) stamp.textContent = new Date().toLocaleTimeString();
        } catch { /* server unreachable — try again next tick */ }
    };
    setInterval(refresh, 10000);
}

// Homepage hero badge: re-check open/closed status client-side so it flips
// live if a visitor leaves the tab open across opening/closing time.
const openStatusBadge = document.getElementById('open-status-badge');
if (openStatusBadge) {
    const formatTimeLabel = (hhmm) => {
        const [h, m] = hhmm.split(':').map(Number);
        const period = h >= 12 ? 'PM' : 'AM';
        const display = h % 12 || 12;
        return `${display}:${String(m).padStart(2, '0')} ${period}`;
    };
    const updateOpenStatus = () => {
        const openTime = openStatusBadge.dataset.hoursOpen;
        const closeTime = openStatusBadge.dataset.hoursClose;
        const now = new Date();
        const hhmm = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
        const isOpen = hhmm >= openTime && hhmm < closeTime;
        const liveDot = document.getElementById('open-status-dot');
        const closedDot = document.getElementById('closed-status-dot');
        const text = document.getElementById('open-status-text');
        if (liveDot) liveDot.style.display = isOpen ? '' : 'none';
        if (closedDot) closedDot.style.display = isOpen ? 'none' : '';
        if (text) {
            text.textContent = isOpen
                ? 'Live Slots Available'
                : `Opens ${hhmm < openTime ? 'today' : 'tomorrow'} at ${formatTimeLabel(openTime)}`;
        }
    };
    setInterval(updateOpenStatus, 60000);
}

// Generic modals: [data-modal-open="id"] opens #id, [data-modal-close] closes its overlay
document.querySelectorAll('[data-modal-open]').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.getElementById(btn.dataset.modalOpen)?.classList.remove('hidden');
    });
});
document.querySelectorAll('[data-modal-close]').forEach((el) => {
    el.addEventListener('click', () => el.closest('.modal-overlay')?.classList.add('hidden'));
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') document.querySelectorAll('.modal-overlay').forEach((m) => m.classList.add('hidden'));
});

// Hero particle field — lightweight canvas, respects reduced-motion
const particleCanvas = document.getElementById('hero-particles');
if (particleCanvas && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const ctx = particleCanvas.getContext('2d');
    let particles = [];
    let width, height;

    const resize = () => {
        const rect = particleCanvas.parentElement.getBoundingClientRect();
        width = particleCanvas.width = rect.width;
        height = particleCanvas.height = rect.height;
        const count = Math.min(70, Math.floor((width * height) / 18000));
        particles = Array.from({ length: count }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            r: Math.random() * 1.6 + 0.5,
            vx: (Math.random() - 0.5) * 0.25,
            vy: (Math.random() - 0.5) * 0.25,
            a: Math.random() * 0.5 + 0.15,
        }));
    };

    const step = () => {
        ctx.clearRect(0, 0, width, height);
        for (const p of particles) {
            p.x += p.vx;
            p.y += p.vy;
            if (p.x < 0 || p.x > width) p.vx *= -1;
            if (p.y < 0 || p.y > height) p.vy *= -1;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(0, 174, 239, ${p.a})`;
            ctx.fill();
        }
        // faint connecting lines between nearby particles
        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < 110) {
                    ctx.strokeStyle = `rgba(0, 174, 239, ${0.08 * (1 - dist / 110)})`;
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(step);
    };

    resize();
    window.addEventListener('resize', resize);
    requestAnimationFrame(step);
}

// Count-up numbers when they scroll into view
const countEls = document.querySelectorAll('[data-count-to]');
if (countEls.length) {
    const animateCount = (el) => {
        const target = parseFloat(el.dataset.countTo);
        const suffix = el.dataset.countSuffix || '';
        const duration = 1400;
        const start = performance.now();
        const tick = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = Math.round(target * eased);
            el.textContent = value + suffix;
            if (progress < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };
    const countIo = new IntersectionObserver((entries) => {
        for (const e of entries) {
            if (e.isIntersecting) {
                animateCount(e.target);
                countIo.unobserve(e.target);
            }
        }
    }, { threshold: 0.5 });
    countEls.forEach((el) => countIo.observe(el));
}

// 3D tilt effect on cards with .tilt-card
document.querySelectorAll('.tilt-card').forEach((card) => {
    const maxTilt = 7;
    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const px = (e.clientX - rect.left) / rect.width;
        const py = (e.clientY - rect.top) / rect.height;
        card.style.setProperty('--ry', `${(px - 0.5) * maxTilt * 2}deg`);
        card.style.setProperty('--rx', `${(0.5 - py) * maxTilt * 2}deg`);
        card.style.setProperty('--gx', `${px * 100}%`);
        card.style.setProperty('--gy', `${py * 100}%`);
    });
    card.addEventListener('mouseleave', () => {
        card.style.setProperty('--rx', '0deg');
        card.style.setProperty('--ry', '0deg');
    });
});

// Genre filter pills on the games page
const filterPills = document.querySelectorAll('[data-genre-filter]');
if (filterPills.length) {
    filterPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            filterPills.forEach((p) => p.classList.remove('active'));
            pill.classList.add('active');
            const genre = pill.dataset.genreFilter;
            document.querySelectorAll('[data-game-genre]').forEach((card) => {
                const match = genre === 'all' || card.dataset.gameGenre.includes(genre);
                card.classList.toggle('hidden', !match);
            });
        });
    });
}
