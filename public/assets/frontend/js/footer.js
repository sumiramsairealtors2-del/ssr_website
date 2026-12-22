(() => {
    'use strict';

    const initFooter = () => {
        const root = document.querySelector('[data-em-footer]');
        if (!root || root.dataset.initialized === 'true') return;
        root.dataset.initialized = 'true';

        const morePanel = document.querySelector('[data-more-panel]');
        const contactPanel = document.querySelector('[data-contact-panel]');
        const cookieBanner = document.querySelector('[data-cookie-banner]');
        let lastFocused = null;

        const openPanel = (panel) => {
            if (!panel) return;
            lastFocused = document.activeElement;
            panel.hidden = false;
            document.body.classList.add('em-dialog-open');
            const focusable = panel.querySelector('button:not([disabled]), a[href], input:not([disabled])');
            if (focusable) focusable.focus();
        };

        const closePanel = (panel) => {
            if (!panel) return;
            panel.hidden = true;
            if ((!morePanel || morePanel.hidden) && (!contactPanel || contactPanel.hidden)) {
                document.body.classList.remove('em-dialog-open');
            }
            if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
        };

        document.querySelectorAll('[data-open-more]').forEach(button => {
            button.addEventListener('click', () => openPanel(morePanel));
        });
        document.querySelectorAll('[data-close-more]').forEach(button => {
            button.addEventListener('click', () => closePanel(morePanel));
        });
        document.querySelectorAll('[data-open-contact]').forEach(button => {
            button.addEventListener('click', () => openPanel(contactPanel));
        });
        document.querySelectorAll('[data-close-contact]').forEach(button => {
            button.addEventListener('click', () => closePanel(contactPanel));
        });
        document.querySelectorAll('[data-open-cookie]').forEach(button => {
            button.addEventListener('click', () => {
                if (cookieBanner) cookieBanner.hidden = false;
            });
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                if (morePanel && !morePanel.hidden) closePanel(morePanel);
                if (contactPanel && !contactPanel.hidden) closePanel(contactPanel);
            }
        });

        try {
            const consent = localStorage.getItem('emaar_cookie_consent');
            if (!consent && cookieBanner) cookieBanner.hidden = false;
            document.querySelectorAll('[data-cookie-accept]').forEach(button => {
                button.addEventListener('click', () => {
                    localStorage.setItem('emaar_cookie_consent', 'accepted');
                    if (cookieBanner) cookieBanner.hidden = true;
                });
            });
        } catch (error) {
            // The footer remains usable when browser storage is unavailable.
            if (cookieBanner) cookieBanner.hidden = false;
        }

        document.querySelectorAll('[data-newsletter-form]').forEach(form => {
            form.addEventListener('submit', async event => {
                event.preventDefault();
                const button = form.querySelector('button[type="submit"]');
                const status = form.parentElement.querySelector('[data-newsletter-status]');
                const email = form.querySelector('input[name="email"]');
                if (!email || !email.checkValidity()) {
                    email?.reportValidity();
                    return;
                }
                const original = button ? button.innerHTML : '';
                if (button) { button.disabled = true; button.textContent = 'Sending…'; }
                if (status) status.textContent = '';
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        const firstError = data.errors ? Object.values(data.errors)[0]?.[0] : null;
                        throw new Error(firstError || data.message || 'Unable to subscribe. Please try again.');
                    }
                    if (status) status.textContent = data.message || 'Thank you. You have been subscribed.';
                    form.reset();
                } catch (error) {
                    if (status) status.textContent = error.message || 'Something went wrong. Please try again.';
                } finally {
                    if (button) { button.disabled = false; button.innerHTML = original; }
                }
            });
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFooter, { once: true });
    } else {
        initFooter();
    }
})();
