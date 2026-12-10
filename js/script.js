// Main site behaviour, loaded as an ES module (see <script type="module"> in index.php).
import { Carousel } from './carousel.js';

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ----------------------------------------------------------------------
   Theme toggle
   Respects saved preference, then system preference, then defaults light.
   ---------------------------------------------------------------------- */
function initThemeToggle() {
    const toggle = document.querySelector('.theme-toggle');
    if (!toggle) return;

    const STORAGE_KEY = 'theme-preference';
    const root = document.documentElement;

    const applyTheme = (theme) => {
        if (theme === 'dark') {
            root.setAttribute('data-theme', 'dark');
            toggle.setAttribute('aria-pressed', 'true');
        } else {
            root.setAttribute('data-theme', 'light');
            toggle.setAttribute('aria-pressed', 'false');
        }
    };

    const getSavedTheme = () => {
        try {
            return localStorage.getItem(STORAGE_KEY);
        } catch {
            return null;
        }
    };

    const saveTheme = (theme) => {
        try {
            localStorage.setItem(STORAGE_KEY, theme);
        } catch {
            // Ignore private-mode / blocked storage errors.
        }
    };

    const initial = getSavedTheme()
        || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    applyTheme(initial);

    toggle.addEventListener('click', () => {
        const current = root.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        saveTheme(next);
    });
}

initThemeToggle();

/* ---------------------------------------------------------------------
   Preloader
   --------------------------------------------------------------------- */
function initPreloader() {
    const preloader = document.getElementById('preloader');
    const content = document.getElementById('main-content');
    if (!preloader || !content) return;

    const reveal = () => {
        content.style.display = 'block';
        preloader.style.display = 'none';
    };

    if (prefersReducedMotion) {
        preloader.style.display = 'none';
        reveal();
        return;
    }

    // Fade the preloader out, then swap visibility once the fade finishes
    // (rather than a fixed setTimeout guessing the transition length).
    window.addEventListener('load', () => {
        preloader.style.transition = 'opacity var(--duration-slower) var(--easing-default)';
        preloader.style.opacity = '0';
        preloader.addEventListener('transitionend', reveal, { once: true });
    });
}

/* ---------------------------------------------------------------------
   Footer year
   --------------------------------------------------------------------- */
function initFooterYear() {
    const yearEl = document.getElementById('year');
    if (yearEl) yearEl.textContent = new Date().getFullYear();
}

/* ---------------------------------------------------------------------
   "Go to top" button
   --------------------------------------------------------------------- */
function initGoTopButton() {
    const goTopBtn = document.getElementById('goTopBtn');
    if (!goTopBtn) return;

    let ticking = false;
    window.addEventListener('scroll', () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            goTopBtn.style.display = window.scrollY > 100 ? 'block' : 'none';
            ticking = false;
        });
    });

    goTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });
}

/* ---------------------------------------------------------------------
   Projects Overview panel toggle (opened by the Web Apps button).
   Height is measured at open-time so the CSS max-height transition has
   a real target instead of an arbitrarily large guessed value.
   --------------------------------------------------------------------- */
function initProjectsPanel() {
    const toggle = document.querySelector('[data-projects-toggle]');
    const panel = document.getElementById('projects-overview');
    if (!toggle || !panel) return;

    const open = () => {
        panel.classList.add('is-open');
        panel.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');

        // "Navigate to" the carousel in-page (no URL change, no reload) by
        // scrolling it into view as it expands, rather than leaving it
        // open below the fold where it could go unnoticed.
        panel.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
    };

    const close = () => {
        panel.classList.remove('is-open');
        panel.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
        const isOpen = panel.classList.contains('is-open');
        isOpen ? close() : open();
    });
}

/* ---------------------------------------------------------------------
   Scroll-reveal stagger fade-ins for anything marked [data-animate].
   Skips straight to the visible state when reduced motion is requested.
   --------------------------------------------------------------------- */
function initScrollReveal() {
    const targets = document.querySelectorAll('[data-animate]');
    if (!targets.length) return;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        targets.forEach(el => el.classList.add('in-view'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const delay = Number(el.dataset.animateDelay || 0);
            setTimeout(() => el.classList.add('in-view'), delay);
            observer.unobserve(el);
        });
    }, { threshold: 0.2 });

    targets.forEach(el => observer.observe(el));
}

/* ---------------------------------------------------------------------
   Carousel init
   --------------------------------------------------------------------- */
function initCarousel() {
    const carouselEl = document.querySelector('[data-carousel]');
    if (carouselEl) new Carousel(carouselEl, { interval: 3000 });
}

initPreloader();
initFooterYear();
initGoTopButton();
initProjectsPanel();
initScrollReveal();
initCarousel();
