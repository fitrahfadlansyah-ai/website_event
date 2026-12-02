const loadingState = new WeakMap();
const copyState = new WeakMap();

const TOAST_ICONS = {
    success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6L9 17l-5-5"/></svg>',
    error: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 8v5M12 17h.01"/><circle cx="12" cy="12" r="9"/></svg>',
    info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 11v5M12 8h.01"/><circle cx="12" cy="12" r="9"/></svg>',
};

const getToastStack = () => {
    let stack = document.querySelector('.toast-stack');

    if (!stack) {
        stack = document.createElement('div');
        stack.className = 'toast-stack';
        stack.setAttribute('aria-live', 'polite');
        stack.setAttribute('aria-atomic', 'true');
        document.body.appendChild(stack);
    }

    return stack;
};

export const setButtonLoading = (button) => {
    if (!(button instanceof HTMLElement) || loadingState.has(button)) return;

    const originalHtml = button.innerHTML;
    const originalDisabled = button.disabled;
    const originalAriaBusy = button.getAttribute('aria-busy');
    const originalAriaLabel = button.getAttribute('aria-label');
    const label = button.dataset.loadingText || button.textContent.trim().replace(/\s+/g, ' ');

    loadingState.set(button, {
        originalHtml,
        originalDisabled,
        originalAriaBusy,
        originalAriaLabel,
    });

    const spinner = document.createElement('span');
    spinner.className = 'button-spinner';
    spinner.setAttribute('aria-hidden', 'true');

    const content = document.createElement('span');
    content.className = 'button-content';
    content.innerHTML = originalHtml;

    button.replaceChildren(spinner, content);
    button.classList.add('is-loading');
    button.disabled = true;
    button.setAttribute('aria-busy', 'true');
    button.setAttribute('aria-label', `${label || 'Permintaan'}, memproses`);
};

export const resetButtonLoading = (button) => {
    if (!(button instanceof HTMLElement) || !loadingState.has(button)) return;

    const state = loadingState.get(button);
    loadingState.delete(button);

    button.innerHTML = state.originalHtml;
    button.disabled = state.originalDisabled;
    button.classList.remove('is-loading');

    if (state.originalAriaBusy === null) {
        button.removeAttribute('aria-busy');
    } else {
        button.setAttribute('aria-busy', state.originalAriaBusy);
    }

    if (state.originalAriaLabel === null) {
        button.removeAttribute('aria-label');
    } else {
        button.setAttribute('aria-label', state.originalAriaLabel);
    }
};

export const copyText = async (value) => {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(value);
        return;
    }

    const textarea = document.createElement('textarea');
    textarea.value = value;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.inset = '-9999px';
    document.body.appendChild(textarea);
    textarea.select();

    const copied = document.execCommand('copy');
    textarea.remove();

    if (!copied) {
        throw new Error('Clipboard tidak dapat diakses.');
    }
};

const dismissToast = (toast) => {
    if (!toast || toast.classList.contains('is-leaving')) return;

    toast.classList.add('is-leaving');
    window.setTimeout(() => toast.remove(), 220);
};

export const showToast = (message, type = 'success', duration = 4500) => {
    if (!message) return null;

    const stack = getToastStack();
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.dataset.toast = '';
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

    const icon = document.createElement('span');
    icon.className = 'toast-icon';
    icon.setAttribute('aria-hidden', 'true');
    icon.innerHTML = TOAST_ICONS[type] || TOAST_ICONS.info;

    const content = document.createElement('p');
    content.className = 'toast-message';
    content.textContent = message;

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'toast-close';
    close.setAttribute('aria-label', 'Tutup notifikasi');
    close.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg>';

    toast.append(icon, content, close);
    stack.appendChild(toast);

    close.addEventListener('click', () => dismissToast(toast));
    window.setTimeout(() => dismissToast(toast), duration);

    return toast;
};

const markCopied = (button) => {
    if (copyState.has(button)) {
        window.clearTimeout(copyState.get(button).timer);
    }

    const icon = button.querySelector('[data-copy-icon]');
    const text = button.querySelector('[data-copy-text]');
    const tooltip = button.parentElement?.querySelector('[data-copy-tooltip]');
    const originalIcon = icon?.innerHTML ?? '';
    const originalText = text?.textContent ?? '';

    if (icon) {
        icon.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M20 6L9 17l-5-5"/></svg>';
    }

    if (text) text.textContent = 'Tersalin!';
    button.classList.add('is-copied');
    tooltip?.classList.add('is-visible');

    const timer = window.setTimeout(() => {
        if (icon) icon.innerHTML = originalIcon;
        if (text) text.textContent = originalText;
        button.classList.remove('is-copied');
        tooltip?.classList.remove('is-visible');
        copyState.delete(button);
    }, 2200);

    copyState.set(button, { timer });
};

