(() => {
    'use strict';

    const entrance = window.ssrBrandEntrance;
    const root = document.documentElement;
    if (!entrance || root.dataset.brandEntrance !== 'pending') return;

    const { controller, motion, stop, storage, key } = entrance;
    const { signal } = controller;
    const timeline = {
        appear: 460,
        hold: 460,
        flight: 1080,
        backdropDelay: 160,
        header: 400,
        stagger: 55,
        flightEase: 'cubic-bezier(0.76, 0, 0.24, 1)',
        revealEase: 'cubic-bezier(0.22, 1, 0.36, 1)',
    };

    const animations = [];
    const listeners = [];
    const backdrop = document.createElement('div');
    const logo = new Image();
    const viewport = window.visualViewport;
    const header = document.querySelector('[data-testid="site-header"]');
    const destination = header?.querySelector('#header-brand .site-logo');

    backdrop.className = 'brand-entrance-background';
    backdrop.setAttribute('aria-hidden', 'true');
    logo.className = 'brand-entrance-logo';
    logo.alt = '';
    logo.setAttribute('aria-hidden', 'true');

    function listen(target, event, handler, options) {
        target?.addEventListener(event, handler, options);
        listeners.push(() => target?.removeEventListener(event, handler, options));
    }

    signal.addEventListener('abort', () => {
        backdrop.remove();
        logo.remove();
        animations.forEach(animation => animation.cancel());
        listeners.forEach(remove => remove());
    }, { once: true });

    function animate(element, frames, options) {
        const animation = element.animate(frames, options);
        animations.push(animation);
        return animation.finished;
    }

    function center(rect) {
        return { x: rect.left + rect.width / 2, y: rect.top + rect.height / 2 };
    }

    function measurable(rect) {
        return [rect.left, rect.top, rect.width, rect.height].every(Number.isFinite) &&
            rect.width > 0 && rect.height > 0;
    }

    function revealHeader() {
        const chrome = getComputedStyle(header);
        const duration = timeline.header;
        const easing = timeline.revealEase;
        const reveals = [animate(header, [
            { backgroundColor: 'transparent', borderBottomColor: 'transparent', boxShadow: 'none', backdropFilter: 'none' },
            { backgroundColor: chrome.backgroundColor, borderBottomColor: chrome.borderBottomColor,
                boxShadow: chrome.boxShadow, backdropFilter: chrome.backdropFilter || 'none' },
        ], { duration, easing })];

        const items = header.querySelectorAll(
            '[data-testid="site-header-nav"] > a, [data-header-actions] > *, .mIo1JG_lockup > [data-header-rule]'
        );
        const dock = document.querySelector('[data-mobile-dock]');
        const visible = [...items, dock].filter(element => element?.getClientRects().length);

        // Read the original styles before applying animation effects.
        const styles = visible.map(element => {
            const style = getComputedStyle(element);
            return { opacity: style.opacity, transform: style.transform };
        });

        visible.forEach((element, index) => {
            const { opacity, transform } = styles[index];
            const base = transform === 'none' ? '' : ' ' + transform;
            reveals.push(animate(element, [
                { opacity: 0, transform: 'translate3d(0, -10px, 0)' + base },
                { opacity, transform },
            ], { duration, easing, delay: timeline.stagger * (index + 1), fill: 'backwards' }));
        });

        return Promise.all(reveals);
    }

    async function play() {
        if (!destination || document.hidden || window.scrollY > 1) return;

        listen(document, 'visibilitychange', stop);
        listen(document, 'focusin', stop);
        listen(document, 'keydown', event => {
            if (event.key === 'Tab' || event.key === 'Escape') stop();
        });
        listen(window, 'scroll', stop, { passive: true });
        listen(window, 'resize', stop, { passive: true });
        listen(viewport, 'resize', stop, { passive: true });
        listen(viewport, 'scroll', stop, { passive: true });
        if (motion.addEventListener) listen(motion, 'change', stop);

        await destination.decode();
        if (signal.aborted) return;

        logo.src = destination.currentSrc || destination.src;
        await logo.decode();
        if (signal.aborted) return;

        logo.style.left = (viewport ? viewport.offsetLeft + viewport.width / 2 : root.clientWidth / 2) + 'px';
        logo.style.top = (viewport ? viewport.offsetTop + viewport.height / 2 : window.innerHeight / 2) + 'px';
        document.body.append(backdrop, logo);
        if (getComputedStyle(backdrop).position !== 'fixed') return;

        const dwell = timeline.appear + timeline.hold;
        root.dataset.brandEntrance = 'flight';
        const intro = animate(logo, [
            { opacity: 0, transform: 'translate(-50%, -50%) scale(0.9)', easing: timeline.revealEase },
            { opacity: 1, transform: 'translate(-50%, -50%) scale(1)', offset: timeline.appear / dwell },
            { opacity: 1, transform: 'translate(-50%, -50%) scale(1)' },
        ], { duration: dwell, fill: 'both' });
        try { storage?.setItem(key, '1'); } catch { /* Storage can be unavailable in private contexts. */ }

        await intro;
        if (signal.aborted) return;

        const start = logo.getBoundingClientRect();
        const target = destination.getBoundingClientRect();
        if (!measurable(start) || !measurable(target)) return;

        const from = center(start);
        const to = center(target);
        const scale = target.width / start.width;
        if (Math.abs(start.height * scale - target.height) > 0.5) return;

        await Promise.all([
            animate(logo, [
                { transform: 'translate(-50%, -50%) translate3d(0, 0, 0) scale(1)' },
                { transform: `translate(-50%, -50%) translate3d(${to.x - from.x}px, ${to.y - from.y}px, 0) scale(${scale})` },
            ], { duration: timeline.flight, easing: timeline.flightEase, fill: 'forwards' }),
            animate(backdrop, [{ opacity: 1 }, { opacity: 0 }], {
                duration: timeline.flight - timeline.backdropDelay,
                delay: timeline.backdropDelay,
                easing: 'ease-in-out',
                fill: 'both',
            }),
        ]);
        if (signal.aborted) return;

        // Font or header changes during flight can invalidate the measured destination.
        const landed = logo.getBoundingClientRect();
        const settled = destination.getBoundingClientRect();
        if (!measurable(settled) || ['left', 'top', 'width', 'height'].some(
            edge => Math.abs(landed[edge] - settled[edge]) > 0.5
        )) return;

        // Swap both layers before the browser paints the next frame.
        root.dataset.brandEntrance = 'seated';
        logo.remove();
        backdrop.remove();
        await revealHeader();
    }

    play().catch(() => {
        // Missing assets, cancelled animations and unsupported browser APIs all restore the page.
    }).finally(stop);
})();
