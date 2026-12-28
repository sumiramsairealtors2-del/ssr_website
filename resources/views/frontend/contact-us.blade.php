@extends('layouts.frontend')

@section('title', 'About Us')

@section('content')
    <section class="about-us">
        <div class="container">
            <main data-testid="site-chrome-main" id="main-content"
                class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0"><!--$--><!--/$-->
                <div data-testid="contact-us-page" data-register="editorial" data-ab="" class="_8g7zHW_ab-root">

                    <div data-testid="help-masthead" class="_8g7zHW_ab-mast">
                        <div class="_8g7zHW_ab-wrap">
                            <div class="_8g7zHW_ab-mast__crumb">
                                <nav data-testid="help-masthead-breadcrumb" class="_8g7zHW_em-crumb"
                                    aria-label="Breadcrumb"><a data-testid="help-masthead-breadcrumb-link"
                                        href="{{ route('home') }}">Home</a><span class="_8g7zHW_em-crumb__sep"
                                        aria-hidden="true">/</span><a data-testid="help-masthead-breadcrumb-link"
                                        href="{{ route('about') }}">About Sumiramsairealtors</a><span
                                        class="_8g7zHW_em-crumb__sep" aria-hidden="true">/</span><span
                                        aria-current="page">Contact Us</span></nav>
                            </div>
                            <div class="_8g7zHW_ab-mast__grid">
                                <div class="_8g7zHW_ab-mast__rail">
                                    <p class="_8g7zHW_ab-label">Contact</p>
                                    <dl data-testid="help-masthead-facts" class="_8g7zHW_ab-mast__facts">
                                        <div data-testid="help-masthead-fact" class="_8g7zHW_ab-mast__fact">
                                            <dt>We’ll respond within 24/7 hours.</dt>
                                            <dd><a data-testid="help-masthead-fact-link" class="_8g7zHW_ab-tel"
                                                    href="tel:+91 7293100100"><bdi>+91 7293100100</bdi></a></dd>
                                        </div>
                                        <div data-testid="help-masthead-fact" class="_8g7zHW_ab-mast__fact">
                                            <dt>For Hiring Query</dt>
                                            <dd><a data-testid="help-masthead-fact-link" class="_8g7zHW_ab-tel"
                                                    href="tel:+91 9205190808"><bdi>+91 9205190808</bdi></a></dd>
                                        </div>
                                        <div data-testid="help-masthead-fact" class="_8g7zHW_ab-mast__fact">
                                            <dt>Email Us</dt>
                                            <dd><a data-testid="help-masthead-fact-link" class="_8g7zHW_ab-tel"
                                                    href="mailto:media@sumiramsairealtors.com"><bdi>media@sumiramsairealtors.com</bdi></a>
                                            </dd>
                                        </div>
                                    </dl>
                                </div>
                                <div class="_8g7zHW_ab-mast__body">
                                    <h1 data-testid="help-masthead-title" class="_8g7zHW_ab-h1 ">Contact Us</h1>
                                    <p data-testid="help-masthead-lede" class="_8g7zHW_ab-lede ">Speak to our team or send
                                        us an
                                        enquiry. Our contact details and office locations are listed below.</p>
                                    <div data-testid="help-masthead-actions" class="_8g7zHW_ab-mast__acts "><a
                                            data-testid="help-masthead-action" class="_8g7zHW_em-btn"
                                            href="tel:+91 7293100100">Call
                                            us</a><a data-testid="help-masthead-action" class="_8g7zHW_em-btn-o"
                                            href="{{ route('contact-us') }}#enquire">Send an enquiry</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="_8g7zHW_ab-wrap">
                        <div class="_8g7zHW_ab-spine _8g7zHW_ab-band">
                            <nav data-testid="page-index" class="_8g7zHW_ab-index" data-ab-index=""
                                aria-label="On this page">
                                <div data-testid="page-index-list" class="_8g7zHW_ab-index__list"><a
                                        data-testid="page-index-link" class="_8g7zHW_ab-index__link"
                                        href="{{ route('contact-us') }}#now" aria-current="true"><span
                                            class="_8g7zHW_ab-index__n">01</span><span class="_8g7zHW_ab-index__t">Contact
                                            options</span></a><a data-testid="page-index-link"
                                        class="_8g7zHW_ab-index__link" href="{{ route('contact-us') }}#enquire"><span
                                            class="_8g7zHW_ab-index__n">02</span><span class="_8g7zHW_ab-index__t">Send an
                                            enquiry</span></a><a data-testid="page-index-link"
                                        class="_8g7zHW_ab-index__link" href="{{ route('contact-us') }}#Our Location"><span
                                            class="_8g7zHW_ab-index__n">03</span><span
                                            class="_8g7zHW_ab-index__t">Our Location</span></a></div>
                            </nav>
                            <div data-testid="contact-us-section-list" class="_8g7zHW_ab-spine__body">
                                <section data-testid="contact-us-section" class="_8g7zHW_ab-sec _8g7zHW_ab-sec--open"
                                    id="now">
                                    <div data-testid="help-section-head" class="_8g7zHW_ab-sec__head is-in is-done"
                                        data-em-reveal="">
                                        <p class="_8g7zHW_ab-label">01. Contact options</p>
                                        <h2 class="_8g7zHW_ab-h2">How to reach us</h2>
                                        <div class="_8g7zHW_ab-prose">
                                            <p>Call us, message us on WhatsApp or use the enquiry form below.</p>
                                        </div>
                                    </div>
                                    <div data-testid="contact-us-routes" class="_8g7zHW_ab-routes" data-em-stagger=""><a
                                            data-testid="contact-us-route-item" class="_8g7zHW_ab-route is-in is-done"
                                            href="tel:+91 7293100100" data-em-reveal="" style="--i: 0;"><span
                                                class="_8g7zHW_ab-route__i" aria-hidden="true"><svg viewBox="0 0 24 24"
                                                    fill="none">
                                                    <path
                                                        d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 6.5 6.5L17 13l4 1.5v3a2.5 2.5 0 0 1-2.8 2.5C10.6 19.3 4.7 13.4 4 5.8A2.5 2.5 0 0 1 6.5 3Z"
                                                        stroke="currentColor" stroke-width="1.5" stroke-linejoin="round">
                                                    </path>
                                                </svg></span>
                                            <p class="_8g7zHW_ab-route__k">Toll free with Us</p>
                                            <p class="_8g7zHW_ab-route__v"><bdi>+91 7293100100</bdi></p>
                                            <p class="_8g7zHW_ab-route__m">Available 24 hours a day, seven days a week.</p>
                                        </a><a data-testid="contact-us-route-item" class="_8g7zHW_ab-route is-in is-done"
                                            href="tel:+91 9205190808" data-em-reveal="" style="--i: 1;"><span
                                                class="_8g7zHW_ab-route__i" aria-hidden="true"><svg viewBox="0 0 24 24"
                                                    fill="none">
                                                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5">
                                                    </circle>
                                                    <path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18Z"
                                                        stroke="currentColor" stroke-width="1.5"></path>
                                                </svg></span>
                                            <p class="_8g7zHW_ab-route__k">For Hiring Query</p>
                                            <p class="_8g7zHW_ab-route__v"><bdi>+91 9205190808</bdi></p>
                                        </a><a data-testid="contact-us-route-item" class="_8g7zHW_ab-route is-in is-done"
                                            href="https://wa.me/917293100100?text={{ urlencode('Hello Sumiram Sai Realtors, I am interested in your properties.') }}"
                                            data-em-reveal="" " target=" _blank" rel="noopener noreferrer" data-em-reveal=""
                                            style="--i: 2;"><span class="_8g7zHW_ab-route__i" aria-hidden="true"><svg
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path d="M4 20l1.3-4A8 8 0 1 1 8 18.7L4 20Z" stroke="currentColor"
                                                        stroke-width="1.5" stroke-linejoin="round"></path>
                                                </svg></span>
                                            <p class="_8g7zHW_ab-route__k">WhatsApp</p>
                                            <p class="_8g7zHW_ab-route__v"><bdi>+91 7293100100</bdi></p>
                                        </a><a data-testid="contact-us-route-item" class="_8g7zHW_ab-route is-in is-done"
                                            href="{{ route('contact-us') }}#enquire" data-em-reveal="" style="--i: 3;"><span
                                                class="_8g7zHW_ab-route__i" aria-hidden="true"><svg viewBox="0 0 24 24"
                                                    fill="none">
                                                    <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor"
                                                        stroke-width="1.5"></rect>
                                                    <path d="m3.5 6.5 8.5 6 8.5-6" stroke="currentColor" stroke-width="1.5">
                                                    </path>
                                                </svg></span>
                                            <p class="_8g7zHW_ab-route__k">Enquiry form</p>
                                            <p class="_8g7zHW_ab-route__v"><bdi>Send an enquiry</bdi></p>
                                        </a><a data-testid="contact-us-route-item" class="_8g7zHW_ab-route is-in is-done"
                                            href="https://www.google.com/maps/place/Sumiram+Sai+Realtors/@28.616771,77.3894536,17z/data=!3m1!4b1!4m6!3m5!1s0x390cef3d77bad53f:0x1388872fd4038550!8m2!3d28.616771!4d77.3894536!16s%2Fg%2F11p12mtnhn?entry=ttu&g_ep=EgoyMDI2MTIxNi4wIKXMDSoASAFQAw%3D%3D"
                                            target="_blank" rel="noopener noreferrer" data-em-reveal="" style="--i: 3;">

                                            <span class="_8g7zHW_ab-route__i" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none">
                                                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"
                                                        stroke="currentColor" stroke-width="1.5" />
                                                    <circle cx="12" cy="10" r="2.5" stroke="currentColor"
                                                        stroke-width="1.5" />
                                                </svg>
                                            </span>

                                            <p class="_8g7zHW_ab-route__k">Our Address</p>

                                            <p class="_8g7zHW_ab-route__v">
                                                <bdi>Sumiram Sai Realtors

                                                    G192 Sector 63 Noida Uttar Pradesh 201301.</bdi>
                                            </p>
                                        </a></div>
                                </section>
                                <section data-testid="contact-us-section" class="_8g7zHW_ab-sec" id="enquire">
                                    <div data-testid="help-section-head" class="_8g7zHW_ab-sec__head is-in is-done"
                                        data-em-reveal="">
                                        <p class="_8g7zHW_ab-label">02. Send an enquiry</p>
                                        <h2 class="_8g7zHW_ab-h2">Tell us what you need</h2>
                                        <div class="_8g7zHW_ab-prose">
                                            <p>Fields marked with an asterisk are required.</p>
                                        </div>
                                    </div>
                                    <form data-testid="contact-us-form"
                                        class="_8g7zHW_ab-form _8g7zHW_ab-form--2 is-in is-done" novalidate=""
                                        data-em-reveal="">
                                        <div class="_8g7zHW_ab-f"><label class="_8g7zHW_ab-f__l" for="q-name">Full name
                                                <span class="_8g7zHW_req" aria-hidden="true">*</span></label><input
                                                data-testid="contact-us-form-name-input" class="_8g7zHW_ab-f__c" id="q-name"
                                                autocomplete="name" required="" aria-describedby="q-name-e" type="text"
                                                name="name" fdprocessedid="j9osd">
                                            <p data-testid="contact-us-form-field-error" class="_8g7zHW_ab-f__e"
                                                id="q-name-e">
                                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                    <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.4">
                                                    </circle>
                                                    <path d="M8 4.5v4.2M8 11.2v.6" stroke="currentColor" stroke-width="1.4"
                                                        stroke-linecap="round"></path>
                                                </svg><span>Please enter your name.</span>
                                            </p>
                                        </div>
                                        <div class="_8g7zHW_ab-f"><label class="_8g7zHW_ab-f__l" for="q-email">Email <span
                                                    class="_8g7zHW_req" aria-hidden="true">*</span></label><input
                                                data-testid="contact-us-form-email-input" class="_8g7zHW_ab-f__c"
                                                id="q-email" autocomplete="email" required="" aria-describedby="q-email-e"
                                                type="email" name="email" fdprocessedid="b4nzxm">
                                            <p data-testid="contact-us-form-field-error" class="_8g7zHW_ab-f__e"
                                                id="q-email-e">
                                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                    <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.4">
                                                    </circle>
                                                    <path d="M8 4.5v4.2M8 11.2v.6" stroke="currentColor" stroke-width="1.4"
                                                        stroke-linecap="round"></path>
                                                </svg><span>Please enter a valid email address.</span>
                                            </p>
                                        </div>
                                        <div class="_8g7zHW_ab-f"><label class="_8g7zHW_ab-f__l" for="q-phone">Phone <span
                                                    class="_8g7zHW_req" aria-hidden="true">*</span></label>
                                            <div class="flex gap-2">
                                                <div data-testid="contact-us-form-country-select"
                                                    class="MfxUuG_sel flex shrink-0" data-open="false"><button
                                                        data-testid="country-select-trigger" type="button"
                                                        class="MfxUuG_sel__btn _8g7zHW_ab-f__c h-full"
                                                        aria-haspopup="listbox" aria-expanded="false"
                                                        aria-label="Country dialling code" fdprocessedid="3nh2y9"><span
                                                            class="MfxUuG_sel__flag" aria-hidden="true">IN</span><span
                                                            class="MfxUuG_sel__val"><bdi dir="ltr">+91</bdi></span><svg
                                                            class="MfxUuG_sel__cav" viewBox="0 0 10 6" aria-hidden="true">
                                                            <path d="M1 1l4 4 4-4" fill="none" stroke="currentColor"
                                                                stroke-width="1.3"></path>
                                                        </svg></button>
                                                    <div data-testid="country-select-panel" class="MfxUuG_sel__panel "
                                                        hidden="">
                                                        <div class="MfxUuG_sel__search"><svg viewBox="0 0 16 16"
                                                                aria-hidden="true">
                                                                <circle cx="7" cy="7" r="5.2" fill="none"
                                                                    stroke="currentColor" stroke-width="1.3"></circle>
                                                                <path d="M10.8 10.8L15 15" fill="none" stroke="currentColor"
                                                                    stroke-width="1.3"></path>
                                                            </svg><input data-testid="country-select-search-input"
                                                                role="combobox" aria-expanded="true"
                                                                aria-controls="_r_2_-list" aria-autocomplete="list"
                                                                aria-label="Search country dialling codes"
                                                                autocomplete="off" placeholder="Country or code" type="text"
                                                                value=""></div>
                                                        <ul data-testid="country-select-list" id="_r_2_-list"
                                                            class="MfxUuG_sel__list" role="listbox"
                                                            aria-label="Country dialling code"></ul>
                                                    </div>
                                                </div><input data-testid="contact-us-form-phone-input"
                                                    class="_8g7zHW_ab-f__c" id="q-phone" autocomplete="tel-national"
                                                    required="" aria-describedby="q-phone-h q-phone-e" type="tel"
                                                    name="phone" fdprocessedid="mhd9bp">
                                            </div>
                                            <p class="_8g7zHW_ab-f__h" id="q-phone-h">Include your country code so we can
                                                call
                                                you back.</p>
                                            <p data-testid="contact-us-form-field-error" class="_8g7zHW_ab-f__e"
                                                id="q-phone-e">
                                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                    <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.4">
                                                    </circle>
                                                    <path d="M8 4.5v4.2M8 11.2v.6" stroke="currentColor" stroke-width="1.4"
                                                        stroke-linecap="round"></path>
                                                </svg><span>Please include your country code, for example +971 50 123
                                                    4567.</span>
                                            </p>
                                        </div>
                                        <div class="_8g7zHW_ab-f"><label class="_8g7zHW_ab-f__l" for="q-topic">What can we
                                                help
                                                you with? <span class="_8g7zHW_req"
                                                    aria-hidden="true">*</span></label><select
                                                data-testid="contact-us-form-topic-select" class="_8g7zHW_ab-f__c"
                                                id="q-topic" required="" aria-describedby="q-topic-e" name="topic"
                                                fdprocessedid="m62ltj">
                                                <option value="">Please select</option>
                                                <option value="customer-happiness">Customer Happiness Center</option>
                                                <option value="customer-feedbacks">Customer Feedbacks / Complaints</option>
                                                <option value="community-management">Community Management Requests</option>
                                                <option value="investor-enquiries">Investor Enquiries</option>
                                                <option value="job-opportunities">Job Opportunities</option>
                                                <option value="lease-commercial">Lease A Commercial Space</option>
                                                <option value="lease-retail">Lease A Retail Space</option>
                                                <option value="purchase-property">Purchase A Property</option>
                                                <option value="register-alerts">Register For Email Alerts</option>
                                                <option value="supplier-registration">Supplier Pre-Registration</option>
                                            </select>
                                            <p data-testid="contact-us-form-field-error" class="_8g7zHW_ab-f__e"
                                                id="q-topic-e">
                                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                    <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.4">
                                                    </circle>
                                                    <path d="M8 4.5v4.2M8 11.2v.6" stroke="currentColor" stroke-width="1.4"
                                                        stroke-linecap="round"></path>
                                                </svg><span>Please choose a subject.</span>
                                            </p>
                                        </div>
                                        <div class="_8g7zHW_ab-f _8g7zHW_ab-f--full"><label class="_8g7zHW_ab-f__l"
                                                for="q-msg">Your message <span class="_8g7zHW_req"
                                                    aria-hidden="true">*</span></label><textarea
                                                data-testid="contact-us-form-message-input" class="_8g7zHW_ab-f__c"
                                                id="q-msg" rows="6" required="" aria-describedby="q-msg-e"
                                                name="message"></textarea>
                                            <p data-testid="contact-us-form-field-error" class="_8g7zHW_ab-f__e"
                                                id="q-msg-e">
                                                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                    <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.4">
                                                    </circle>
                                                    <path d="M8 4.5v4.2M8 11.2v.6" stroke="currentColor" stroke-width="1.4"
                                                        stroke-linecap="round"></path>
                                                </svg><span>Please tell us how we can help.</span>
                                            </p>
                                        </div>
                                        <div class="_8g7zHW_ab-f _8g7zHW_ab-f--full"><label class="_8g7zHW_ab-check"><input
                                                    data-testid="contact-us-form-consent-checkbox" required=""
                                                    type="checkbox" name="consent"><span>I agree that Sumiramsairealtors may
                                                    contact me
                                                    about this enquiry,
                                                    and I have read the <a href="{{ route('Privacy-Policy') }}">Privacy
                                                        Policy</a>.
                                                    <span class="_8g7zHW_req" aria-hidden="true">*</span></span></label>
                                            <p data-testid="contact-us-form-field-error" class="_8g7zHW_ab-f__e"
                                                id="q-consent-e"><svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                                    <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.4">
                                                    </circle>
                                                    <path d="M8 4.5v4.2M8 11.2v.6" stroke="currentColor" stroke-width="1.4"
                                                        stroke-linecap="round"></path>
                                                </svg><span>Please agree before sending.</span></p>
                                        </div>
                                        <div class="_8g7zHW_ab-form__foot _8g7zHW_ab-f--full"><button
                                                data-testid="contact-us-form-submit" class="_8g7zHW_em-btn" type="submit"
                                                fdprocessedid="f7a1y9">Send enquiry</button><br />
                                            <p class="_8g7zHW_ab-fine">Sumiramsairealtors will never ask you to transfer
                                                money to an
                                                individual’s personal account. <BR /><a
                                                    href="{{ route('terms-and-conditions') }}">Terms & Conditions</a>.
                                            </p>
                                        </div>
                                    </form>

                                </section>
                                <section data-testid="contact-us-section" class="_8g7zHW_ab-sec" id="Our Location">

                                    <div data-testid="help-section-head" class="_8g7zHW_ab-sec__head is-in is-done"
                                        data-em-reveal="">
                                        <p class="_8g7zHW_ab-label">03. Our Location</p>
                                        <h2 class="_8g7zHW_ab-h2">Tell us what you need</h2>
                                        <div class="_8g7zHW_ab-prose">
                                            <p>Visit Sumiram Sai Realtors and connect with our team for trusted real estate
                                                guidance and personalized assistance.</p>
                                        </div>
                                    </div>
                                    <!-- Google Maps Section -->
                                    <div class="_8g7zHW_ab-f _8g7zHW_ab-f--full">

                                       

                                        <div class="contact-map">
                                            <iframe
                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.433366902041!2d77.3894536!3d28.616771000000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cef3d77bad53f%3A0x1388872fd4038550!2sSumiram%20Sai%20Realtors!5e0!3m2!1sen!2sin!4v1798457916349!5m2!1sen!2sin"
                                                width="1020" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                                referrerolicy="strict-origin-when-cross-origin"></iframe>
                                        </div>

                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </section>
@endsection