const toastContainer = document.querySelector('[data-toast-container]');
const progressIndicator = document.querySelector('[data-navigation-progress]');
const progressTimers = [];

function applyTheme(theme, persist = false) {
    const activeTheme = theme === 'dark' ? 'dark' : 'light';

    document.documentElement.dataset.theme = activeTheme;
    document.documentElement.style.colorScheme = activeTheme;

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        const isDark = activeTheme === 'dark';
        const label = isDark ? toggle.dataset.lightLabel : toggle.dataset.darkLabel;

        toggle.setAttribute('aria-pressed', String(isDark));
        toggle.setAttribute('aria-label', label || '');
        toggle.setAttribute('title', label || '');
        toggle.querySelector('[data-theme-icon="moon"]')?.classList.toggle('hidden', isDark);
        toggle.querySelector('[data-theme-icon="sun"]')?.classList.toggle('hidden', !isDark);
    });

    if (persist) {
        window.localStorage.setItem('civicpulse-theme', activeTheme);
    }
}

const savedTheme = window.localStorage.getItem('civicpulse-theme');
const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';

applyTheme(savedTheme === 'dark' || savedTheme === 'light' ? savedTheme : systemTheme);

const initialLoader = document.querySelector('[data-initial-loader]');
let navigationLoaderTimer = null;
let navigationLoaderDismissTimer = null;
let navigationLoaderVisible = false;

if (initialLoader) {
    const loadingStartedAt = performance.now();
    let loaderVisible = false;
    let pageReady = false;
    const showLoaderTimer = window.setTimeout(() => {
        if (!pageReady) {
            initialLoader.hidden = false;
            loaderVisible = true;
        }
    }, 100);

    const dismissInitialLoader = () => {
        if (pageReady) {
            return;
        }

        pageReady = true;
        window.clearTimeout(showLoaderTimer);

        if (!loaderVisible) {
            return;
        }

        const minimumDisplayTime = 320;
        const remainingDisplayTime = Math.max(0, minimumDisplayTime - (performance.now() - loadingStartedAt));

        window.setTimeout(() => {
            initialLoader.classList.add('is-leaving');

            window.setTimeout(() => {
                initialLoader.hidden = true;
                initialLoader.classList.remove('is-leaving');
            }, 180);
        }, remainingDisplayTime);
    };

    if (document.readyState === 'complete') {
        dismissInitialLoader();
    } else {
        window.addEventListener('load', dismissInitialLoader, { once: true });
    }

    window.setTimeout(dismissInitialLoader, 5000);
}

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const demoLoginButton = event.target.closest('[data-fill-demo-login]');

    if (demoLoginButton) {
        const emailInput = document.querySelector('#email');
        const passwordInput = document.querySelector('#password');

        if (emailInput instanceof HTMLInputElement && passwordInput instanceof HTMLInputElement) {
            emailInput.value = demoLoginButton.dataset.demoEmail || '';
            passwordInput.value = demoLoginButton.dataset.demoPassword || '';
            passwordInput.focus();
        }

        return;
    }

    if (!event.target.closest('[data-theme-toggle]')) {
        return;
    }

    applyTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark', true);
});

window.addEventListener('storage', (event) => {
    if (event.key === 'civicpulse-theme' && (event.newValue === 'dark' || event.newValue === 'light')) {
        applyTheme(event.newValue);
    }
});

function dismissToast(toast) {
    if (toast.dataset.state === 'leaving') {
        return;
    }

    window.clearTimeout(toast.dismissTimer);
    toast.dataset.state = 'leaving';
    window.setTimeout(() => toast.remove(), 180);
}

function scheduleToastDismissal(toast, duration) {
    window.clearTimeout(toast.dismissTimer);

    if (duration <= 0) {
        return;
    }

    toast.dismissTimer = window.setTimeout(() => {
        if (toast.matches(':hover') || toast.contains(document.activeElement)) {
            scheduleToastDismissal(toast, 1000);

            return;
        }

        dismissToast(toast);
    }, duration);
}

