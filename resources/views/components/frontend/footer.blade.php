@once
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/footer.css') }}">
@endonce

<footer class="em-footer" data-em-footer>
    <div class="em-footer__hero">
        <div class="em-footer__brand">
            <a class="em-footer__logo" href="{{ Route::has('home') ? route('home') : url('/') }}" aria-label="Go to homepage">
               
            </a>
            <p class="em-footer__tagline">Built Around Life</p>
        </div>

        <div class="em-footer__actions">
            <button class="em-button em-button--light" type="button" data-open-contact>Get in Touch</button>
            <a class="em-button em-button--outline" href="#" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        </div>
    </div>

    <div class="em-footer__columns">
        <nav class="em-footer__column" aria-label="Explore">
            <h2>Explore</h2>
            <a href="#">New launches</a>
            <a href="#">Communities</a>
            <a href="#">Delivered Projects</a>
            <a href="#">Malls</a>
            <a href="#">Hospitality</a>
            <a href="#">Entertainment</a>
            <a href="#">Leisure</a>
        </nav>

        <nav class="em-footer__column" aria-label="About">
            <h2>About</h2>
            <a href="#">Who we are</a>
            <a href="#">Sustainability</a>
            <a href="#">Investor Relations</a>
            <a href="#">Careers</a>
        </nav>

        <div class="em-footer__column em-footer__newsletter-column">
            <h2>Stay connected</h2>
            <p class="em-footer__newsletter-copy">Sign up for our newsletter to receive updates, launch announcements and release dates.</p>
            <form class="em-newsletter" action="#" method="POST" data-newsletter-form>
                @csrf
                <label class="em-sr-only" for="footer-newsletter-email">Email address</label>
                <input id="footer-newsletter-email" type="email" name="email" placeholder="Email address" autocomplete="email" required>
                <button type="submit">Subscribe <span aria-hidden="true">→</span></button>
            </form>
            <p class="em-newsletter__status" data-newsletter-status role="status" aria-live="polite"></p>

            <div class="em-socials" aria-label="Social media">
                <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a>
                <a href="#" target="_blank" rel="noopener noreferrer" aria-label="X">𝕏</a>
                <a href="#" target="_blank" rel="noopener noreferrer" aria-label="YouTube">▶</a>
                <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Instagram">◎</a>
                <a href="#" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a>
            </div>
        </div>
    </div>

    <div class="em-footer__bottom">
        <button type="button" class="em-footer__explore" data-open-more>Explore all of <span aria-hidden="true">→</span></button>
        <p>© {{ date('Y') }} Emaar Properties PJSC</p>
        <div class="em-footer__legal">
            <a href="#">Privacy Policy</a>
            <a href="#">Emaar Asset Usage Policy</a>
            <a href="#">Terms &amp; Conditions</a>
            <a href="#">Country and Language</a>
            <button type="button" data-open-cookie>Cookie preferences</button>
        </div>
    </div>
</footer>

<nav class="em-mobile-dock" aria-label="Mobile navigation">
    <a href="{{ Route::has('home') ? route('home') : url('/') }}"><span aria-hidden="true">⌂</span>Home</a>
    <a href="{{ Route::has('communities') ? route('communities') : url('/communities') }}"><span aria-hidden="true">✧</span>Launches</a>
    <a href="{{ Route::has('communities') ? route('communities') : url('/communities') }}"><span aria-hidden="true">⌖</span>Communities</a>
    <button type="button" data-open-contact><span aria-hidden="true">▢</span>Enquire</button>
    <button type="button" data-open-more aria-expanded="false"><span aria-hidden="true">▦</span>More</button>
</nav>

<div class="em-overlay" data-more-panel hidden>
    <button class="em-overlay__backdrop" type="button" data-close-more aria-label="Close menu"></button>
    <section class="em-more-panel" role="dialog" aria-modal="true" aria-label="More navigation">
        <div class="em-panel-head"><span class="em-panel-logo"></span><button type="button" data-close-more aria-label="Close">×</button></div>
        <nav class="em-more-links" aria-label="More links">
            <a href="{{ Route::has('home') ? route('home') : url('/') }}">Home <span>↗</span></a>
            <a href="{{ Route::has('communities') ? route('communities') : url('/communities') }}">Communities <span>↗</span></a>
            <a href="https://www.emaar.com/en/latest-launches">New launches <span>↗</span></a>
            <a href="https://www.emaar.com/en/about-emaar">About Sumiramsairealtors <span>↗</span></a>
            <a href="https://www.emaar.com/en/emaar-sustainability">Sustainability <span>↗</span></a>
            <a href="https://www.emaar.com/en/careers">Careers <span>↗</span></a>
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
        <a class="em-button em-button--dark" href="{{ Route::has('contact') ? route('contact') : url('/contact') }}">Visit contact page</a>
        <a class="em-contact-phone" href="#" target="_blank" rel="noopener noreferrer">Contact us on WhatsApp</a>
    </section>
</div>

<aside class="em-cookie" data-cookie-banner hidden aria-label="Cookie consent">
    <p>This website uses cookies to improve your experience. Read our <a href="https://www.emaar.com/en/privacy-policy">privacy policy</a> and <a href="https://www.emaar.com/en/cookie-policy">cookie policy</a>.</p>
    <div><button type="button" data-cookie-accept>Accept cookies</button><a href="https://www.emaar.com/en/cookie-policy">More information</a></div>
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

    
    
