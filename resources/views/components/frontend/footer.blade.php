@once
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/footer.css') }}">
@endonce

<footer class="em-footer" data-em-footer>
    <div class="em-footer__hero">
        <div class="em-footer__brand">
            <a class="em-footer__logo" href="{{ Route::has('home') ? route('home') : url('/') }}"
                aria-label="Go to homepage">

            </a>
            <p class="em-footer__tagline">Built Around Life</p>
        </div>

        <div class="em-footer__actions">
            <button class="em-button em-button--light" href="{{ route('contact-us') }}" type="button"
                data-open-contact>Get in Touch</button>
            <a class="em-button em-button--outline"
                href="https://wa.me/917293100100?text={{ urlencode('Hello Sumiram Sai Realtors, I am interested in your properties.') }}"
                target="_blank" rel="noopener noreferrer">WhatsApp</a>
        </div>
    </div>

    <div class="em-footer__columns">
        <nav class="em-footer__column" aria-label="Explore">
            <h2>Explore</h2>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About Sumiram Sai Realtors</a>
            <a href="{{ route('projects') }}">Projects</a>
            <a href="{{ route('blogs') }}">Blogs</a>
            <a href="{{ route('contact-us') }}">Contact-us</a>
        </nav>

        <nav class="em-footer__column" aria-label="About">
            <h2>About</h2>
            <a href="{{ route('leadership.board') }}"> Our Teams</a>
            <a href="{{ route('emi.calculator') }}">Emi-calculator</a>
            <a href="{{ route('rera') }}">Rera</a>
            <a href="{{ route('careers') }}">Careers</a>
            <a href="#">Gallery</a>
            <a href="#">Faq</a>
        </nav>
        <nav class="em-footer__column" aria-label="About">
            <h2>Quick Links</h2>
            <a href="{{ route('terms-and-conditions') }}">Terms & Conditions</a>
            <a href="{{ route('Privacy-Policy') }}">Privacy Policy</a>
            <a href="{{ route('disclaimer') }}">Disclaimer</a>
            <a href="{{ route('rera') }}">Rera</a>
        </nav>
        <div class="em-footer__column em-footer__newsletter-column">
            <h2>Stay connected</h2>
            <p class="em-footer__newsletter-copy">Sign up for our newsletter to receive updates, launch announcements
                and release dates.</p>
            <div class="em-newsletter">
                <label class="em-sr-only" for="footer-email">
                    Email address
                </label>

                <a id="footer-email" href="mailto:info@sumiramsairealtors.com" class="em-newsletter-email">
                    Connected with Email ID
                    <span aria-hidden="true">→</span>
                </a>
            </div>
            <p class="em-newsletter__status" data-newsletter-status role="status" aria-live="polite"></p>

            <div class="em-socials" aria-label="Social media">
                <a href="https://www.facebook.com/sumiramsaireal" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a>
                <a href="https://x.com/sumiramsaireal" target="_blank" rel="noopener noreferrer" aria-label="X">𝕏</a>
                <a href="https://www.youtube.com/@sumiramsaireal" target="_blank" rel="noopener noreferrer" aria-label="YouTube">▶</a>
                <a href="https://www.instagram.com/sumiramsaireal/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">◎</a>
                <a href="#" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a>
            </div>
        </div>
    </div>

    <div class="em-footer__bottom">
        <button type="button" class="em-footer__explore" data-open-more>Explore all of <span
                aria-hidden="true">→</span></button>
        <p>© {{ date('Y') }} Sumiramsairealtors</p>
        <div class="em-footer__legal">
            <a href="{{ route('Privacy-Policy') }}">Privacy Policy</a>
            <a href="{{ route('terms-and-conditions') }}">Terms & Conditions</a>
            <a href="{{ route('disclaimer') }}">Disclaimer</a>
            <a href="{{ route('rera') }}">Rera</a>
            <button type="button" data-open-cookie>Cookie preferences</button>
        </div>
    </div>
</footer>

<nav class="em-mobile-dock" aria-label="Mobile navigation">
    <a href="{{ Route::has('home') ? route('home') : url('/') }}"><span aria-hidden="true">⌂</span>Home</a>
    <a href="{{ Route::has('projects') ? route('projects') : url('/projects') }}"><span
            aria-hidden="true">✧</span>Projects</a>
    <a href="{{ Route::has('blogs') ? route('blogs') : url('/blogs') }}"><span aria-hidden="true">⌖</span>Blogs</a>
    <button type="button" data-open-contact><span aria-hidden="true">▢</span>Enquire</button>
    <button type="button" data-open-more aria-expanded="false"><span aria-hidden="true">▦</span>More</button>
</nav>

<div class="em-overlay" data-more-panel hidden>
    <button class="em-overlay__backdrop" type="button" data-close-more aria-label="Close menu"></button>
    <section class="em-more-panel" role="dialog" aria-modal="true" aria-label="More navigation">
        <div class="em-panel-head"><span class="em-panel-logo"></span><button type="button" data-close-more
                aria-label="Close">×</button></div>
        <nav class="em-more-links" aria-label="More links">
            <a href="{{ Route::has('home') ? route('home') : url('/') }}">Home <span>↗</span></a>
            <a href="{{ route('about') }}">About Sumiram Sai Realtors <span>↗</span></a>
            <a href="{{ route('projects') }}">Projects <span>↗</span></a>
            <a href="#">Careers <span>↗</span></a>
            <a href="{{ route('blogs') }}">Blogs<span>↗</span></a>
            <a href="{{ route('contact-us') }}">Contact-us <span>↗</span></a>

        </nav>
    </section>