function showToast(message, { type = 'info', duration = 5000 } = {}) {
    if (!toastContainer || typeof message !== 'string' || message.trim() === '') {
        return null;
    }

    const allowedTypes = ['success', 'error', 'warning', 'info'];
    const toastType = allowedTypes.includes(type) ? type : 'info';
    const toast = document.createElement('article');
    const text = document.createElement('p');
    const closeButton = document.createElement('button');
    const dismissLabel = toastContainer.dataset.dismissLabel || 'Dismiss notification';

    toast.className = 'cp-toast';
    toast.dataset.toast = '';
    toast.dataset.toastType = toastType;
    toast.setAttribute('role', toastType === 'error' ? 'alert' : 'status');
    toast.setAttribute('aria-live', toastType === 'error' ? 'assertive' : 'polite');
    toast.setAttribute('aria-atomic', 'true');

    text.className = 'cp-toast-message';
    text.dataset.toastMessage = '';
    text.textContent = message.trim();

    closeButton.className = 'cp-toast-dismiss';
    closeButton.type = 'button';
    closeButton.dataset.toastDismiss = '';
    closeButton.setAttribute('aria-label', dismissLabel);
    closeButton.textContent = '×';

    toast.append(text, closeButton);

    while (toastContainer.querySelectorAll('[data-toast]').length >= 4) {
        const oldestToast = toastContainer.querySelector('[data-toast]');

        if (oldestToast === null) {
            break;
        }

        oldestToast.remove();
    }

    toastContainer.append(toast);

    const requestedDuration = Number(duration);
    const dismissalDuration = Number.isFinite(requestedDuration)
        ? Math.max(0, Math.min(requestedDuration, 30000))
        : 5000;

    toast.dataset.toastDuration = String(dismissalDuration);
    scheduleToastDismissal(toast, dismissalDuration);

    return toast;
}

function clearProgressTimers() {
    progressTimers.forEach((timer) => window.clearTimeout(timer));
    progressTimers.length = 0;
}

function finishNavigationProgress() {
    clearProgressTimers();

    if (progressIndicator) {
        progressIndicator.style.width = '100%';

        window.setTimeout(() => {
            progressIndicator.classList.remove('is-active');
            progressIndicator.style.width = '0%';
        }, 180);
    }

    window.clearTimeout(navigationLoaderTimer);
    navigationLoaderTimer = null;

    if (!initialLoader || !navigationLoaderVisible) {
        return;
    }

    navigationLoaderVisible = false;
    initialLoader.classList.add('is-leaving');
    window.clearTimeout(navigationLoaderDismissTimer);
    navigationLoaderDismissTimer = window.setTimeout(() => {
        initialLoader.hidden = true;
        initialLoader.classList.remove('is-leaving');
        navigationLoaderDismissTimer = null;
    }, 180);
}

function startNavigationProgress() {
    if (!progressIndicator) {
        return;
    }

    clearProgressTimers();
    progressIndicator.classList.add('is-active');
    progressIndicator.style.width = '12%';

    window.requestAnimationFrame(() => {
        progressIndicator.style.width = '68%';
    });

    progressTimers.push(window.setTimeout(() => {
        progressIndicator.style.width = '88%';
    }, 900));
    progressTimers.push(window.setTimeout(finishNavigationProgress, 15000));

    if (initialLoader) {
        window.clearTimeout(navigationLoaderTimer);
        window.clearTimeout(navigationLoaderDismissTimer);
        navigationLoaderVisible = false;
        initialLoader.classList.remove('is-leaving');
        navigationLoaderTimer = window.setTimeout(() => {
            initialLoader.hidden = false;
            navigationLoaderVisible = true;
        }, 220);
    }
}

function closeNavigation(toggle, navigation) {
    navigation.classList.add('hidden');
    navigation.classList.remove('cp-mobile-nav-open');
    toggle.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', toggle.dataset.openLabel || '');
}

function toggleNavigation(toggle) {
    const navigation = document.getElementById(toggle.dataset.navToggle);

    if (!navigation) {
        return;
    }

    const isOpening = navigation.classList.contains('hidden');

    navigation.classList.toggle('hidden', !isOpening);
    navigation.classList.toggle('cp-mobile-nav-open', isOpening);
    toggle.classList.toggle('is-open', isOpening);
    toggle.setAttribute('aria-expanded', String(isOpening));
    toggle.setAttribute('aria-label', isOpening
        ? (toggle.dataset.closeLabel || '')
        : (toggle.dataset.openLabel || ''));
}

