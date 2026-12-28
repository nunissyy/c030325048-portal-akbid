import Alpine from 'alpinejs';

// Komponen slider hero beranda
Alpine.data('heroSlider', (total = 1) => ({
    current: 0,
    total,
    timer: null,
    reducedMotion: false,

    init() {
        this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!this.reducedMotion && this.total > 1) {
            this.start();
        }
    },

    start() {
        this.stop();

        if (this.reducedMotion || this.total < 2) {
            return;
        }

        this.timer = setInterval(() => this.next(), 6000);
    },

    stop() {
        if (this.timer) {
            clearInterval(this.timer);
            this.timer = null;
        }
    },

    go(index) {
        this.current = (index + this.total) % this.total;
    },

    next() {
        this.go(this.current + 1);
    },

    prev() {
        this.go(this.current - 1);
    },
}));

// Komponen menu mobile
Alpine.data('mobileMenu', () => ({
    open: false,

    toggle() {
        this.open = !this.open;
    },

    close() {
        this.open = false;
    },
}));

window.Alpine = Alpine;

Alpine.start();
