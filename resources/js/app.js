//

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';

/**
 * Frosted Glass theme: single source of truth for dark/light mode.
 * Deliberately framework-free (no Alpine store): Livewire's wire:navigate
 * swaps the document and re-parses fresh DOM nodes on every transition,
 * which raced with Alpine's directive binding and made click handlers on
 * the toggle button unreliable. A delegated listener on `document` plus a
 * pure-CSS icon swap driven by [data-theme] sidesteps that entirely and
 * survives every navigation without re-binding anything.
 */
function resolveTheme() {
    const saved = localStorage.getItem('theme');

    if (saved === 'dark' || saved === 'light') {
        return saved;
    }

    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
}

function currentTheme() {
    return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
}

applyTheme(resolveTheme());

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('.theme-toggle');

    if (!toggle) {
        return;
    }

    const next = currentTheme() === 'dark' ? 'light' : 'dark';
    localStorage.setItem('theme', next);
    applyTheme(next);
});

// Defensive: re-apply the persisted theme after every Livewire navigation,
// in case a freshly swapped document briefly renders without the attribute.
document.addEventListener('livewire:navigated', () => {
    applyTheme(resolveTheme());
    updateNavScrollState();
});

/**
 * Navbar starts fully transparent and only picks up its frosted-glass
 * background once the page has scrolled a little, so content never shows
 * through it while scrolling underneath.
 */
function updateNavScrollState() {
    const nav = document.querySelector('.glass-nav');

    if (!nav) {
        return;
    }

    nav.classList.toggle('glass-nav--scrolled', window.scrollY > 8);
}

window.addEventListener('scroll', updateNavScrollState, { passive: true });
updateNavScrollState();

/**
 * Themed replacement for the native wire:confirm/window.confirm dialog.
 * Usage in Blade: x-on:click="if (await confirmAction('Delete this?')) $wire.delete(id)"
 */
document.addEventListener('alpine:init', () => {
    window.Alpine.store('confirm', {
        open: false,
        title: 'Konfirmasi',
        message: '',
        confirmLabel: 'Ya, lanjutkan',
        cancelLabel: 'Batal',
        danger: false,
        _resolve: null,

        confirm() {
            this.open = false;
            this._resolve?.(true);
        },

        cancel() {
            this.open = false;
            this._resolve?.(false);
        },
    });
});

window.confirmAction = function confirmAction(message, opts = {}) {
    return new Promise((resolve) => {
        const store = window.Alpine.store('confirm');
        store.title = opts.title || 'Konfirmasi';
        store.message = message;
        store.confirmLabel = opts.confirmLabel || 'Ya, lanjutkan';
        store.cancelLabel = opts.cancelLabel || 'Batal';
        store.danger = !!opts.danger;
        store._resolve = resolve;
        store.open = true;
    });
};

/**
 * Top-of-page loading bar: covers full-page navigation (wire:navigate)
 * and any Livewire component request (button clicks, form submits, etc).
 * The bar element is static markup at the top of every layout (it gets
 * recreated on each wire:navigate swap, so we always query it fresh).
 */
let glassProgressHideTimer = null;

function showGlassProgress() {
    clearTimeout(glassProgressHideTimer);
    document.querySelectorAll('.glass-progress-bar').forEach((bar) => {
        bar.classList.remove('is-done');
        void bar.offsetWidth; // restart the width transition
        bar.classList.add('is-loading');
    });
}

function hideGlassProgress() {
    document.querySelectorAll('.glass-progress-bar').forEach((bar) => {
        bar.classList.remove('is-loading');
        bar.classList.add('is-done');
    });
    glassProgressHideTimer = setTimeout(() => {
        document.querySelectorAll('.glass-progress-bar').forEach((bar) => {
            bar.classList.remove('is-done');
        });
    }, 350);
}

document.addEventListener('livewire:navigate', showGlassProgress);
document.addEventListener('livewire:navigated', hideGlassProgress);

document.addEventListener('livewire:init', () => {
    window.Livewire.hook('request', ({ succeed, fail }) => {
        showGlassProgress();
        succeed(() => hideGlassProgress());
        fail(() => hideGlassProgress());
    });
});
