/**
 * Trady-design.js
 * Trady Design System — global UI utilities
 * Exposes: window.TradyUI
 *
 * Load this file BEFORE index.js (via import './Trady-design.js' at the top of index.js).
 */

;(function (global) {
    'use strict';

    /* ── Helpers ───────────────────────────────────────────── */
    const prefersReducedMotion = () =>
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ── Toast ─────────────────────────────────────────────── */
    let _toastContainer = null;

    function _ensureToastContainer() {
        if (_toastContainer) return _toastContainer;
        _toastContainer = document.getElementById('Trady-toast-container');
        if (!_toastContainer) {
            _toastContainer = document.createElement('div');
            _toastContainer.id = 'Trady-toast-container';
            document.body.appendChild(_toastContainer);
        }
        return _toastContainer;
    }

    /**
     * Show a floating toast notification.
     * @param {string} message  - Text to display.
     * @param {'success'|'error'|'warning'|'info'} [type='success']
     * @param {number}  [duration=3000] - Auto-dismiss after ms.
     */
    function toast(message, type, duration) {
        type     = type     || 'success';
        duration = duration !== undefined ? duration : 3000;

        const container = _ensureToastContainer();
        const el        = document.createElement('div');

        // Icon map (plain text fallback, no dependency on Lucide)
        const icons = {
            success: '✓',
            error:   '✕',
            warning: '⚠',
            info:    'ℹ',
        };

        el.className = 'Trady-toast Trady-toast-' + type;
        el.setAttribute('role', 'alert');
        el.setAttribute('aria-live', 'polite');
        el.innerHTML =
            '<span style="font-size:1rem;line-height:1">' + (icons[type] || '•') + '</span>' +
            '<span>' + _escapeHtml(message) + '</span>';

        container.appendChild(el);

        // Trigger enter animation
        requestAnimationFrame(() => {
            requestAnimationFrame(() => { el.classList.add('show'); });
        });

        // Auto-dismiss
        const dismiss = () => {
            el.classList.remove('show');
            el.classList.add('hide');
            el.addEventListener('transitionend', () => el.remove(), { once: true });
            // Safety fallback if transitionend never fires
            setTimeout(() => { if (el.parentNode) el.remove(); }, 500);
        };

        setTimeout(dismiss, duration);
        return { dismiss };
    }

    function _escapeHtml(str) {
        return String(str)
            .replace(/&/g,  '&amp;')
            .replace(/</g,  '&lt;')
            .replace(/>/g,  '&gt;')
            .replace(/"/g,  '&quot;')
            .replace(/'/g,  '&#039;');
    }

    /* ── Scroll-Reveal ─────────────────────────────────────── */
    let _observer = null;

    function _initScrollReveal() {
        if (prefersReducedMotion()) {
            // Skip animation — make everything visible immediately
            document.querySelectorAll('.reveal-up, .reveal-fade').forEach(el => {
                el.classList.add('is-visible');
            });
            return;
        }

        if (!('IntersectionObserver' in window)) {
            // Fallback: just show everything
            document.querySelectorAll('.reveal-up, .reveal-fade').forEach(el => {
                el.classList.add('is-visible');
            });
            return;
        }

        _observer = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        _observer.unobserve(entry.target); // fire once
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );

        document.querySelectorAll('.reveal-up, .reveal-fade').forEach(el => {
            _observer.observe(el);
        });
    }

    /* ── Counter Animation ─────────────────────────────────── */
    /**
     * Animate a numeric counter from 0 to target.
     * @param {HTMLElement} el
     * @param {number}      target
     * @param {number}      [duration=1500]
     */
    function animateCounter(el, target, duration) {
        if (!el) return;
        duration = (duration !== undefined ? duration : 1500);

        if (prefersReducedMotion()) {
            el.textContent = target.toLocaleString();
            return;
        }

        const start     = performance.now();
        const startVal  = 0;
        const isFloat   = !Number.isInteger(target);
        const decimals  = isFloat ? (String(target).split('.')[1] || '').length : 0;

        function step(now) {
            const elapsed  = now - start;
            const progress = Math.min(elapsed / duration, 1);
            // Ease-out cubic
            const eased    = 1 - Math.pow(1 - progress, 3);
            const current  = startVal + (target - startVal) * eased;
            el.textContent = current.toLocaleString(undefined, {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals,
            });
            if (progress < 1) requestAnimationFrame(step);
        }

        requestAnimationFrame(step);
    }

    /* ── Dark Mode ─────────────────────────────────────────── */
    /**
     * Read localStorage, apply/remove .dark on <html>, and wire
     * all buttons/checkboxes with class .dark-toggle.
     */
    function initDarkMode() {
        const html    = document.documentElement;
        const enabled = localStorage.getItem('darkMode') === 'enabled';

        if (enabled) {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }

        _syncDarkToggles(enabled);

        document.querySelectorAll('.dark-toggle').forEach(toggle => {
            // Remove any previously attached listener to avoid duplicates
            toggle.removeEventListener('click',   _darkToggleClick);
            toggle.removeEventListener('change',  _darkToggleChange);

            if (toggle.type === 'checkbox') {
                toggle.checked = enabled;
                toggle.addEventListener('change', _darkToggleChange);
            } else {
                toggle.addEventListener('click', _darkToggleClick);
            }
        });
    }

    function _syncDarkToggles(isEnabled) {
        document.querySelectorAll('.dark-toggle').forEach(toggle => {
            if (toggle.type === 'checkbox') toggle.checked = isEnabled;
            toggle.setAttribute('aria-pressed', String(isEnabled));
        });
    }

    function _applyDarkMode(enable) {
        const html = document.documentElement;
        if (enable) {
            html.classList.add('dark');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            html.classList.remove('dark');
            localStorage.setItem('darkMode', 'disabled');
        }
        _syncDarkToggles(enable);
    }

    function _darkToggleClick() {
        const isDark = document.documentElement.classList.contains('dark');
        _applyDarkMode(!isDark);
    }

    function _darkToggleChange(e) {
        _applyDarkMode(e.target.checked);
    }

    /* ── init ──────────────────────────────────────────────── */
    /**
     * Call once on DOMContentLoaded.
     * Sets up scroll-reveal observer.
     */
    function init() {
        _initScrollReveal();
        initDarkMode();
    }

    /* ── Public API ────────────────────────────────────────── */
    global.TradyUI = {
        init,
        toast,
        animateCounter,
        initDarkMode,
    };

    /* Auto-init on DOMContentLoaded */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        // DOM already ready (e.g. deferred script)
        init();
    }

}(window));
