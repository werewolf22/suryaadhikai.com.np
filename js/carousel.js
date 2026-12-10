/**
 * Reusable horizontal carousel.
 *
 * Usage:
 *   <div class="carousel" data-carousel>
 *     <div class="carousel-viewport">
 *       <div class="carousel-track">...slides (<a class="project-card">)...</div>
 *     </div>
 *     <div class="carousel-controls">
 *       <button class="carousel-prev" aria-label="Previous project">‹</button>
 *       <button class="carousel-next" aria-label="Next project">›</button>
 *     </div>
 *   </div>
 *
 *   import { Carousel } from './carousel.js';
 *   new Carousel(document.querySelector('[data-carousel]'), { interval: 3000 });
 *
 * Features: autoplay with infinite loop, pause on hover/focus, mouse drag
 * and touch swipe (unified via the Pointer Events API), arrow-key
 * navigation, and a prefers-reduced-motion fallback that disables
 * autoplay and animated transitions entirely.
 */
export class Carousel {
    constructor(root, { interval = 3000 } = {}) {
        this.root = root;
        this.track = root.querySelector('.carousel-track');
        this.viewport = root.querySelector('.carousel-viewport');
        if (!this.track || !this.viewport) return;

        this.interval = interval;
        this.timer = null;
        this.gap = parseFloat(getComputedStyle(this.track).columnGap || getComputedStyle(this.track).gap || '0');
        this.prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        this.dragging = false;
        this.dragStartX = 0;
        this.dragStartOffset = 0;

        this._cloneEdgeSlides();
        this._bindControls();
        this._bindHoverPause();
        this._bindDrag();
        this._bindKeyboard();

        // Recompute position on viewport resize, and also when the carousel
        // becomes visible (e.g. the projects panel slides open) so the track
        // is positioned correctly after the slide widths have been resolved.
        window.addEventListener('resize', () => this._goTo(this.index, false));
        if ('ResizeObserver' in window) {
            this.resizeObserver = new ResizeObserver(() => {
                this._goTo(this.index, false);
            });
            this.resizeObserver.observe(this.viewport);
        }

        this._goTo(this.index, false);

        // Only autoplay while the carousel is visible. This prevents the track
        // from drifting to an unexpected slide while the projects panel is
        // collapsed, and avoids wasted motion off-screen.
        if ('IntersectionObserver' in window) {
            this.visibilityObserver = new IntersectionObserver((entries) => {
                const visible = entries[0]?.isIntersecting;
                if (visible) {
                    this._goTo(this.index, false);
                    this.play();
                } else {
                    this.pause();
                }
            }, { threshold: 0 });
            this.visibilityObserver.observe(this.root);
        } else {
            this.play();
        }
    }

    /** Clone the first and last slide so looping never shows an empty edge. */
    _cloneEdgeSlides() {
        const original = Array.from(this.track.children);
        if (original.length < 2) {
            this.slides = original;
            this.index = 0;
            return;
        }
        const firstClone = original[0].cloneNode(true);
        const lastClone = original[original.length - 1].cloneNode(true);
        firstClone.setAttribute('aria-hidden', 'true');
        lastClone.setAttribute('aria-hidden', 'true');
        firstClone.querySelectorAll('a,button').forEach(el => el.setAttribute('tabindex', '-1'));
        lastClone.querySelectorAll('a,button').forEach(el => el.setAttribute('tabindex', '-1'));

        this.track.appendChild(firstClone);
        this.track.insertBefore(lastClone, original[0]);

        this.slides = Array.from(this.track.children);
        this.index = 1; // start on the first real slide
    }

    _bindControls() {
        this.prevBtn = this.root.querySelector('.carousel-prev');
        this.nextBtn = this.root.querySelector('.carousel-next');
        this.prevBtn?.addEventListener('click', () => { this.prev(); this._restartAutoplay(); });
        this.nextBtn?.addEventListener('click', () => { this.next(); this._restartAutoplay(); });
    }

    _bindHoverPause() {
        this.root.addEventListener('mouseenter', () => this.pause());
        this.root.addEventListener('mouseleave', () => this.play());
        this.root.addEventListener('focusin', () => this.pause());
        this.root.addEventListener('focusout', () => this.play());
    }

