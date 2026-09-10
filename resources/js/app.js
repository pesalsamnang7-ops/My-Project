import './bootstrap';

/* ------------------------------------------------------------------
 | Portfolio interactions
 |
 | Everything is progressive: if a given element is not on the page,
 | that block simply does nothing.
 * ----------------------------------------------------------------- */

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ------------------------------------------------------------------
 | 1. Dark / light theme
 * ----------------------------------------------------------------- */
function initTheme() {
    const toggle = document.getElementById('theme-toggle');
    if (!toggle) return;

    const root = document.documentElement;

    toggle.addEventListener('click', () => {
        const isDark = root.classList.toggle('dark');
        try {
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        } catch (e) {
            /* private mode -- the choice just won't persist */
        }
    });

    // Follow the OS only while the visitor hasn't picked a theme themselves.
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        let saved = null;
        try {
            saved = localStorage.getItem('theme');
        } catch (_) {}
        if (!saved) root.classList.toggle('dark', e.matches);
    });
}

/* ------------------------------------------------------------------
 | 2. Reveal on scroll
 * ----------------------------------------------------------------- */
function initReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;

    if (reduceMotion || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -60px 0px' }
    );

    items.forEach((el) => observer.observe(el));
}

/* ------------------------------------------------------------------
 | 3. Typed role line in the hero
 * ----------------------------------------------------------------- */
function initTyped() {
    const el = document.getElementById('typed');
    if (!el) return;

    // Phrases come from config/portfolio.php via a data attribute.
    let phrases;
    try {
        phrases = JSON.parse(el.dataset.phrases || '[]');
    } catch (e) {
        phrases = [];
    }
    if (!phrases.length) return;

    if (reduceMotion) {
        el.textContent = phrases[0];
        return;
    }

    let phrase = 0;
    let chars = 0;
    let deleting = false;

    function tick() {
        const current = phrases[phrase];

        chars += deleting ? -1 : 1;
        el.textContent = current.slice(0, chars);

        let delay = deleting ? 35 : 65;

        if (!deleting && chars === current.length) {
            delay = 1900;              // hold the finished phrase
            deleting = true;
        } else if (deleting && chars === 0) {
            deleting = false;
            phrase = (phrase + 1) % phrases.length;
            delay = 350;
        }

        setTimeout(tick, delay);
    }

    tick();
}

/* ------------------------------------------------------------------
 | 4. Nav: scrolled state, scrollspy, mobile menu
 * ----------------------------------------------------------------- */
