
import './bootstrap';

import Alpine from 'alpinejs';

import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.css';

window.Swal = Swal;
window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const flashMessages = window.flashMessages ?? {};

    if (flashMessages.success) {
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: flashMessages.success,
            confirmButtonColor: '#252c2c',
        });
    } else if (flashMessages.error) {
        Swal.fire({
            icon: 'error',
            title: 'Something went wrong',
            text: flashMessages.error,
            confirmButtonColor: '#252c2c',
        });
    }
});


Alpine.data('productFilters', (initialStatus = '') => ({
    requestId: 0,
    status: initialStatus,
    timer: null,
    loading: false,

    applyFilters() {
        clearTimeout(this.timer);

        this.timer = setTimeout(() => {
            this.loadUrl(this.buildUrl());
        }, 300);
    },

    buildUrl() {
        const params = new URLSearchParams();
        const search = this.$refs.search.value.trim();
        const category = this.$refs.category.value;

        if (search) params.set('search', search);
        if (category) params.set('category_id', category);
        if (this.status) params.set('status', this.status);

        return `${window.location.pathname}?${params.toString()}`;
    },

    async loadUrl(url, historyMode = 'replace') {
        const requestId = ++this.requestId;
        this.loading = true;

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'text/html',
                },
            });

            if (!response.ok) throw new Error('Unable to load products.');

            const html = await response.text();

            if (requestId !== this.requestId) return;

            this.$refs.results.innerHTML = html;

            if (historyMode === 'push') history.pushState({}, '', url);
            else if (historyMode === 'replace') history.replaceState({}, '', url);
        } catch {
            if (requestId === this.requestId) window.location.href = url;
        } finally {
            if (requestId === this.requestId) this.loading = false;
        }
    },

    handlePagination(event) {
        const link = event.target.closest(
            'nav[aria-label="Pagination Navigation"] a'
        );

        if (!link) return;

        event.preventDefault();
        clearTimeout(this.timer);
        this.loadUrl(link.href, 'push');
    },

    clearFilters() {
        this.$refs.search.value = '';
        this.$refs.category.value = '';
        this.status = '';
        this.loadUrl(window.location.pathname);
    },

    init() {
        window.addEventListener('popstate', () => {
            const params = new URLSearchParams(window.location.search);

            this.$refs.search.value = params.get('search') || '';
            this.$refs.category.value = params.get('category_id') || '';
            this.status = params.get('status') || '';

            this.loadUrl(window.location.href, 'none');
        });
    },
}));