// Main site behaviour, loaded as an ES module (see <script type="module"> in index.php).
import { Carousel } from './carousel.js';

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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
        reveal();
        return;
    }

    // Fade the preloader out, then swap visibility once the fade finishes
    // (rather than a fixed setTimeout guessing the transition length).
    window.addEventListener('load', () => {
        preloader.style.transition = 'opacity 0.6s ease';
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

    const inner = panel.querySelector('.projects-panel-inner');

    const open = () => {
        panel.classList.add('is-open');
        panel.style.maxHeight = inner.scrollHeight + 'px';
        panel.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');

        // "Navigate to" the carousel in-page (no URL change, no reload) by
        // scrolling it into view as it expands, rather than leaving it
        // open below the fold where it could go unnoticed.
        panel.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
    };

    const close = () => {
        panel.classList.remove('is-open');
        panel.style.maxHeight = '0px';
        panel.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
        const isOpen = panel.classList.contains('is-open');
        isOpen ? close() : open();
    });

    // Keep the measured height correct if content reflows (e.g. viewport resize).
    window.addEventListener('resize', () => {
        if (panel.classList.contains('is-open')) {
            panel.style.maxHeight = inner.scrollHeight + 'px';
        }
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