</div>

<div class="em-overlay" data-contact-panel hidden>
    <button class="em-overlay__backdrop" type="button" data-close-contact aria-label="Close contact dialog"></button>
    <section class="em-contact-panel" role="dialog" aria-modal="true" aria-labelledby="em-contact-title">
        <button class="em-contact-panel__close" type="button" data-close-contact aria-label="Close">×</button>
        <p class="em-eyebrow">LET'S CONNECT</p>
        <h2 id="em-contact-title">How can we help you?</h2>
        <p>Our team is ready to help you find the right property and answer your questions.</p>
        <a class="em-button em-button--dark"
            href="{{ Route::has('contact-us') ? route('contact-us') : url('/contact-us') }}">
            Visit Contact Page
        </a>

        <a class="em-contact-phone"
            href="https://wa.me/917293100100?text={{ urlencode('Hello Sumiram Sai Realtors, I am interested in your properties.') }}"
            target="_blank" rel="noopener noreferrer">
            Contact us on WhatsApp
        </a>
    </section>
</div>

<aside class="em-cookie" data-cookie-banner hidden aria-label="Cookie consent">
    <p>This website uses cookies to improve your experience. Read our <a href="{{ route('Privacy-Policy') }}">privacy
            policy</a> and <a href="http://127.0.0.1:8000/cookie-policy">cookie policy</a>.</p>
    <div><button type="button" data-cookie-accept>Accept cookies</button><a
            href="http://127.0.0.1:8000/cookie-policy">More information</a></div>
</aside>

@once
    <script src="{{ asset('assets/frontend/js/footer.js') }}" defer></script>
@endonce

<div data-testid="privacy-consent-panel-host" class="D5n7tq_privacy-panel" hidden=""></div>
<script src="{{ asset('assets/frontend/js/motion.js.download') }}"></script>
<script src="{{ asset('assets/frontend/js/custom.js') }}"></script>
<script src="{{ asset('assets/frontend/js/0gsfs8ip49bdf.js') }}"></script>
<script src="{{ asset('assets/frontend/js/0-ynasq58_8g0.js') }}"></script>
<script src="{{ asset('assets/frontend/js/1pqrv8ab6uok2.js') }}"></script>
<script src="{{ asset('assets/frontend/js/1vl22x6req42t.js') }}"></script>
<script src="{{ asset('assets/frontend/js/2nsn2slz5emql.js') }}"></script>
<script src="{{ asset('assets/frontend/js/28v3iso089_dt.js') }}"></script>
<script src="{{ asset('assets/frontend/js/0cz1d0mv5g_q7.js') }}"></script>
<script src="{{ asset('assets/frontend/js/0u89i18vs7khx.js') }}"></script>
<script src="{{ asset('assets/frontend/js/1m-djv-owcabi.js') }}"></script>
<script src="{{ asset('assets/frontend/js/2yo-4gk7x4jdi.js') }}"></script>
<script src="{{ asset('assets/frontend/js/3vdhbar19f-uy.js') }}"></script>
<script src="{{ asset('assets/frontend/js/29rcvdat4c491.js') }}"></script>
<script src="{{ asset('assets/frontend/js/40nlgwk_38-nm.js') }}"></script>
<script src="{{ asset('assets/frontend/js/turbopack-2c3mg3r-05n1w.js') }}"></script>
<script src="{{ asset('assets/frontend/js/41jypcivho0g4.js') }}"></script>
<script src="{{ asset('assets/frontend/js/0eu61do8hknyu.js') }}"></script>
<script src="{{ asset('assets/frontend/js/1kj3uqhu08gjt.js') }}"></script>
<script src="{{ asset('assets/frontend/js/1nw5y53djhxdl.js') }}"></script>
<script src="{{ asset('assets/frontend/js/3b030u2zvch_e.js') }}"></script>
<script src="{{ asset('assets/frontend/js/28s49xn9caqk_.js') }}"></script>
<script src="{{ asset('assets/frontend/js/36gb6-xubpn4g.js') }}"></script>
<script src="{{ asset('assets/frontend/js/364o_ha-1pq3q.js') }}"></script>
<script src="{{ asset('assets/frontend/js/0hk47_fli65bc.js') }}"></script>
<script src="{{ asset('assets/frontend/js/1nhm157-ns9f8.js') }}"></script>
<script src="{{ asset('assets/frontend/js/3_1n0emwl8t38.js') }}"></script>
<script src="{{ asset('assets/frontend/js/35i5yputl1187.js') }}"></script>
<script src="{{ asset('assets/frontend/js/0v98q06vbr6xl.js') }}"></script>
<script src="{{ asset('assets/frontend/js/1r8xta3a_dryf.js') }}"></script>
<script src="{{ asset('assets/frontend/js/17jgc65no27l2.js') }}"></script>
<script src="{{ asset('assets/frontend/js/41od6_bwwcn4_.js') }}"></script>
<script src="{{ asset('assets/frontend/js/0e8_i0y56g40k.js') }}"></script>
<script src="{{ asset('assets/frontend/js/1iei_y50gonif.js') }}"></script>
<script src="{{ asset('assets/frontend/js/2btlqx3g5s277.js') }}"></script>
<script src="{{ asset('assets/frontend/js/2iytam5g2m3sm.js.download') }}"></script>