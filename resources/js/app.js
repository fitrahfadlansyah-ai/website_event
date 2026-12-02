import Alpine from 'alpinejs';
import { initUi } from './ui';

window.Alpine = Alpine;

/**
 * Landing shell: mobile drawer state, active navigation item and the game modal.
 *
 * @param {string} initialActive Navigasi yang aktif saat halaman dibuka
 *                              ("home" untuk Beranda, "guests" untuk halaman Guests).
 */
Alpine.data('gameCatalog', (initialActive = 'home') => ({
    open: false,
    active: initialActive,
    gameSlug: null,
    lastFocusedElement: null,

    openGame(slug) {
        if (!slug) return;

        this.open = false;
        this.lastFocusedElement = document.activeElement;
        this.gameSlug = slug;
        document.body.classList.add('game-modal-open');

        this.$nextTick(() => {
            const panel = Array.from(this.$root.querySelectorAll('[data-game-modal]'))
                .find((element) => element.dataset.gameModal === slug);
            panel?.querySelector('[data-modal-close]')?.focus();
        });
    },

    closeGame() {
        if (!this.gameSlug) return;

        this.gameSlug = null;
        document.body.classList.remove('game-modal-open');

        this.$nextTick(() => {
            if (this.lastFocusedElement instanceof HTMLElement && this.lastFocusedElement.isConnected) {
                this.lastFocusedElement.focus();
            }

            this.lastFocusedElement = null;
        });
    },

    trapModalFocus(event) {
        if (event.key !== 'Tab') return;

        const panel = event.currentTarget;
        const focusable = Array.from(panel.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
        )).filter((element) => element.offsetParent !== null);

        if (focusable.length === 0) {
            event.preventDefault();
            panel.focus();
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },
}));

/**
 * "Special Guests" section: live search, sorting and the guest detail modal.
 */
Alpine.data('specialGuests', () => ({
    query: '',
    sort: 'newest',
    guestSlug: null,
    lastFocusedElement: null,
    guests: [],

    init() {
        const source = document.getElementById('special-guests-data');

        if (!source) return;

        try {
            const parsed = JSON.parse(source.textContent || '[]');
            this.guests = Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            this.guests = [];
        }
    },

    get activeGuest() {
        if (!this.guestSlug) return null;

        return this.guests.find((guest) => guest.slug === this.guestSlug) || null;
    },

    get filteredGuests() {
        const query = this.normalisedQuery();

        if (!query) return this.guests;

        return this.guests.filter((guest) => String(guest.search_index || '').includes(query));
    },

    get resultSummary() {
        const total = this.guests.length;
        const shown = this.filteredGuests.length;
        const query = this.query.trim();

        if (!query) {
            return `Menampilkan ${total} bintang tamu spesial.`;
        }

        return `Menampilkan ${shown} dari ${total} bintang tamu untuk "${query}".`;
    },

    normalisedQuery() {
        return this.query.trim().toLowerCase();
    },

    matches(element) {
        const query = this.normalisedQuery();

        if (!query) return true;

        return String(element.dataset.guestSearch || '').includes(query);
    },

    order(element) {
        if (this.sort === 'alphabetical') {
            return element.dataset.guestOrderAlphabetical || '0';
        }

        if (this.sort === 'oldest') {
            return element.dataset.guestOrderOldest || '0';
        }

        return element.dataset.guestOrderNewest || '0';
    },

    applySearch() {
        this.query = this.query.trimStart();
    },

    runSearch() {
        this.query = this.query.trim();

        this.$nextTick(() => {
            this.$root.querySelector('[data-guest-results]')?.focus();
        });
    },

    openGuest(slug) {
        if (!slug) return;

        this.lastFocusedElement = document.activeElement;
        this.guestSlug = slug;
        document.body.classList.add('game-modal-open');

        this.$nextTick(() => {
            this.$root.querySelector('[data-guest-modal-close]')?.focus();
        });
    },

    closeGuest() {
        if (!this.guestSlug) return;

        this.guestSlug = null;
        document.body.classList.remove('game-modal-open');

        this.$nextTick(() => {
            if (this.lastFocusedElement instanceof HTMLElement && this.lastFocusedElement.isConnected) {
                this.lastFocusedElement.focus();
            }

            this.lastFocusedElement = null;
        });
    },

    trapModalFocus(event) {
        if (event.key !== 'Tab') return;

        const panel = event.currentTarget;
        const focusable = Array.from(panel.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
        )).filter((element) => element.offsetParent !== null);

        if (focusable.length === 0) {
            event.preventDefault();
            panel.focus();
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },
}));

const boot = () => {
    initUi();
    Alpine.start();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}

if (document.getElementById('qr-scanner')) {
    import('./scanner');
}
