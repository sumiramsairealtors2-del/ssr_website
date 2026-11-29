@extends('layouts.frontend')

@section('title', 'Projects')
@section('content')
<section class="projects">
    <div class="container">
        <main data-testid="site-chrome-main" id="main-content"
            class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0">
            <div data-testid="latest-launches-page" class="CRT_CW_em-main"
                style="margin-top: calc(-1 * var(--em-header-clearance));">

                <div data-testid="latest-launches-mast" class="CRT_CW_em-wrap CRT_CW_em-top CRT_CW_ll-mast">
                    <nav data-testid="latest-launches-breadcrumb" class="CRT_CW_em-crumb em-in-1" aria-label="Breadcrumb"><a
                            data-testid="latest-launches-breadcrumb-home-link" href="{{ route('home') }}"><span aria-hidden="true"
                                class="inline-block rtl:-scale-x-100">←</span> Home</a><span class="CRT_CW_em-crumb__sep"
                            aria-hidden="true">/</span><span aria-current="page">Latest Launches</span></nav>
                    <p class="CRT_CW_em-eyebrow"><span class="CRT_CW_em-eyebrow__t">Latest launches</span><span
                            class="CRT_CW_em-eyebrow__rule" aria-hidden="true"></span></p>
                    <h1 data-testid="latest-launches-title" class="CRT_CW_em-h1 em-in-2">Latest Projects</h1>
                    <div class="CRT_CW_ll-mast__grid em-in-3">
                        <div data-testid="folding-lede" class="CRT_CW_ll-mast__lede CRT_CW_ll-lede " data-ll-lede="">
                            <div data-testid="folding-lede-body" class="CRT_CW_ll-lede__body" id="_r_3_">
                                <p>Discover Emaar’s latest property launches in Dubai, where innovative design, world-class amenities, and
                                    prime locations set new standards for modern living. As a trusted leader in real estate, Emaar continues
                                    to deliver high-quality developments that offer both an exceptional lifestyle and strong investment
                                    potential.</p>
                                <p>Each new home is thoughtfully designed, featuring contemporary architecture, elegant interiors, and
                                    premium elements. Residents can enjoy exclusive amenities, including lush landscaped parks, serene
                                    waterfront enclaves, and vibrant community spaces tailored for relaxation and social engagement.
                                    Strategically located in some of Dubai’s most desirable neighbourhoods, these developments provide easy
                                    access to business hubs, leisure attractions, and essential infrastructure.</p>
                                <p>With a legacy of shaping iconic communities, Emaar remains committed to delivering exceptional quality
                                    and timeless design. Explore our latest projects.</p>
                            </div><button data-testid="folding-lede-toggle" type="button" class="CRT_CW_ll-lede__more"
                                aria-expanded="false" aria-controls="_r_3_" data-ll-lede-toggle="" fdprocessedid="e70ooq"><span
                                    class="CRT_CW_ll-lede__more-l">Read more</span><svg class="CRT_CW_ll-lede__cav" viewBox="0 0 10 6"
                                    aria-hidden="true">
                                    <path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.3"></path>
                                </svg></button>
                        </div>
                        <div>
                            <dl data-testid="latest-launches-ledger" class="CRT_CW_ll-ledger">
                                <div data-testid="latest-launches-ledger-item">
                                    <dt class="CRT_CW_em-vh">Newly launched</dt>
                                    <dd class="CRT_CW_ll-ledger__v">14</dd>
                                    <dd class="CRT_CW_ll-ledger__k" aria-hidden="true">Newly launched</dd>
                                </div>
                                <div data-testid="latest-launches-ledger-item">
                                    <dt class="CRT_CW_em-vh">Releases with units available</dt>
                                    <dd class="CRT_CW_ll-ledger__v">62</dd>
                                    <dd class="CRT_CW_ll-ledger__k" aria-hidden="true">Releases with units available</dd>
                                </div>
                                <div data-testid="latest-launches-ledger-item">
                                    <dt class="CRT_CW_em-vh">Units available now</dt>
                                    <dd class="CRT_CW_ll-ledger__v">473</dd>
                                    <dd class="CRT_CW_ll-ledger__k" aria-hidden="true">Units available now</dd>
                                </div>
                                <div data-testid="latest-launches-ledger-item">
                                    <dt class="CRT_CW_em-vh">Communities represented</dt>
                                    <dd class="CRT_CW_ll-ledger__v">13</dd>
                                    <dd class="CRT_CW_ll-ledger__k" aria-hidden="true">Communities represented</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="CRT_CW_em-wrap CRT_CW_ll-views">
                    <div data-testid="latest-launches-tabs" class="CRT_CW_ll-seg" role="tablist" aria-label="Browse latest launches"
                        data-ll-tabs=""><button data-testid="latest-launches-tab" type="button" class="CRT_CW_ll-seg__b" role="tab"
                            id="llt-communities" aria-controls="llp-communities" aria-selected="true" tabindex="0"
                            data-ll-tab="communities" fdprocessedid="qslgyf">Communities<span
                                class="CRT_CW_ll-seg__n">12</span></button><button data-testid="latest-launches-tab" type="button"
                            class="CRT_CW_ll-seg__b" role="tab" id="llt-newly" aria-controls="llp-newly" aria-selected="false"
                            tabindex="-1" data-ll-tab="newly">Newly Launched<span class="CRT_CW_ll-seg__n">14</span></button><button
                            data-testid="latest-launches-tab" type="button" class="CRT_CW_ll-seg__b" role="tab" id="llt-available"
                            aria-controls="llp-available" aria-selected="false" tabindex="-1" data-ll-tab="available">Now Available<span
                                class="CRT_CW_ll-seg__n">62</span></button></div>
                </div>
                <div class="CRT_CW_em-wrap" id="ll-panels">
                    <section data-testid="latest-launches-panel" class="CRT_CW_ll-panel" role="tabpanel" id="llp-communities"
                        aria-labelledby="llt-communities" data-ll-panel="communities">
                        <h2 class="CRT_CW_em-vh">Communities</h2>
                        <div data-testid="latest-launches-community-list"
                            class="CRT_CW_ll-results CRT_CW_em-grid CRT_CW_em-grid--cards" data-em-stagger="">
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 0;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="Expo Living" loading="lazy" decoding="async"
                                        data-nimg="fill" class="object-cover" sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_a349833839.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/02_Page_top_banner_2880x900px_a349833839.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/expo-living">Expo Living</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_4_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Inspired by the legacy of Expo 2020
                                            Dubai, Expo Living embraces innovation, connectivity, and a vision for sustainable urban growth.</p>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="2zmtkq">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/expo-living">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 1;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="Address Al Marjan Island in Ras Al Khaimah"
                                        loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                        sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_d1c15cf948.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/02_Page_top_banner_2880x900px_d1c15cf948.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/address-al-marjan-island-ras-al-khaimah">Address Al
                                            Marjan Island in Ras Al Khaimah</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_5_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">The signature hospitality of Address
                                            Hotels + Resorts finds a new home on Al Marjan Island, offering beachfront living surrounded by the
                                            natural beauty of the Arabian Gulf.</p><button data-testid="latest-launches-card-meta-toggle"
                                            type="button" class="CRT_CW_ll-meta__more" aria-expanded="false" aria-controls="_r_5_"
                                            fdprocessedid="fvxxyh">See more</button>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="tvnnzg">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/address-al-marjan-island-ras-al-khaimah">Explore</a>
                                    </div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 2;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="Emaar Beachfront" loading="lazy"
                                        decoding="async" data-nimg="fill" class="object-cover"
                                        sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_15c3b71806.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/02_Page_top_banner_2880x900px_15c3b71806.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/emaar-beachfront">Emaar Beachfront</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_6_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Framed by the Arabian Gulf and Dubai's
                                            most iconic landmarks, Emaar Beachfront delivers an exclusive island lifestyle with direct beach
                                            access and panoramic sea views.</p><button data-testid="latest-launches-card-meta-toggle"
                                            type="button" class="CRT_CW_ll-meta__more" aria-expanded="false" aria-controls="_r_6_"
                                            fdprocessedid="1nti4">See more</button>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="k0dyer">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/emaar-beachfront">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 3;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="The Valley" loading="lazy" decoding="async"
                                        data-nimg="fill" class="object-cover" sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_b26530c7b5.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/02_Page_top_banner_2880x900px_b26530c7b5.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/the-valley">The Valley</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_7_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Life moves at a more relaxed pace in The
                                            Valley, a family-focused community shaped by green spaces, vibrant neighbourhood amenities, and a
                                            strong sense of belonging.</p><button data-testid="latest-launches-card-meta-toggle" type="button"
                                            class="CRT_CW_ll-meta__more" aria-expanded="false" aria-controls="_r_7_" fdprocessedid="co7k6">See
                                            more</button>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="j5r7k6">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/the-valley">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 4;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="Rashid Yachts &amp; Marina" loading="lazy"
                                        decoding="async" data-nimg="fill" class="object-cover"
                                        sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_37f82542e8.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/02_Page_top_banner_2880x900px_37f82542e8.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/rashid-yachts-marina">Rashid Yachts &amp; Marina</a>
                                    </h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_8_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Life at Rashid Yachts &amp; Marina
                                            unfolds along a vibrant waterfront, shaped by luxury residences, exceptional berthing facilities,
                                            and a cosmopolitan coastal atmosphere.</p><button data-testid="latest-launches-card-meta-toggle"
                                            type="button" class="CRT_CW_ll-meta__more" aria-expanded="false" aria-controls="_r_8_"
                                            fdprocessedid="l8omc">See more</button>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="89njv">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/rashid-yachts-marina">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 5;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="Grand Polo Club &amp; Resort" loading="lazy"
                                        decoding="async" data-nimg="fill" class="object-cover"
                                        sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FGrand_Polo_desktop_558cf438c6.webp&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/Grand_Polo_desktop_558cf438c6.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/grand-polo-club-and-resort">Grand Polo Club &amp;
                                            Resort</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_9_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">An opulent equestrian lifestyle defined
                                            by elegance, architectural excellence, and panoramic views across lush green surroundings.</p>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="cqwjga">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/grand-polo-club-and-resort">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 6;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="The Oasis By Emaar" loading="lazy"
                                        decoding="async" data-nimg="fill" class="object-cover"
                                        sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_83eec51b1f.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/02_Page_top_banner_2880x900px_83eec51b1f.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/the-oasis">The Oasis By Emaar</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_a_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Shimmering waterways flow throughout The
                                            Oasis by Emaar, creating a private retreat characterised by grand residences and resort-style
                                            living.</p>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="b28rwl">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/the-oasis">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 7;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="Emaar South" loading="lazy" decoding="async"
                                        data-nimg="fill" class="object-cover" sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_dabba26d21.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/02_Page_top_banner_2880x900px_dabba26d21.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/emaar-south">Emaar South</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_b_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">A championship golf course forms the
                                            heart of Emaar South, a dynamic community connected to key business hubs and Dubai's future growth
                                            corridor.</p>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="93qls8">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/emaar-south">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 8;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="The Heights Country Club and Wellness"
                                        loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                        sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FThe-Heights-desktop.webp&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/The-Heights-desktop.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/the-heights-country-club-wellness">The Heights
                                            Country Club and Wellness</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_c_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Open landscapes and wellness-focused
                                            amenities set the tone for a balanced lifestyle at The Heights Country Club &amp; Wellness.</p>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="6xo11g">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/the-heights-country-club-wellness">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 9;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="Dubai Hills Estate" loading="lazy"
                                        decoding="async" data-nimg="fill" class="object-cover"
                                        sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F02_Page_top_banner_2880x900px_0bb9a0d376.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/02_Page_top_banner_2880x900px_0bb9a0d376.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/dubai-hills-estate">Dubai Hills Estate</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_d_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Centred around an 18-hole championship
                                            golf course, Dubai Hills Estate combines expansive green spaces with exceptional homes and lifestyle
                                            amenities.</p>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="j8st9b">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/dubai-hills-estate">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 10;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="Dubai Creek Harbour" loading="lazy"
                                        decoding="async" data-nimg="fill" class="object-cover"
                                        sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F02-Page-top-banner---2880x900px.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/02-Page-top-banner---2880x900px.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/dubai-creek-harbour">Dubai Creek Harbour</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_e_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Dubai Creek Harbour reimagines waterfront
                                            living through bold architecture, cultural attractions, and sweeping views of Dubai's skyline.</p>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="hbsw2a">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/dubai-creek-harbour">Explore</a></div>
                                </div>
                            </article>
                            <article data-testid="latest-launches-community-card" class="CRT_CW_em-card is-in is-done"
                                data-em-reveal="card" style="--i: 11;">
                                <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10"><img alt="Downtown Dubai" loading="lazy"
                                        decoding="async" data-nimg="fill" class="object-cover"
                                        sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=2560&amp;q=75 2560w"
                                        src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/downtown_desktop_bc9a2f8d92.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                                <div class="CRT_CW_em-card__body CRT_CW_ll-comm__body">
                                    <p class="CRT_CW_em-card__kicker">Community</p>
                                    <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-community-card-title-link"
                                            href="https://www.emaar.com/en/our-communities/downtown-dubai">Downtown Dubai</a></h3>
                                    <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                        <p id="_r_f_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Few places capture the spirit of Dubai
                                            quite like Downtown Dubai, home to world-famous landmarks, luxury residences, and a vibrant urban
                                            lifestyle.</p>
                                    </div>
                                    <div class="CRT_CW_ll-comm__acts"><button data-testid="latest-launches-community-card-enquire"
                                            type="button" class="CRT_CW_em-btn" fdprocessedid="pvmq7b">Register Interest</button><a
                                            data-testid="latest-launches-community-card-explore" class="CRT_CW_em-btn-o"
                                            href="https://www.emaar.com/en/our-communities/downtown-dubai">Explore</a></div>
                                </div>
                            </article>
                        </div>
                    </section>
                    <section data-testid="latest-launches-panel" class="CRT_CW_ll-panel" role="tabpanel" id="llp-newly"
                        aria-labelledby="llt-newly" data-ll-panel="newly" hidden="">
                        <h2 class="CRT_CW_em-vh">Newly launched</h2>
                        <div class="CRT_CW_ll-bar"><button data-testid="latest-launches-filter-trigger" type="button"
                                class="CRT_CW_em-btn-h CRT_CW_ll-bar__trigger" data-ll-sheet-open="">Filter<span class="CRT_CW_ll-trig__n"
                                    data-ll-trig-n="" hidden="">1</span></button>
                            <div class="CRT_CW_ll-bar__desk"><span class="CRT_CW_ll-bar__label">Community</span>
                                <div data-testid="latest-launches-chips" class="CRT_CW_ll-chips" role="group"
                                    aria-label="Filter by community"><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="all" aria-pressed="true">All<span
                                            class="CRT_CW_ll-chip__n">14</span></button><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="Emaar South" aria-pressed="false">Emaar South<span
                                            class="CRT_CW_ll-chip__n">5</span></button><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="Dubai Creek Harbour" aria-pressed="false">Dubai Creek
                                        Harbour<span class="CRT_CW_ll-chip__n">3</span></button><button data-testid="latest-launches-chip"
                                        type="button" class="CRT_CW_ll-chip" data-ll-chip="The Heights Country Club and Wellness"
                                        aria-pressed="false">The Heights Country Club and Wellness<span
                                            class="CRT_CW_ll-chip__n">3</span></button><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="Dubai Hills Estate" aria-pressed="false">Dubai Hills Estate<span
                                            class="CRT_CW_ll-chip__n">1</span></button><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="Expo Living" aria-pressed="false">Expo Living<span
                                            class="CRT_CW_ll-chip__n">1</span></button><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="Rashid Yachts &amp; Marina" aria-pressed="false">Rashid Yachts
                                        &amp; Marina<span class="CRT_CW_ll-chip__n">1</span></button></div>
                            </div>
                            <div class="CRT_CW_ll-bar__meta"><button data-testid="latest-launches-filter-reset" type="button"
                                    class="CRT_CW_ll-reset" data-ll-reset="" hidden="">Reset</button><span class="CRT_CW_ll-bar__spacer"
                                    aria-hidden="true"></span></div>
                        </div>
                        <div class="CRT_CW_ll-results" data-ll-grid="">
                            <div data-testid="latest-launches-project-list" class="CRT_CW_em-grid CRT_CW_em-grid--cards"
                                data-em-stagger="" data-ll-cards="">
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 0;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Valia" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fvalia-desk.webp&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/valia-desk.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Dubai Creek Harbour</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/valia-at-dubai-creek-harbour?from=launches">Valia</a>
                                        </h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_g_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Valia stands as a sophisticated
                                                landmark of contemporary living, a high-rise retreat rising elegantly from a vibrant mixed-use
                                                podium in Dubai Creek Harbour.</p>
                                        </div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/valia-at-dubai-creek-harbour?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 1;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Golf Trails at Emaar South" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-golf-trails-at-emaar-south.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/golf-trails-at-emaar-south?from=launches">Golf
                                                Trails</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_h_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Welcome to Golf Trails, a collection of
                                                charming midrise residences in Emaar South, offering breathtaking views of the lush green hills of
                                                the Emaar South Golf Course.</p>
                                        </div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 1.91M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/golf-trails-at-emaar-south?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 2;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Golf Fields" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_3_4a3d2ccc70_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/HERO_1620_X832_3_4a3d2ccc70_prod.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/golf-fields-at-emaar-south?from=launches">Golf
                                                Fields</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_i_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">A modern sanctuary where nature meets
                                                architectural brilliance. Surrounded by lush greenery, serene golf landscapes, and iconic design,
                                                every facet of life is…</p>
                                        </div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/golf-fields-at-emaar-south?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 3;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Golf Vale" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-golf-vale-at-emaar-south.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/golf-vale-at-emaar-south?from=launches">Golf Vale</a>
                                        </h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_j_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">A modern sanctuary where nature meets
                                                architectural brilliance. Surrounded by lush greenery, serene golf landscapes, and iconic design,
                                                every facet of life is…</p>
                                        </div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 3.15M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/golf-vale-at-emaar-south?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 4;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Fior 1" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FHERO_1620_X832_1_6_a204b11248_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/HERO_1620_X832_1_6_a204b11248_prod.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Rashid Yachts &amp; Marina</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/fior-1-at-rashid-yachts-and-marina?from=launches">Fior
                                                1</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_k_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Tucked along the pristine waters of
                                                Rashid Yachts &amp; Marina, Fior 1 unveils a new era of waterfront opulence and exclusivity.</p>
                                        </div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/fior-1-at-rashid-yachts-and-marina?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 5;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Terra Woods" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-terra-woods-at-expo-living.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Expo Living</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/terra-woods-at-expo-living?from=launches">Terra
                                                Woods</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_l_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Terra Woods is designed for shared
                                                community living. A place where your homes open into parks and green pathways, and spaces that
                                                encourage connection.</p>
                                        </div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 1.60M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/terra-woods-at-expo-living?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 6;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Serro 2" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-serro-2-at-the-heights-country-club-and-wellness.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">The Heights Country Club and Wellness</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/serro-2-at-the-heights-country-club-and-wellness?from=launches">Serro
                                                2</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_m_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Serro 2 redefines contemporary living
                                                through a lens of well-being and flow. Open landscapes replace boundaries, walkable paths replace
                                                routine, and outdoor wellness…</p>
                                        </div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/serro-2-at-the-heights-country-club-and-wellness?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 7;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Serro" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-serro-at-the-heights-country-club-and-wellness.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">The Heights Country Club and Wellness</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/serro-at-the-heights-country-club-and-wellness?from=launches">Serro</a>
                                        </h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_n_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">At Serro, wellness is part of everyday
                                                life. Start your morning with yoga under open skies, drift through garden paths and sunlit
                                                terraces in the afternoon, and…</p>
                                        </div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/serro-at-the-heights-country-club-and-wellness?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 8;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Salva" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-salva-at-the-heights-country-club-and-wellness.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">The Heights Country Club and Wellness</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/salva-at-the-heights-country-club-and-wellness?from=launches">Salva</a>
                                        </h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_o_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Salva turns everyday living into a
                                                wellness canvas. Lush nature trails wind through landscaped greens, outdoor gyms blend into daily
                                                routines, and quiet meditation…</p>
                                        </div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 6.99M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/salva-at-the-heights-country-club-and-wellness?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 9;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Greencrest" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-greencrest-at-dubai-hills-estate.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Dubai Hills Estate</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/greencrest-at-dubai-hills-estate?from=launches">Greencrest</a>
                                        </h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_p_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Discover Greencrest at Dubai Hills
                                                Estate, a haven where architecture breathes with nature and every day feels like a fresh
                                                beginning.</p>
                                        </div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 1.74M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/greencrest-at-dubai-hills-estate?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 10;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Vista Ridge" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-vista-ridge-at-emaar-south.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/vista-ridge-at-emaar-south?from=launches">Vista
                                                Ridge</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_q_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Set amidst unspoiled nature with
                                                breathtaking views of green landscapes, this refined living experience on a championship golf
                                                course embodies the perfect balance of…</p>
                                        </div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 2.61M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/vista-ridge-at-emaar-south?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 11;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Grove Ridge" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-grove-ridge-at-emaar-south.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/grove-ridge-at-emaar-south?from=launches">Grove
                                                Ridge</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_r_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Tucked within Emaar South, life unfolds
                                                softly here - families grow, neighbors turn into friends, and every day feels purposefully lived.
                                            </p>
                                        </div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 2.63M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/grove-ridge-at-emaar-south?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 12;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Creek Haven at Dubai Creek Harbour"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-creek-haven-at-dubai-creek-harbour.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Dubai Creek Harbour</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/creek-haven-at-dubai-creek-harbour?from=launches">Creek
                                                Haven</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_s_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Welcome to Creek Haven, an emblem of
                                                waterfront elegance, commanding crystalline Creek water views and peaceful park views.</p>
                                        </div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 3.17M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/creek-haven-at-dubai-creek-harbour?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 13;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--new"
                                                aria-hidden="true"></span>Just launched</p><img alt="Creek Bay" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-creek-bay-at-dubai-creek-harbour.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Dubai Creek Harbour</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/creek-bay-at-dubai-creek-harbour?from=launches">Creek
                                                Bay</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_t_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Creek Bay emerges from the calm expanse
                                                of Dubai Creek, where nature, water, and urban beauty meet.</p>
                                        </div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 3.25M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/creek-bay-at-dubai-creek-harbour?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </section>
                    <section data-testid="latest-launches-panel" class="CRT_CW_ll-panel" role="tabpanel" id="llp-available"
                        aria-labelledby="llt-available" data-ll-panel="available" hidden="">
                        <h2 class="CRT_CW_em-vh">Now available</h2>
                        <div class="CRT_CW_ll-bar"><button data-testid="latest-launches-filter-trigger" type="button"
                                class="CRT_CW_em-btn-h CRT_CW_ll-bar__trigger" data-ll-sheet-open="">Filter<span class="CRT_CW_ll-trig__n"
                                    data-ll-trig-n="" hidden="">1</span></button>
                            <div class="CRT_CW_ll-bar__desk"><span class="CRT_CW_ll-bar__label">Community</span>
                                <div data-testid="latest-launches-chips" class="CRT_CW_ll-chips" role="group"
                                    aria-label="Filter by community"><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="all" aria-pressed="true">All<span
                                            class="CRT_CW_ll-chip__n">62</span></button><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="Dubai Creek Harbour" aria-pressed="false">Dubai Creek
                                        Harbour<span class="CRT_CW_ll-chip__n">17</span></button><button data-testid="latest-launches-chip"
                                        type="button" class="CRT_CW_ll-chip" data-ll-chip="Dubai Hills Estate" aria-pressed="false">Dubai
                                        Hills Estate<span class="CRT_CW_ll-chip__n">11</span></button><button
                                        data-testid="latest-launches-chip" type="button" class="CRT_CW_ll-chip" data-ll-chip="Emaar South"
                                        aria-pressed="false">Emaar South<span class="CRT_CW_ll-chip__n">11</span></button><button
                                        data-testid="latest-launches-chip" type="button" class="CRT_CW_ll-chip"
                                        data-ll-chip="Rashid Yachts &amp; Marina" aria-pressed="false">Rashid Yachts &amp; Marina<span
                                            class="CRT_CW_ll-chip__n">8</span></button><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="Downtown Dubai" aria-pressed="false">Downtown Dubai<span
                                            class="CRT_CW_ll-chip__n">3</span></button><button data-testid="latest-launches-chip" type="button"
                                        class="CRT_CW_ll-chip" data-ll-chip="Dubai Marina" aria-pressed="false">Dubai Marina<span
                                            class="CRT_CW_ll-chip__n">2</span></button><button data-testid="latest-launches-chips-toggle"
                                        type="button" class="CRT_CW_ll-chip CRT_CW_ll-chip--more" data-ll-chips-toggle=""
                                        aria-expanded="false">+7 more<svg class="CRT_CW_ll-chip__cav" viewBox="0 0 10 6" aria-hidden="true">
                                            <path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.3"></path>
                                        </svg></button></div>
                            </div>
                            <div class="CRT_CW_ll-bar__meta"><button data-testid="latest-launches-filter-reset" type="button"
                                    class="CRT_CW_ll-reset" data-ll-reset="" hidden="">Reset</button><span class="CRT_CW_ll-bar__spacer"
                                    aria-hidden="true"></span>
                                <div data-testid="latest-launches-sort" class="CRT_CW_ll-sort" data-ll-sort=""><button
                                        data-testid="latest-launches-sort-trigger" type="button" class="CRT_CW_ll-sort__btn"
                                        id="ll-sort-available-btn" aria-haspopup="listbox" aria-expanded="false"
                                        aria-controls="ll-sort-available-list" aria-label="Sort Now available"><span
                                            data-ll-sort-val="">Latest launches</span><svg class="CRT_CW_ll-sort__cav" viewBox="0 0 10 6"
                                            aria-hidden="true">
                                            <path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.3"></path>
                                        </svg></button>
                                    <ul data-testid="latest-launches-sort-list" class="CRT_CW_ll-sort__list" id="ll-sort-available-list"
                                        role="listbox" aria-label="Sort Now available" hidden="">
                                        <li data-testid="latest-launches-sort-option" class="CRT_CW_ll-sort__opt" role="option"
                                            data-val="launch" aria-selected="true" tabindex="0">Latest launches<svg class="CRT_CW_ll-sort__tick"
                                                viewBox="0 0 16 16" aria-hidden="true">
                                                <path d="M3 8.5l3.4 3.4L13 4.6" fill="none" stroke="currentColor" stroke-width="1.8"></path>
                                            </svg></li>
                                        <li data-testid="latest-launches-sort-option" class="CRT_CW_ll-sort__opt" role="option"
                                            data-val="avail" aria-selected="false" tabindex="-1">Most available<svg class="CRT_CW_ll-sort__tick"
                                                viewBox="0 0 16 16" aria-hidden="true">
                                                <path d="M3 8.5l3.4 3.4L13 4.6" fill="none" stroke="currentColor" stroke-width="1.8"></path>
                                            </svg></li>
                                        <li data-testid="latest-launches-sort-option" class="CRT_CW_ll-sort__opt" role="option"
                                            data-val="price" aria-selected="false" tabindex="-1">Lowest published price<svg
                                                class="CRT_CW_ll-sort__tick" viewBox="0 0 16 16" aria-hidden="true">
                                                <path d="M3 8.5l3.4 3.4L13 4.6" fill="none" stroke="currentColor" stroke-width="1.8"></path>
                                            </svg></li>
                                        <li data-testid="latest-launches-sort-option" class="CRT_CW_ll-sort__opt" role="option"
                                            data-val="name" aria-selected="false" tabindex="-1">Name, A–Z<svg class="CRT_CW_ll-sort__tick"
                                                viewBox="0 0 16 16" aria-hidden="true">
                                                <path d="M3 8.5l3.4 3.4L13 4.6" fill="none" stroke="currentColor" stroke-width="1.8"></path>
                                            </svg></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="CRT_CW_ll-results" data-ll-grid="">
                            <div data-testid="latest-launches-project-list" class="CRT_CW_em-grid CRT_CW_em-grid--cards"
                                data-em-stagger="" data-ll-cards="">
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 0;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>13 units available</p><img alt="Golf Trails at Emaar South"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-trails-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-golf-trails-at-emaar-south.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/golf-trails-at-emaar-south?from=launches">Golf
                                                Trails</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_u_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Welcome to Golf Trails, a collection of
                                                charming midrise residences in Emaar South, offering breathtaking views of the lush green hills of
                                                the Emaar South Golf Course.</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">13</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 42%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 1.91M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/golf-trails-at-emaar-south?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 1;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>9 units available</p><img alt="Golf Vale" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-golf-vale-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-golf-vale-at-emaar-south.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/golf-vale-at-emaar-south?from=launches">Golf Vale</a>
                                        </h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_v_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">A modern sanctuary where nature meets
                                                architectural brilliance. Surrounded by lush greenery, serene golf landscapes, and iconic design,
                                                every facet of life is…</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">9</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 29%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 3.15M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/golf-vale-at-emaar-south?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 2;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>31 units available</p><img alt="Terra Woods" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-terra-woods-at-expo-living.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Expo Living</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/terra-woods-at-expo-living?from=launches">Terra
                                                Woods</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_10_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Terra Woods is designed for shared
                                                community living. A place where your homes open into parks and green pathways, and spaces that
                                                encourage connection.</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">31</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 100%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 1.60M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/terra-woods-at-expo-living?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 3;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>4 units available</p><img alt="Salva" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-salva-at-the-heights-country-club-and-wellness.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">The Heights Country Club and Wellness</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/salva-at-the-heights-country-club-and-wellness?from=launches">Salva</a>
                                        </h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_11_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Salva turns everyday living into a
                                                wellness canvas. Lush nature trails wind through landscaped greens, outdoor gyms blend into daily
                                                routines, and quiet meditation…</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">4</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 13%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 6.99M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/salva-at-the-heights-country-club-and-wellness?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 4;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>20 units available</p><img alt="Greencrest" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-greencrest-at-dubai-hills-estate.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Dubai Hills Estate</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/greencrest-at-dubai-hills-estate?from=launches">Greencrest</a>
                                        </h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_12_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Discover Greencrest at Dubai Hills
                                                Estate, a haven where architecture breathes with nature and every day feels like a fresh
                                                beginning.</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">20</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 65%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 1.74M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/greencrest-at-dubai-hills-estate?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 5;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>10 units available</p><img alt="Vista Ridge" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-vista-ridge-at-emaar-south.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/vista-ridge-at-emaar-south?from=launches">Vista
                                                Ridge</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_13_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Set amidst unspoiled nature with
                                                breathtaking views of green landscapes, this refined living experience on a championship golf
                                                course embodies the perfect balance of…</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">10</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 32%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 2.61M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/vista-ridge-at-emaar-south?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 6;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>16 units available</p><img alt="Grove Ridge" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-grove-ridge-at-emaar-south.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/grove-ridge-at-emaar-south?from=launches">Grove
                                                Ridge</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_14_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Tucked within Emaar South, life
                                                unfolds softly here - families grow, neighbors turn into friends, and every day feels purposefully
                                                lived.</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">16</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 52%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 2.63M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/grove-ridge-at-emaar-south?from=launches">Learn More</a>
                                        </div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 7;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>20 units available</p><img alt="Avarra by Palace" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F428137_property_Hero_Image_2fa5947374_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/428137_property_Hero_Image_2fa5947374_prod.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Downtown Dubai</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/avarra-by-palace-at-business-bay?from=launches">Avarra
                                                by Palace</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_15_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Nestled in the heart of Business Bay,
                                                Avarra by Palace redefines branded luxury living. Marvel at the architectural brilliance that
                                                frames iconic Burj Khalifa and…</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">20</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 65%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 2.72M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/avarra-by-palace-at-business-bay?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 8;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>23 units available</p><img alt="Creek Haven at Dubai Creek Harbour"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-creek-haven-at-dubai-creek-harbour.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Dubai Creek Harbour</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/creek-haven-at-dubai-creek-harbour?from=launches">Creek
                                                Haven</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_16_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Welcome to Creek Haven, an emblem of
                                                waterfront elegance, commanding crystalline Creek water views and peaceful park views.</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">23</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 74%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 3.17M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/creek-haven-at-dubai-creek-harbour?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 9;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>18 units available</p><img alt="Creek Bay" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/ph-creek-bay-at-dubai-creek-harbour.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Dubai Creek Harbour</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/creek-bay-at-dubai-creek-harbour?from=launches">Creek
                                                Bay</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_17_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Creek Bay emerges from the calm
                                                expanse of Dubai Creek, where nature, water, and urban beauty meet.</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">18</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 58%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 3.25M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/creek-bay-at-dubai-creek-harbour?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 10;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>10 units available</p><img alt="Ovelle" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F426566_property_Hero_Image_ca0039d550_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/426566_property_Hero_Image_ca0039d550_prod.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">The Valley</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/ovelle-at-the-valley?from=launches">Ovelle</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_18_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Inspired by the beauty of Emirati
                                                Valleys, Ovelle is a soulful return to life in rhythm with nature. A way of mindful living shaped
                                                by culture, outdoors, and play.</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">10</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 32%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 8.92M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/ovelle-at-the-valley?from=launches">Learn More</a></div>
                                    </div>
                                </article>
                                <article data-testid="latest-launches-project-card" class="CRT_CW_em-card is-in is-done"
                                    data-em-reveal="card" style="--i: 11;">
                                    <div class="CRT_CW_em-shot CRT_CW_em-shot--16x10">
                                        <p class="CRT_CW_em-badge"><span class="CRT_CW_em-badge__dot CRT_CW_em-badge__dot--selling"
                                                aria-hidden="true"></span>5 units available</p><img alt="Golf Hills 2" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 760px) 92vw, (max-width: 1200px) 46vw, 30vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F424005_property_Hero_Image_47b5b4d7c1_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Latest Property Launches _ Real Estate Projects in UAE _ Emaar Properties_files/424005_property_Hero_Image_47b5b4d7c1_prod.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="CRT_CW_em-card__body">
                                        <p class="CRT_CW_em-card__kicker">Emaar South</p>
                                        <h3 class="CRT_CW_em-card__name"><a data-testid="latest-launches-project-card-title-link"
                                                href="https://www.emaar.com/en/properties/golf-hills-2-at-emaar-south?from=launches">Golf Hills
                                                2</a></h3>
                                        <div data-testid="latest-launches-card-meta" class="CRT_CW_ll-meta">
                                            <p id="_r_19_" class="CRT_CW_em-card__meta CRT_CW_ll-meta__t">Step into Golf Hills 2, a community
                                                that turns the ordinary into extraordinary. Nestled among rolling fairways and lush landscapes,
                                                every home is a gateway to fresh…</p>
                                        </div>
                                        <div class="CRT_CW_ll-avail"><span class="CRT_CW_ll-avail__v">5</span><span
                                                class="CRT_CW_ll-avail__k">units available</span></div>
                                        <div class="CRT_CW_ll-avail__track" aria-hidden="true"><span class="CRT_CW_ll-avail__fill"
                                                style="width: 16%;"></span></div>
                                        <div class="CRT_CW_em-card__row"><span class="CRT_CW_em-card__price">from AED 3.26M</span></div>
                                        <div class="CRT_CW_em-card__acts"><button data-testid="latest-launches-project-card-enquire"
                                                type="button" class="CRT_CW_em-btn">Register Interest</button><a
                                                data-testid="latest-launches-project-card-learn-more" class="CRT_CW_em-btn-o"
                                                href="https://www.emaar.com/en/properties/golf-hills-2-at-emaar-south?from=launches">Learn
                                                More</a></div>
                                    </div>
                                </article>
                            </div>
                            <div class="CRT_CW_ll-more"><button data-testid="latest-launches-show-more" type="button"
                                    class="CRT_CW_em-btn-o CRT_CW_em-btn--lg" data-ll-more=""><span class="CRT_CW_ll-more-l">Show more
                                        releases</span></button>
                                <p class="CRT_CW_ll-more__n">12 of 62 shown</p>
                            </div>
                        </div>
                    </section>
                </div>
                <div data-testid="latest-launches-sheet" class="CRT_CW_ll-sheet" data-ll-sheet="" hidden="" role="dialog"
                    aria-modal="true" aria-labelledby="ll-sheet-title">
                    <div data-testid="latest-launches-sheet-scrim" class="CRT_CW_ll-sheet__scrim" data-ll-sheet-close=""></div>
                    <div class="CRT_CW_ll-sheet__panel">
                        <div class="CRT_CW_ll-sheet__head">
                            <div>
                                <p class="CRT_CW_ll-sheet__eyebrow">Filter</p>
                                <h2 class="CRT_CW_ll-sheet__title" id="ll-sheet-title" data-ll-sheet-title=""></h2>
                            </div><button data-testid="latest-launches-sheet-close" type="button" class="CRT_CW_ll-sheet__close"
                                data-ll-sheet-close="" aria-label="Close filters"><svg viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                    <path d="M1 1l12 12M13 1L1 13" stroke="currentColor" stroke-width="1.4"></path>
                                </svg></button>
                        </div>
                        <div class="CRT_CW_ll-sheet__body">
                            <div class="CRT_CW_ll-sheet__group">
                                <p class="CRT_CW_ll-sheet__legend" id="ll-sheet-legend">Community</p>
                                <div class="CRT_CW_ll-sheet__opts" role="group" aria-labelledby="ll-sheet-legend" data-ll-sheet-opts="">
                                    <button data-testid="latest-launches-sheet-option" type="button" class="CRT_CW_ll-sheet__opt"
                                        data-ll-opt="all" aria-pressed="true"><span>All communities</span><span
                                            class="CRT_CW_ll-sheet__opt-n">14</span></button><button data-testid="latest-launches-sheet-option"
                                        type="button" class="CRT_CW_ll-sheet__opt" data-ll-opt="Emaar South" aria-pressed="false"><span>Emaar
                                            South</span><span class="CRT_CW_ll-sheet__opt-n">5</span></button><button
                                        data-testid="latest-launches-sheet-option" type="button" class="CRT_CW_ll-sheet__opt"
                                        data-ll-opt="Dubai Creek Harbour" aria-pressed="false"><span>Dubai Creek Harbour</span><span
                                            class="CRT_CW_ll-sheet__opt-n">3</span></button><button data-testid="latest-launches-sheet-option"
                                        type="button" class="CRT_CW_ll-sheet__opt" data-ll-opt="The Heights Country Club and Wellness"
                                        aria-pressed="false"><span>The Heights Country Club and Wellness</span><span
                                            class="CRT_CW_ll-sheet__opt-n">3</span></button><button data-testid="latest-launches-sheet-option"
                                        type="button" class="CRT_CW_ll-sheet__opt" data-ll-opt="Dubai Hills Estate"
                                        aria-pressed="false"><span>Dubai Hills Estate</span><span
                                            class="CRT_CW_ll-sheet__opt-n">1</span></button><button data-testid="latest-launches-sheet-option"
                                        type="button" class="CRT_CW_ll-sheet__opt" data-ll-opt="Expo Living" aria-pressed="false"><span>Expo
                                            Living</span><span class="CRT_CW_ll-sheet__opt-n">1</span></button><button
                                        data-testid="latest-launches-sheet-option" type="button" class="CRT_CW_ll-sheet__opt"
                                        data-ll-opt="Rashid Yachts &amp; Marina" aria-pressed="false"><span>Rashid Yachts &amp;
                                            Marina</span><span class="CRT_CW_ll-sheet__opt-n">1</span></button>
                                </div>
                            </div>
                        </div>
                        <div class="CRT_CW_ll-sheet__foot"><button data-testid="latest-launches-sheet-reset" type="button"
                                class="CRT_CW_em-btn-o" data-ll-sheet-reset="">Reset</button><button
                                data-testid="latest-launches-sheet-apply" type="button" class="CRT_CW_em-btn"
                                data-ll-sheet-apply="">Apply</button></div>
                    </div>
                </div>
                <p class="sr-only" aria-live="polite" data-em-live=""></p>
                <section data-testid="latest-launches-register" class="CRT_CW_ll-reg CRT_CW_em-bleed">
                    <div class="CRT_CW_em-wrap CRT_CW_ll-reg__in">
                        <div data-em-reveal="" class="is-in is-done">
                            <p class="CRT_CW_em-eyebrow CRT_CW_em-eyebrow--sand"><span class="CRT_CW_em-eyebrow__t">Register</span><span
                                    class="CRT_CW_em-eyebrow__rule" aria-hidden="true"></span></p>
                            <h2 data-testid="latest-launches-register-heading" class="CRT_CW_ll-reg__h">Hear about a release before it
                                is public.</h2>
                            <div class="CRT_CW_em-prose">
                                <p>Emaar opens each new launch to its register first. Tell us the communities you are watching and a
                                    property specialist will send release dates, prices and floor plans as they are published.</p>
                            </div>
                        </div>
                        <div class="CRT_CW_ll-reg__acts is-in is-done" data-em-reveal=""><button
                                data-testid="latest-launches-register-trigger" type="button" class="CRT_CW_em-btn CRT_CW_em-btn--lg"
                                aria-haspopup="dialog" data-em-enquire="" fdprocessedid="oxjaoi">Register for New Launches</button><a
                                data-testid="latest-launches-all-communities-link" class="CRT_CW_em-btn-o CRT_CW_em-btn--lg"
                                href="https://www.emaar.com/en/our-communities">All communities</a></div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</section>
@endsection