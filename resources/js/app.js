import Alpine from 'alpinejs';
import * as Turbo from '@hotwired/turbo';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

Turbo.session.drive = true;

document.addEventListener('alpine:init', () => {
    Alpine.store('quickCreate', {
        targetSelectId: null,
        open(type, targetSelectId) {
            this.targetSelectId = targetSelectId;
            window.dispatchEvent(new CustomEvent('open-modal', { detail: `quick-create-${type}` }));
        },
    });

    Alpine.data('countryPicker', (catalogUrl) => ({
        catalogUrl,
        query: '',
        results: [],
        selected: null,
        open: false,
        openResults() {
            this.open = true;
            if (this.results.length === 0) {
                this.search();
            }
        },
        async search() {
            try {
                const response = await fetch(`${this.catalogUrl}?q=${encodeURIComponent(this.query)}`, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const data = await response.json();
                this.results = data.results || [];
                this.open = true;
            } catch (error) {
                this.results = [];
            }
        },
        select(country) {
            if (country.exists) {
                return;
            }

            this.selected = country;
            this.query = country.name;
            this.open = false;
        },
        clearSelection() {
            this.selected = null;
            this.query = '';
            this.results = [];
        },
    }));

    Alpine.data('adminBulkForm', (formId) => ({
        formId,
        count: 0,
        action: '',
        init() {
            this.$nextTick(() => this.wireCheckboxes());
        },
        rootEl() {
            return this.$refs.bulkTable ?? this.$el;
        },
        wireCheckboxes() {
            this.rootEl()?.querySelectorAll('[data-bulk-check]').forEach((checkbox) => {
                checkbox.setAttribute('form', this.formId);
            });
        },
        syncIdsToForm() {
            const form = this.$refs.bulkForm;
            if (!form) {
                return;
            }

            form.querySelectorAll('input[data-bulk-sync-id]').forEach((input) => input.remove());

            this.rootEl()?.querySelectorAll('[data-bulk-check]:checked').forEach((checkbox) => {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'ids[]';
                hidden.value = checkbox.value;
                hidden.dataset.bulkSyncId = '1';
                form.appendChild(hidden);
            });
        },
        refreshCount() {
            this.count = this.rootEl()?.querySelectorAll('[data-bulk-check]:checked').length ?? 0;
        },
        toggleAll(checked) {
            this.rootEl()?.querySelectorAll('[data-bulk-check]').forEach((checkbox) => {
                checkbox.checked = checked;
            });
            this.refreshCount();
        },
        clearSelection() {
            this.toggleAll(false);
            const header = this.rootEl()?.querySelector('[data-bulk-check-all]');
            if (header) {
                header.checked = false;
            }
            this.action = '';
        },
        finalizeSubmit() {
            this.wireCheckboxes();
            this.syncIdsToForm();
            this.$refs.bulkForm?.submit();
        },
        submitBulk(event) {
            this.refreshCount();

            if (this.count === 0) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Select items first',
                        text: 'Choose one or more rows before applying a bulk action.',
                    });
                }

                return false;
            }

            if (!this.action) {
                return false;
            }

            const destructive = ['delete', 'ban', 'cancel'].includes(this.action);

            if (destructive && window.Swal) {
                event.preventDefault();
                Swal.fire({
                    title: 'Apply bulk action?',
                    text: `This will ${this.action} ${this.count} selected item(s).`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f9561f',
                    cancelButtonColor: '#4b5563',
                    confirmButtonText: 'Yes, apply',
                    cancelButtonText: 'Cancel',
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.finalizeSubmit();
                    }
                });

                return false;
            }

            event.preventDefault();
            this.finalizeSubmit();

            return false;
        },
    }));

    Alpine.data('quickCreateForm', (type, url) => ({
        type,
        url,
        submitting: false,
        errorMessage: '',
        async submit(event) {
            this.submitting = true;
            this.errorMessage = '';
            const form = event.target;

            try {
                const response = await fetch(this.url, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: new FormData(form),
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    this.errorMessage = data.message
                        || Object.values(data.errors || {}).flat().join(' ')
                        || 'Could not save. Please check the form.';

                    return;
                }

                window.dispatchEvent(new CustomEvent('quick-create:added', {
                    detail: { type: this.type, item: data.item },
                }));

                form.reset();
                window.dispatchEvent(new CustomEvent('close-modal', { detail: `quick-create-${this.type}` }));

                if (window.Swal) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: data.message || 'Created',
                        showConfirmButton: false,
                        timer: 2200,
                    });
                }
            } catch (error) {
                this.errorMessage = 'Network error. Please try again.';
            } finally {
                this.submitting = false;
            }
        },
    }));
});