function initNav() {
    const shell = document.getElementById('nav-shell');
    const links = [...document.querySelectorAll('[data-nav-link]')];
    const sections = links
        .map((l) => document.getElementById(l.dataset.navLink))
        .filter(Boolean);

    // Frosted pill once the page is scrolled
    function onScroll() {
        if (!shell) return;
        const scrolled = window.scrollY > 20;
        shell.style.background = scrolled ? 'color-mix(in srgb, var(--bg-elev) 80%, transparent)' : 'transparent';
        shell.style.backdropFilter = scrolled ? 'saturate(180%) blur(14px)' : 'none';
        shell.style.borderColor = scrolled ? 'var(--border)' : 'transparent';
        shell.style.boxShadow = scrolled ? 'var(--shadow-md)' : 'none';
    }

    // Highlight whichever section is currently in view
    function setActive(id) {
        links.forEach((link) => {
            const active = link.dataset.navLink === id;
            link.style.color = active ? 'var(--text)' : 'var(--text-muted)';
            const bar = link.querySelector('.nav-underline');
            if (bar) bar.style.transform = active ? 'scaleX(1)' : 'scaleX(0)';
        });
    }

    if (sections.length && 'IntersectionObserver' in window) {
        const spy = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter((e) => e.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
                if (visible) setActive(visible.target.id);
            },
            { threshold: 0.25, rootMargin: '-20% 0px -50% 0px' }
        );
        sections.forEach((s) => spy.observe(s));
    }

    // Hover preview of the underline
    links.forEach((link) => {
        const bar = link.querySelector('.nav-underline');
        if (!bar) return;
        link.addEventListener('mouseenter', () => (bar.style.transform = 'scaleX(1)'));
        link.addEventListener('mouseleave', () => {
            if (link.style.color !== 'var(--text)') bar.style.transform = 'scaleX(0)';
        });
    });

    // Mobile menu
    const menuBtn = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('icon-open');
    const iconClose = document.getElementById('icon-close');

    function closeMenu() {
        if (!menu) return;
        menu.style.maxHeight = '0px';
        menu.style.opacity = '0';
        menuBtn?.setAttribute('aria-expanded', 'false');
        iconOpen?.classList.remove('hidden');
        iconClose?.classList.add('hidden');
    }

    if (menuBtn && menu) {
        menuBtn.addEventListener('click', () => {
            const isOpen = menuBtn.getAttribute('aria-expanded') === 'true';
            if (isOpen) {
                closeMenu();
            } else {
                menu.style.maxHeight = menu.scrollHeight + 'px';
                menu.style.opacity = '1';
                menuBtn.setAttribute('aria-expanded', 'true');
                iconOpen?.classList.add('hidden');
                iconClose?.classList.remove('hidden');
            }
        });

        document.querySelectorAll('[data-mobile-link]').forEach((l) =>
            l.addEventListener('click', closeMenu)
        );

        // Tapping outside, or resizing up to desktop, closes it
        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target) && !menuBtn.contains(e.target)) closeMenu();
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) closeMenu();
        });
    }

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

/* ------------------------------------------------------------------
 | 5. Reading progress + back-to-top
 * ----------------------------------------------------------------- */
function initScrollUi() {
    const bar = document.getElementById('progress-bar');
    const toTop = document.getElementById('to-top');
    let ticking = false;

    function update() {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const ratio = max > 0 ? window.scrollY / max : 0;

        if (bar) bar.style.transform = `scaleX(${ratio})`;

        if (toTop) {
            const show = window.scrollY > 600;
            toTop.style.opacity = show ? '1' : '0';
            toTop.style.transform = show ? 'translateY(0)' : 'translateY(0.75rem)';
            toTop.style.pointerEvents = show ? 'auto' : 'none';
        }

        ticking = false;
    }

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        },
        { passive: true }
    );

    toTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });

    update();
}

/* ------------------------------------------------------------------
 | 6. Count-up for the stats strip
 * ----------------------------------------------------------------- */
function initCounters() {
    const nums = document.querySelectorAll('[data-count]');
    if (!nums.length || reduceMotion || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                observer.unobserve(el);

                const target = parseInt(el.dataset.count, 10) || 0;
                const suffix = el.dataset.suffix || '';
                const duration = 1100;
                const start = performance.now();

                function step(now) {
                    const p = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - p, 3);      // ease-out cubic
                    el.textContent = Math.round(target * eased) + suffix;
                    if (p < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        },
        { threshold: 0.5 }
    );

    nums.forEach((n) => observer.observe(n));
}

/* ------------------------------------------------------------------
 | 7. Copy-to-clipboard buttons
 * ----------------------------------------------------------------- */
function initCopy() {
    document.querySelectorAll('[data-copy]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const label = btn.querySelector('[data-copy-label]');
            const original = label?.textContent;

            try {
                await navigator.clipboard.writeText(btn.dataset.copy);
                if (label) label.textContent = 'Copied!';
            } catch (e) {
                if (label) label.textContent = btn.dataset.copy;
            }

            setTimeout(() => {
                if (label && original) label.textContent = original;
            }, 1800);
        });
    });
}

/* ------------------------------------------------------------------ */
document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initReveal();
    initTyped();
    initNav();
    initScrollUi();
    initCounters();
    initCopy();
});