if (toastContainer) {
    toastContainer.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const dismissButton = event.target.closest('[data-toast-dismiss]');
        const toast = dismissButton?.closest('[data-toast]');

        if (toast) {
            dismissToast(toast);
        }
    });

    toastContainer.addEventListener('pointerenter', (event) => {
        const toast = event.target.closest?.('[data-toast]');

        if (toast) {
            window.clearTimeout(toast.dismissTimer);
        }
    }, true);

    toastContainer.addEventListener('pointerleave', (event) => {
        const toast = event.target.closest?.('[data-toast]');

        if (toast && !toast.contains(document.activeElement)) {
            const duration = toast.dataset.toastDuration === undefined
                ? 5000
                : Number(toast.dataset.toastDuration);

            scheduleToastDismissal(toast, duration);
        }
    }, true);

    toastContainer.querySelectorAll('[data-toast]').forEach((toast) => {
        scheduleToastDismissal(toast, Number(toast.dataset.toastDuration) || 5000);
    });
}

window.CivicPulseToast = Object.freeze({
    show: showToast,
});

window.addEventListener('civicpulse:toast', (event) => {
    const detail = event.detail;

    if (!detail || typeof detail !== 'object') {
        return;
    }

    showToast(detail.message, {
        type: detail.type,
        duration: detail.duration,
    });
});

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const navigationToggle = event.target.closest('[data-nav-toggle]');

    if (navigationToggle) {
        toggleNavigation(navigationToggle);

        return;
    }

    const link = event.target.closest('a[href]');

    if (!link || event.defaultPrevented || event.button !== 0
        || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
        || link.hasAttribute('download')
        || (link.target && link.target !== '_self')) {
        return;
    }

    const destination = new URL(link.href, window.location.href);

    if (destination.origin !== window.location.origin
        || (destination.pathname === window.location.pathname
            && destination.search === window.location.search
            && destination.hash !== '')) {
        return;
    }

    startNavigationProgress();
});

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-no-loading')) {
        return;
    }

    if (form.dataset.submitting === 'true') {
        event.preventDefault();

        return;
    }

    form.dataset.submitting = 'true';
    form.setAttribute('aria-busy', 'true');

    const submitter = event.submitter;

    if (submitter instanceof HTMLButtonElement
        || (submitter instanceof HTMLInputElement
            && submitter.type === 'submit')) {
        if (submitter.name) {
            const preservedValue = document.createElement('input');
            preservedValue.type = 'hidden';
            preservedValue.name = submitter.name;
            preservedValue.value = submitter.value;
            form.append(preservedValue);
        }

        submitter.classList.add('is-loading');
        submitter.setAttribute('aria-busy', 'true');
        submitter.disabled = true;
    }

    startNavigationProgress();
}, true);

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    document.querySelectorAll('[data-nav-toggle][aria-expanded="true"]').forEach((toggle) => {
        const navigation = document.getElementById(toggle.dataset.navToggle);

        if (navigation) {
            closeNavigation(toggle, navigation);
            toggle.focus();
        }
    });
});

window.addEventListener('resize', () => {
    document.querySelectorAll('[data-nav-toggle][aria-expanded="true"]').forEach((toggle) => {
        const breakpoint = toggle.dataset.hideAt === 'lg' ? 1024 : 768;

        if (window.innerWidth >= breakpoint) {
            const navigation = document.getElementById(toggle.dataset.navToggle);

            if (navigation) {
                closeNavigation(toggle, navigation);
            }
        }
    });
});

window.addEventListener('pageshow', finishNavigationProgress);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.querySelectorAll('[data-progress-bar]').forEach((progressBar) => {
    if (prefersReducedMotion) {
        progressBar.classList.add('is-ready');

        return;
    }

    window.requestAnimationFrame(() => progressBar.classList.add('is-ready'));
});

if (!prefersReducedMotion) {
    const numberFormatter = new Intl.NumberFormat(document.documentElement.lang || undefined);

    document.querySelectorAll('[data-count-up]').forEach((counter) => {
        const finalValue = Number(counter.dataset.countUp);

        if (!Number.isSafeInteger(finalValue) || finalValue < 0) {
            return;
        }

        const animationStartedAt = performance.now();
        const duration = 600;

        const updateCounter = (currentTime) => {
            const progress = Math.min((currentTime - animationStartedAt) / duration, 1);
            const easedProgress = 1 - ((1 - progress) ** 3);

            counter.textContent = numberFormatter.format(Math.round(finalValue * easedProgress));

            if (progress < 1) {
                window.requestAnimationFrame(updateCounter);
            }
        };

        window.requestAnimationFrame(updateCounter);
    });
}