document.addEventListener('quick-create:added', (event) => {
    const { type, item } = event.detail || {};
    if (!type || !item?.id) {
        return;
    }

    const targetId = Alpine.store('quickCreate')?.targetSelectId;

    document.querySelectorAll(`select[data-quick-select="${type}"]`).forEach((select) => {
        if (!select.querySelector(`option[value="${item.id}"]`)) {
            const option = document.createElement('option');
            option.value = String(item.id);
            option.textContent = item.label;
            select.appendChild(option);
        }

        if (select.id === targetId) {
            select.value = String(item.id);
            select.dispatchEvent(new Event('change', { bubbles: true }));

            const filterForm = select.closest('form');
            if (
                filterForm
                && String(filterForm.getAttribute('method') || '').toLowerCase() === 'get'
                && filterForm.querySelector('[name="per_page"], [name="q"], [name="date_from"]')
            ) {
                filterForm.requestSubmit();
            }
        }
    });
});

Alpine.start();

const FRAMES = ['main-content', 'admin-content'];

function isExternalLink(link) {
    try {
        return new URL(link.href, window.location.origin).hostname !== window.location.hostname;
    } catch {
        return true;
    }
}

function pathMatches(path, matchSpec) {
    if (!matchSpec) return false;
    return matchSpec.split(',').some((raw) => {
        const prefix = raw.trim();
        if (!prefix) return false;
        if (prefix === '/') return path === '/' || path === '';
        return path === prefix || path.startsWith(`${prefix}/`);
    });
}

function disableTurboOnSpecialForms(root = document) {
    root.querySelectorAll('form[enctype="multipart/form-data"]').forEach((form) => {
        if (form.closest('turbo-frame#admin-content')) {
            form.setAttribute('data-turbo-frame', 'admin-content');
            form.removeAttribute('data-turbo');
            return;
        }
        if (form.closest('turbo-frame#main-content')) {
            form.setAttribute('data-turbo-frame', 'main-content');
            form.removeAttribute('data-turbo');
            return;
        }
        form.setAttribute('data-turbo', 'false');
    });

    root.querySelectorAll('form[action*="logout"], form[action*="/tx"], form[action*="/checkout"]').forEach((form) => {
        form.setAttribute('data-turbo', 'false');
    });
}

function wireFrameLinks(frame) {
    if (!frame?.id) return;

    frame.querySelectorAll('a[href]:not([data-turbo-frame])').forEach((link) => {
        if (link.getAttribute('data-turbo') === 'false' || link.target === '_blank') return;
        if (isExternalLink(link)) {
            link.setAttribute('data-turbo', 'false');
            return;
        }

        let path;
        try {
            path = new URL(link.href, window.location.origin).pathname;
        } catch {
            return;
        }

        if (link.hasAttribute('download') || path.includes('/document')) {
            link.setAttribute('data-turbo', 'false');
            return;
        }

        if (frame.id === 'admin-content') {
            if (path.startsWith('/admin')) {
                link.setAttribute('data-turbo-frame', 'admin-content');
            } else {
                link.setAttribute('data-turbo', 'false');
            }
            return;
        }

        if (path.startsWith('/admin') || path.startsWith('/login') || path.startsWith('/register')) {
            link.setAttribute('data-turbo', 'false');
            return;
        }

        link.setAttribute('data-turbo-frame', 'main-content');
    });

    frame.querySelectorAll('form:not([data-turbo-frame])').forEach((form) => {
        if (form.getAttribute('data-turbo') === 'false' || form.action?.includes('logout')) return;
        form.setAttribute('data-turbo-frame', frame.id);
        if (form.enctype === 'multipart/form-data') {
            form.removeAttribute('data-turbo');
        }
    });
}