    _bindKeyboard() {
        this.root.setAttribute('tabindex', this.root.getAttribute('tabindex') ?? '0');
        this.root.setAttribute('role', 'region');
        this.root.setAttribute('aria-roledescription', 'carousel');
        this.root.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                this.prev();
                this._restartAutoplay();
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                this.next();
                this._restartAutoplay();
            }
        });
    }

    /** Mouse drag + touch swipe, unified through Pointer Events.
     *
     * We only capture the pointer once the user has moved a few pixels,
     * so a simple tap/click on a project-card link still reaches the
     * anchor and navigates to the project detail page. Without this,
     * `setPointerCapture` redirects pointerup/click to the track and
     * the link is never followed.
     */
    _bindDrag() {
        this.track.addEventListener('pointerdown', (event) => {
            // Left button only (or touch/pen primary); ignore multi-touch.
            if (event.button !== 0 && event.button !== -1) return;
            this.dragging = true;
            this.pointerCaptured = false;
            this.dragStartX = event.clientX;
            this.dragStartOffset = this._currentOffset();
            this.track.style.transition = 'none';
            this.pause();
        });

        this.track.addEventListener('pointermove', (event) => {
            if (!this.dragging) return;
            const delta = event.clientX - this.dragStartX;
            // Capture the pointer only once the user intends to drag.
            if (!this.pointerCaptured && Math.abs(delta) > 5) {
                this.pointerCaptured = true;
                this.track.setPointerCapture(event.pointerId);
            }
            // Follow the finger/mouse from the first pixel for a 1:1 feel.
            this.track.style.transform = `translateX(${this.dragStartOffset + delta}px)`;
        });

        const endDrag = (event) => {
            if (!this.dragging) return;
            this.dragging = false;
            const delta = event.clientX - this.dragStartX;
            const threshold = 50;

            // Release capture before the browser synthesizes the click,
            // so a short tap still lands on the original link target.
            if (this.pointerCaptured) {
                try {
                    this.track.releasePointerCapture(event.pointerId);
                } catch {
                    // Capture may already be lost; ignore.
                }
                this.pointerCaptured = false;
            }

            if (delta > threshold) {
                this.prev();
            } else if (delta < -threshold) {
                this.next();
            } else {
                this._goTo(this.index, true);
            }
            this.play();
        };

        this.track.addEventListener('pointerup', endDrag);
        this.track.addEventListener('pointercancel', endDrag);
    }

    _currentOffset() {
        const matrix = new DOMMatrixReadOnly(getComputedStyle(this.track).transform);
        return matrix.m41;
    }

    _slideOffset(i) {
        let offset = 0;
        for (let j = 0; j < i; j++) {
            offset += this.slides[j].getBoundingClientRect().width + this.gap;
        }
        return offset;
    }

    _goTo(i, animate) {
        const offset = this._slideOffset(i);
        this.track.style.transition = animate && !this.prefersReducedMotion ? 'transform 0.5s ease' : 'none';
        this.track.style.transform = `translateX(${-offset}px)`;
        this.index = i;
    }

    next() {
        if (this.slides.length < 2) return;
        this._goTo(this.index + 1, true);
        this._handleLoopEdge();
    }

    prev() {
        if (this.slides.length < 2) return;
        this._goTo(this.index - 1, true);
        this._handleLoopEdge();
    }

    /** After the transition finishes, jump silently past the clone edges. */
    _handleLoopEdge() {
        const onEnd = () => {
            this.track.removeEventListener('transitionend', onEnd);
            if (this.index === this.slides.length - 1) {
                this._goTo(1, false);
            } else if (this.index === 0) {
                this._goTo(this.slides.length - 2, false);
            }
        };
        this.track.addEventListener('transitionend', onEnd);
    }

    play() {
        if (this.prefersReducedMotion || this.slides.length < 2) return;
        this.pause();
        this.timer = setInterval(() => this.next(), this.interval);
    }

    pause() {
        clearInterval(this.timer);
        this.timer = null;
    }

    _restartAutoplay() {
        if (this.timer) this.play();
    }
}
