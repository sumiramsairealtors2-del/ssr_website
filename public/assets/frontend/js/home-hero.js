(() => {
    'use strict';

    const hero = document.querySelector('[data-testid="home-hero"]');
    if (!hero) return;

    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function initHeaderBackground() {
        const header = document.querySelector('[data-testid="site-header"]');
        const secondSection = document.querySelector('[data-testid="home-launch"]');
        if (!header || !secondSection) return;

        let frame = 0;
        function update() {
            frame = 0;
            header.classList.toggle('has-white-background',
                secondSection.getBoundingClientRect().top < window.innerHeight);
        }

        function scheduleUpdate() {
            if (!frame) frame = requestAnimationFrame(update);
        }

        window.addEventListener('scroll', scheduleUpdate, { passive: true });
        window.addEventListener('resize', scheduleUpdate);
        window.addEventListener('pageshow', scheduleUpdate);
        update();
    }

    function initVideo() {
        const video = hero.querySelector('.hero-shutter__video');
        const toggle = hero.querySelector('[data-hero-film-toggle]');
        if (!video || !toggle) return;

        const playIcon = toggle.querySelector('[data-ic-play]');
        const pauseIcon = toggle.querySelector('[data-ic-pause]');
        let manualPlayback = false;

        function syncToggle() {
            toggle.setAttribute('aria-label', video.paused ? 'Play video' : 'Pause video');
            if (playIcon) playIcon.hidden = !video.paused;
            if (pauseIcon) pauseIcon.hidden = video.paused;
        }

        function play() {
            video.muted = true;
            video.play()?.catch(syncToggle);
        }

        function usePoster() {
            video.classList.remove('is-ready');
            syncToggle();
        }

        if (motion.matches) {
            video.autoplay = false;
            video.pause();
        }

        video.addEventListener('playing', () => {
            if (motion.matches && !manualPlayback) {
                video.pause();
                return;
            }
            video.classList.add('is-ready');
            syncToggle();
        });
        video.addEventListener('pause', syncToggle);
        video.addEventListener('error', usePoster);
        video.querySelector('source')?.addEventListener('error', usePoster);
        motion.addEventListener?.('change', event => {
            if (!event.matches) return;
            manualPlayback = false;
            video.autoplay = false;
            video.pause();
        });

        toggle.addEventListener('click', () => {
            if (!video.paused) {
                video.pause();
                return;
            }
            manualPlayback = true;
            play();
        });

        syncToggle();
        if (!motion.matches && video.paused) play();
        else if (!video.paused && video.readyState >= 2) video.classList.add('is-ready');
    }

    function initSearch() {
        const form = hero.querySelector('[data-hero-search]');
        if (!form) return;

        const compact = form.querySelector('[data-search-compact]');
        const advanced = form.querySelector('[data-search-filter]');
        const firstField = form.querySelector('select');
        form.classList.add('has-search-controls');

        compact?.setAttribute('aria-expanded', 'false');
        compact?.addEventListener('click', () => {
            const expanded = form.classList.toggle('is-search-expanded');
            compact.setAttribute('aria-expanded', String(expanded));
            if (expanded) firstField?.focus();
        });
        form.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || !form.classList.contains('is-search-expanded')) return;
            form.classList.remove('is-search-expanded');
            compact.setAttribute('aria-expanded', 'false');
            compact.focus();
        });

        advanced?.addEventListener('click', () => {
            firstField?.focus();
            try {
                firstField?.showPicker?.();
            } catch {
                // Browsers without a script-openable picker still focus the native select.
            }
        });

        form.addEventListener('submit', event => {
            const track = document.querySelector('#more-launches-track');
            const status = document.querySelector('[data-hero-search-results]');
            if (!track || !status) return;
            event.preventDefault();

            const filters = Object.fromEntries(
                Array.from(form.querySelectorAll('select[data-search-field]'), field => [
                    field.dataset.searchField, field.value.toLowerCase(),
                ])
            );
            let matches = 0;

            // The saved homepage has listing cards but no search route or hydrated catalogue.
            for (const card of track.querySelectorAll('.more-launches__card')) {
                const community = (card.querySelector('.more-launches__meta')?.textContent || '').trim().toLowerCase();
                const details = card.querySelector('.more-launches__type')?.textContent || '';
                const [type, rooms = ''] = details.toLowerCase().split('/');
                const beds = (rooms.match(/\d+/g) || []).map(Number);
                const fact = card.querySelector('.more-launches__fact')?.textContent || '';
                const price = Number(fact.match(/AED\s*([\d.]+)M/i)?.[1]);
                const any = choice => !choice || choice === 'any';
                const bedrooms = Number.parseInt(filters.bedrooms, 10);
                const priceMatches = filters.price === '10plus' ? price >= 10 : price <= Number(filters.price);
                const roomsMatch = bedrooms <= Math.max(...beds) &&
                    (filters.bedrooms === '5+' || bedrooms >= Math.min(...beds));
                const match = (any(filters.community) || community.startsWith(filters.community)) &&
                    (any(filters.type) || type.includes(filters.type)) &&
                    (any(filters.bedrooms) || roomsMatch) &&
                    (any(filters.price) || priceMatches);
                card.hidden = !match;
                if (match) matches++;
            }

            status.hidden = false;
            status.textContent = matches === 0 ? 'No launches match these filters.' :
                `${matches} matching ${matches === 1 ? 'launch' : 'launches'}`;
            track.scrollLeft = 0;
            track.focus({ preventScroll: true });
            track.closest('section')?.scrollIntoView({ behavior: motion.matches ? 'auto' : 'smooth' });
        });
    }

    initSearch();
    initVideo();
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeaderBackground, { once: true });
    } else {
        initHeaderBackground();
    }
})();