function wirePagination(frame) {
    if (!frame?.id) return;

    frame.querySelectorAll('.pagination a, nav[role="navigation"] a').forEach((link) => {
        link.setAttribute('data-turbo-frame', frame.id);
    });
}

function updateAdminNavActiveState() {
    const path = window.location.pathname;
    const scope = document.querySelector('.admin-sidebar');
    if (!scope) return;

    scope.querySelectorAll('a.admin-nav-link[href]').forEach((link) => {
        let linkPath;
        try {
            linkPath = new URL(link.href, window.location.origin).pathname;
        } catch {
            return;
        }

        const isActive = path === linkPath
            || (linkPath !== '/admin/dashboard' && path.startsWith(linkPath));

        link.classList.toggle('bg-primary', isActive);
        link.classList.toggle('text-white', isActive);
        link.classList.toggle('text-white/75', !isActive);
    });
}

function updatePublicNavActiveState() {
    const path = window.location.pathname;

    document.querySelectorAll('.site-desktop-nav a[data-nav-match], .site-mobile-nav [data-nav-match]').forEach((el) => {
        const match = el.getAttribute('data-nav-match');
        const isActive = pathMatches(path, match);

        if (el.classList.contains('site-nav-fab')) {
            el.classList.toggle('ring-2', isActive);
            el.classList.toggle('ring-primary', isActive);
            el.classList.toggle('ring-offset-2', isActive);
            return;
        }

        if (el.classList.contains('site-nav-item') || el.classList.contains('site-nav-more')) {
            el.classList.toggle('text-primary', isActive);
            el.classList.toggle('text-secondary-text', !isActive);
            el.classList.toggle('hover:text-primary-text', !isActive);
            return;
        }

        // Desktop text links + more-menu tiles
        el.classList.toggle('text-primary', isActive);
        if (el.classList.contains('rounded-xl')) {
            el.classList.toggle('bg-primary/5', isActive);
        }
    });

    document.querySelectorAll('.site-mobile-nav [data-nav-label]').forEach((label) => {
        const isActive = pathMatches(path, label.getAttribute('data-nav-label'));
        label.classList.toggle('text-primary', isActive);
        label.classList.toggle('text-secondary-text', !isActive);
    });
}

function updateNavActiveState(frame) {
    if (frame?.id === 'admin-content' || document.body.classList.contains('admin-layout')) {
        updateAdminNavActiveState();
    }
    if (frame?.id === 'main-content' || document.getElementById('main-content')) {
        updatePublicNavActiveState();
    }
}

function reinitalizeAlpine(frame) {
    if (!window.Alpine || !frame) return;
    Alpine.initTree(frame);
}

function initScrollReveal(root = document) {
    const scope = root instanceof Element ? root : document;
    const targets = scope.querySelectorAll('[data-reveal], [data-reveal-stagger]');
    if (!targets.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        targets.forEach((el) => el.classList.add('revealed'));
        return;
    }

    // Elements already in view (e.g. after filter Turbo refresh) should show immediately
    const revealNow = (el) => el.classList.add('revealed');

    if (typeof IntersectionObserver === 'undefined') {
        targets.forEach(revealNow);
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                revealNow(entry.target);
                observer.unobserve(entry.target);
            });
        },
        { root: null, rootMargin: '0px 0px -8% 0px', threshold: 0.05 }
    );

    targets.forEach((el) => {
        if (el.classList.contains('revealed')) return;
        const rect = el.getBoundingClientRect();
        const inView = rect.top < window.innerHeight && rect.bottom > 0;
        if (inView) {
            revealNow(el);
            return;
        }
        observer.observe(el);
    });
}