const initCopyButtons = () => {
    document.querySelectorAll('[data-copy-value]').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.dataset.copyValue?.trim();

            if (!value) return;

            button.disabled = true;

            try {
                await copyText(value);
                markCopied(button);
                showToast(button.dataset.copyMessage || 'Disalin ke clipboard.', 'success');
            } catch (error) {
                showToast('Tidak dapat menyalin. Salin teks secara manual.', 'error');
            } finally {
                button.disabled = false;
            }
        });
    });
};

const initFormLoading = () => {
    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;

        const form = event.target;

        if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-no-loading')) return;

        if (form.dataset.loadingActive === 'true') {
            event.preventDefault();
            return;
        }

        const submitter = event.submitter instanceof HTMLElement
            ? event.submitter
            : form.querySelector('button[type="submit"], input[type="submit"], button:not([type])');

        if (!submitter) return;

        form.dataset.loadingActive = 'true';
        setButtonLoading(submitter);
    });
};

const initExistingToasts = () => {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const close = toast.querySelector('[data-toast-close]');
        close?.addEventListener('click', () => dismissToast(toast));

        const duration = Number(toast.dataset.toastDuration || 5000);
        if (duration > 0) window.setTimeout(() => dismissToast(toast), duration);
    });
};

const showRegionSkeleton = (target) => {
    const regions = document.querySelectorAll(`[data-skeleton-region="${target}"]`);

    regions.forEach((region) => {
        region.classList.add('is-loading');
        region.querySelector('[data-skeleton]')?.classList.remove('hidden');
    });
};

const hideRegionSkeleton = (region) => {
    region.classList.remove('is-loading');
    region.querySelector('[data-skeleton]')?.classList.add('hidden');
};

const createPageSkeleton = () => {
    if (document.querySelector('[data-page-skeleton]')) return;

    const overlay = document.createElement('div');
    overlay.className = 'page-skeleton-overlay';
    overlay.dataset.pageSkeleton = '';
    overlay.setAttribute('aria-hidden', 'true');
    overlay.innerHTML = `
        <div class="page-skeleton-shell">
            <div class="skeleton h-8 w-56 max-w-full rounded-lg"></div>
            <div class="skeleton mt-3 h-4 w-80 max-w-full rounded-lg"></div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                ${Array.from({ length: 4 }, () => '<div class="skeleton h-32 rounded-2xl"></div>').join('')}
            </div>
            <div class="mt-6 space-y-3 rounded-2xl border border-[#E5E7EB] bg-white p-5">
                ${Array.from({ length: 5 }, () => '<div class="skeleton h-10 w-full rounded-lg"></div>').join('')}
            </div>
        </div>`;

    document.body.appendChild(overlay);
    window.requestAnimationFrame(() => overlay.classList.add('is-visible'));
};

const initSkeletonLoading = () => {
    document.querySelectorAll('form[data-skeleton-target]').forEach((form) => {
        form.addEventListener('submit', () => {
            showRegionSkeleton(form.dataset.skeletonTarget || '');
        });
    });

    document.querySelectorAll('[data-qr-image]').forEach((image) => {
        const region = image.closest('[data-skeleton-region]');
        const skeleton = region?.querySelector('[data-skeleton]');

        const finish = () => {
            if (region && skeleton) hideRegionSkeleton(region);
        };

        if (image.complete && image.naturalWidth > 0) {
            window.requestAnimationFrame(finish);
        } else {
            image.addEventListener('load', finish, { once: true });
            image.addEventListener('error', finish, { once: true });
        }
    });

    let navigationTimer;

    document.addEventListener('click', (event) => {
        const link = event.target.closest?.('a[href]');

        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;

        const href = link.getAttribute('href') || '';
        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin) return;

        window.clearTimeout(navigationTimer);
        navigationTimer = window.setTimeout(createPageSkeleton, 90);
    });

    window.addEventListener('pageshow', () => {
        window.clearTimeout(navigationTimer);
        document.querySelector('[data-page-skeleton]')?.remove();
        document.querySelectorAll('[data-skeleton-region].is-loading').forEach(hideRegionSkeleton);
    });
};

const initFocusMicroInteractions = () => {
    document.addEventListener('focusin', (event) => {
        const target = event.target;
        if (!(target instanceof HTMLElement)) return;

        const label = target.id ? document.querySelector(`label[for="${CSS.escape(target.id)}"]`) : null;
        label?.classList.add('is-focused');
    });

    document.addEventListener('focusout', (event) => {
        const target = event.target;
        if (!(target instanceof HTMLElement) || !target.id) return;

        const label = document.querySelector(`label[for="${CSS.escape(target.id)}"]`);
        label?.classList.remove('is-focused');
    });
};

export const initUi = () => {
    initFormLoading();
    initCopyButtons();
    initExistingToasts();
    initSkeletonLoading();
    initFocusMicroInteractions();
};