function initSweetAlerts(root = document) {
    const scope = root instanceof Element ? root : document;
    scope.querySelectorAll('.flash-message[data-message]').forEach((el) => {
        const message = el.dataset.message;
        if (!message) return;

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: el.dataset.type || 'info',
            title: el.dataset.title || undefined,
            text: message,
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
        });

        el.remove();
    });
}

function onFrameReady(frame, { alpine = false } = {}) {
    if (!frame) return;

    disableTurboOnSpecialForms(frame);
    wireFrameLinks(frame);
    wirePagination(frame);
    updateNavActiveState(frame);
    if (alpine) {
        reinitalizeAlpine(frame);
    }
    initScrollReveal(frame);
    initSweetAlerts(frame);

    if (frame.scrollTop > 0) {
        frame.scrollTop = 0;
    }

    if (!document.body.classList.contains('admin-layout')) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

document.addEventListener('turbo:frame-missing', (event) => {
    event.preventDefault();
    event.detail.visit(event.detail.response);
});

document.addEventListener('turbo:load', () => {
    disableTurboOnSpecialForms();
    FRAMES.forEach((id) => {
        const frame = document.getElementById(id);
        if (frame) onFrameReady(frame);
    });
    initScrollReveal();
    initSweetAlerts();
    updateNavActiveState();
});

document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
    initSweetAlerts();
});

document.addEventListener('turbo:frame-render', (event) => {
    event.target.classList.remove('turbo-frame-loading');
    onFrameReady(event.target, { alpine: true });
});

document.addEventListener('turbo:frame-load', (event) => {
    const title = event.target.querySelector('[data-page-title]');
    if (title?.dataset.pageTitle) {
        document.title = title.dataset.pageTitle;
    }
});

document.addEventListener('turbo:before-fetch-request', (event) => {
    const frame = event.target;
    if (frame?.tagName === 'TURBO-FRAME') {
        frame.classList.add('turbo-frame-loading');
    }
});

function formNeedsConfirm(form) {
    if (!form || form.dataset.confirmed === 'true') return false;

    const method = (form.querySelector('input[name="_method"]')?.value || form.method || 'GET').toUpperCase();
    const isDelete = method === 'DELETE';

    return form.classList.contains('require-confirm') || isDelete;
}

function confirmAndSubmit(form) {
    return Swal.fire({
        title: form.dataset.confirmTitle || 'Are you sure?',
        text: form.dataset.confirmText || "You won't be able to revert this!",
        icon: form.dataset.confirmIcon || 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f9561f',
        cancelButtonColor: '#4b5563',
        confirmButtonText: form.dataset.confirmButton || 'Yes, proceed!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        focusCancel: true,
    }).then((result) => {
        if (!result.isConfirmed) return false;
        form.dataset.confirmed = 'true';
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
        return true;
    });
}

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !formNeedsConfirm(form)) return;

    event.preventDefault();
    event.stopPropagation();
    confirmAndSubmit(form);
}, true);

document.addEventListener('turbo:submit-start', (event) => {
    document.body.classList.add('turbo-loading');

    const form = event.target;
    if (!formNeedsConfirm(form)) return;

    event.preventDefault();
    document.body.classList.remove('turbo-loading');
    confirmAndSubmit(form);
});

document.addEventListener('turbo:submit-end', () => {
    document.body.classList.remove('turbo-loading');
});

// Wishlist toggle function
window.toggleWishlist = function(serviceId) {
    const button = event.target.closest('button');
    
    fetch(`/wishlist/toggle/${serviceId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the button state using Alpine.js
            const article = button.closest('article');
            if (article && article._x_dataStack && article._x_dataStack[0]) {
                article._x_dataStack[0].isWishlisted = data.is_wishlisted;
            }
        }
    })
    .catch(error => {
        console.error('Error toggling wishlist:', error);
    });
};
