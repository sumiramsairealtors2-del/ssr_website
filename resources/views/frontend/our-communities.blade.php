@extends('layouts.frontend')

@section('title', 'our-communities')
@section('content')
<section class="our-communities"> 
  <div class="container">
     <main data-testid="site-chrome-main" id="main-content"
        class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0">
        <div data-testid="our-communities-page" data-register="sales"
            class="bg-ground text-body-md text-ink-primary leading-[var(--p-lh-body)]">
            <section data-testid="our-communities-hero" class="MzCc7G_wrap MzCc7G_mast QibAvq_host"
                aria-labelledby="clv-mast-h">
                <nav data-testid="editorial-breadcrumb" aria-label="Breadcrumb">
                    <ol
                        class="m-0 flex list-none flex-wrap items-center gap-x-[10px] gap-y-[10px] p-0 font-ui text-[length:var(--text-label)] leading-[1.5] font-semibold tracking-[0.18em] uppercase text-ink-muted">
                        <li class="contents"><a data-testid="editorial-breadcrumb-link"
                                class="inline-flex min-h-[44px] items-center text-ink-eyebrow transition-colors duration-base hover:text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary"
                                href="{{ route('home') }}">Home</a><span aria-hidden="true"
                                class="opacity-50">/</span></li>
                        <li class="contents"><span class="inline-flex items-center "
                                aria-current="page">Communities</span></li>
                    </ol>
                </nav>
                <h1 data-testid="our-communities-title" class="MzCc7G_h1" id="clv-mast-h">Emaar Communities</h1>
                <p class="MzCc7G_lead">Welcome to Emaar Communities, where inspired integrated masterplans meet the best
                    locations. Designed with a modern urban style for the future, our communities offer a lifestyle
                    where everything you need is within reach. Discover living spaces that blend views, luxury,
                    convenience, and innovation, creating environments where you can thrive and enjoy life's best
                    moments.</p><a data-testid="tour360-door" class="QibAvq_em-360-door QibAvq_aside"
                    href="https://www.emaar.com/en/communities-vr-tour"><span
                        class="QibAvq_em-360 QibAvq_em-360--disc  " aria-hidden="true"><svg class="QibAvq_em-360__dial"
                            viewBox="0 0 120 120" aria-hidden="true" focusable="false" style="direction: ltr;">
                            <circle class="QibAvq_em-360__ring" cx="60" cy="60" r="59"></circle>
                            <g class="QibAvq_em-360__bezel">
                                <path class="QibAvq_em-360__ticks"
                                    d="M65.56 7.09L65.85 4.31M71.06 7.96L71.64 5.22M76.44 9.4L77.3 6.74M81.64 11.4L82.78 8.84M86.6 13.93L88 11.5M91.27 16.96L92.92 14.7M95.6 20.46L97.47 18.38M99.54 24.4L101.62 22.53M103.04 28.73L105.3 27.08M106.07 33.4L108.5 32M108.6 38.36L111.16 37.22M110.6 43.56L113.26 42.7M112.04 48.94L114.78 48.36M112.91 54.44L115.69 54.15M112.91 65.56L115.69 65.85M112.04 71.06L114.78 71.64M110.6 76.44L113.26 77.3M108.6 81.64L111.16 82.78M106.07 86.6L108.5 88M103.04 91.27L105.3 92.92M99.54 95.6L101.62 97.47M95.6 99.54L97.47 101.62M91.27 103.04L92.92 105.3M86.6 106.07L88 108.5M81.64 108.6L82.78 111.16M76.44 110.6L77.3 113.26M71.06 112.04L71.64 114.78M65.56 112.91L65.85 115.69M54.44 112.91L54.15 115.69M48.94 112.04L48.36 114.78M43.56 110.6L42.7 113.26M38.36 108.6L37.22 111.16M33.4 106.07L32 108.5M28.73 103.04L27.08 105.3M24.4 99.54L22.53 101.62M20.46 95.6L18.38 97.47M16.96 91.27L14.7 92.92M13.93 86.6L11.5 88M11.4 81.64L8.84 82.78M9.4 76.44L6.74 77.3M7.96 71.06L5.22 71.64M7.09 65.56L4.31 65.85M7.09 54.44L4.31 54.15M7.96 48.94L5.22 48.36M9.4 43.56L6.74 42.7M11.4 38.36L8.84 37.22M13.93 33.4L11.5 32M16.96 28.73L14.7 27.08M20.46 24.4L18.38 22.53M24.4 20.46L22.53 18.38M28.73 16.96L27.08 14.7M33.4 13.93L32 11.5M38.36 11.4L37.22 8.84M43.56 9.4L42.7 6.74M48.94 7.96L48.36 5.22M54.44 7.09L54.15 4.31">
                                </path>
                                <path class="QibAvq_em-360__ticks QibAvq_em-360__ticks--major"
                                    d="M60 10L60 4M110 60L116 60M60 110L60 116M10 60L4 60"></path>
                            </g><text class="QibAvq_em-360__n" x="62" y="64.5" font-size="25"
                                text-anchor="middle">360°</text>
                            <path class="QibAvq_em-360__orbit" d="M22 60A38 13 0 0 0 98 60"></path>
                            <path class="QibAvq_em-360__head" d="M94.6 61.2 98 57.4l3.4 3.8"></path>
                            <circle class="QibAvq_em-360__dot" cx="60" cy="73" r="2.2"></circle>
                        </svg></span><span class="QibAvq_em-360-door__words"><span class="QibAvq_em-360-door__k">Virtual
                            Tours</span><span class="QibAvq_em-360-door__t">Communities 360° Tour</span><span
                            class="QibAvq_em-360-door__go"><span class="QibAvq_em-cta__l">Explore the Tours</span><span
                                class="QibAvq_em-cta__a" aria-hidden="true">→</span></span></span></a>
            </section>
            <section data-testid="our-communities-listing" class="MzCc7G_clv" id="clv" aria-label="Communities"
                data-clv="showcase">
                <div class="MzCc7G_wrap">
                    <div class="MzCc7G_bar">
                        <div role="group" aria-label="Communities layout" class="MzCc7G_seg"><button
                                data-testid="our-communities-view-toggle" type="button" class="MzCc7G_segB"
                                aria-pressed="true" fdprocessedid="exf5av"><svg class="MzCc7G_segI" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <path d="M3.2 4.2h17.6v10.2H3.2z"></path>
                                    <path d="M3.2 17.6h11.4M3.2 20.4h6.8"></path>
                                </svg><span>Showcase</span></button><button data-testid="our-communities-view-toggle"
                                type="button" class="MzCc7G_segB" aria-pressed="false" fdprocessedid="fbwc4"><svg
                                    class="MzCc7G_segI" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                    focusable="false">
                                    <path d="M3 3.5h7v7H3zM14 3.5h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"></path>
                                </svg><span>Grid</span></button></div>
                    </div>
                </div>
                <div class="MzCc7G_wrap">
                    <ul data-testid="our-communities-featured-list" class="MzCc7G_fl" role="list"
                        aria-label="Featured communities">
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-dubai-creek-harbour">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="Dubai Creek Harbour" draggable="false"
                                            fetchpriority="high" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01-Community-Image---2400x1600px.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01-Community-Image---2400x1600px.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01-Community-Image---2400x1600px.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01-Community-Image---2400x1600px.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01-Community-Image---2400x1600px.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-dubai-creek-harbour">Dubai Creek
                                        Harbour</h2>
                                    <p class="MzCc7G_tag">Views to Live for</p>
                                    <p class="MzCc7G_type">Apartments and Villas</p>
                                    <p class="MzCc7G_desc">Dubai Creek Harbour reimagines waterfront living through bold
                                        architecture, cultural attractions, and sweeping views of Dubai's skyline.</p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/dubai-creek-harbour"><span>Explore</span><span
                                                class="sr-only"> Dubai Creek Harbour</span><span class="MzCc7G_arrow"
                                                aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-dubai-hills-estate">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="Dubai Hills Estate" draggable="false"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_da5cbb63ef.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_da5cbb63ef.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_da5cbb63ef.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_da5cbb63ef.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_da5cbb63ef.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-dubai-hills-estate">Dubai Hills
                                        Estate</h2>
                                    <p class="MzCc7G_tag">The Green Heart of Dubai</p>
                                    <p class="MzCc7G_type">Apartments, Villas &amp; Townhouses</p>
                                    <p class="MzCc7G_desc">Centred around an 18-hole championship golf course, Dubai
                                        Hills Estate combines expansive green spaces with exceptional homes and
                                        lifestyle amenities.</p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/dubai-hills-estate"><span>Explore</span><span
                                                class="sr-only"> Dubai Hills Estate</span><span class="MzCc7G_arrow"
                                                aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-the-oasis">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="The Oasis By Emaar" draggable="false"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_fe0ff4db67.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_fe0ff4db67.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_fe0ff4db67.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_fe0ff4db67.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_fe0ff4db67.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-the-oasis">The Oasis By Emaar</h2>
                                    <p class="MzCc7G_tag">Immerse in Pure Luxury</p>
                                    <p class="MzCc7G_type">Villas and Mansions</p>
                                    <p class="MzCc7G_desc">Shimmering waterways flow throughout The Oasis by Emaar,
                                        creating a private retreat characterised by grand residences and resort-style
                                        living.</p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/the-oasis"><span>Explore</span><span
                                                class="sr-only"> The Oasis By Emaar</span><span class="MzCc7G_arrow"
                                                aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-grand-polo-club-and-resort">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="Grand Polo Club &amp; Resort" draggable="false"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_dd31d3764c.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_dd31d3764c.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_dd31d3764c.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_dd31d3764c.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_dd31d3764c.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-grand-polo-club-and-resort">Grand
                                        Polo Club &amp; Resort</h2>
                                    <p class="MzCc7G_tag">Equestrian Opulence, Beyond Imagination</p>
                                    <p class="MzCc7G_type">Villas</p>
                                    <p class="MzCc7G_desc">An opulent equestrian lifestyle defined by elegance,
                                        architectural excellence, and panoramic views across lush green surroundings.
                                    </p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/grand-polo-club-and-resort"><span>Explore</span><span
                                                class="sr-only"> Grand Polo Club &amp; Resort</span><span
                                                class="MzCc7G_arrow" aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-rashid-yachts-marina">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="Rashid Yachts &amp; Marina" draggable="false"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_abedc64b4f.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_abedc64b4f.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_abedc64b4f.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_abedc64b4f.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_abedc64b4f.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-rashid-yachts-marina">Rashid Yachts
                                        &amp; Marina</h2>
                                    <p class="MzCc7G_tag">A Unique Heritage Sails Into The Future</p>
                                    <p class="MzCc7G_type">Apartments</p>
                                    <p class="MzCc7G_desc">Life at Rashid Yachts &amp; Marina unfolds along a vibrant
                                        waterfront, shaped by luxury residences, exceptional berthing facilities, and a
                                        cosmopolitan coastal atmosphere.</p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/rashid-yachts-marina"><span>Explore</span><span
                                                class="sr-only"> Rashid Yachts &amp; Marina</span><span
                                                class="MzCc7G_arrow" aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-the-valley">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="The Valley" draggable="false" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_847728711e.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_847728711e.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_847728711e.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_847728711e.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_847728711e.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-the-valley">The Valley</h2>
                                    <p class="MzCc7G_tag">Dreams begin here</p>
                                    <p class="MzCc7G_type">Villas &amp; Townhouses</p>
                                    <p class="MzCc7G_desc">Life moves at a more relaxed pace in The Valley, a
                                        family-focused community shaped by green spaces, vibrant neighbourhood
                                        amenities, and a strong sense of belonging.</p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/the-valley"><span>Explore</span><span
                                                class="sr-only"> The Valley</span><span class="MzCc7G_arrow"
                                                aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-the-heights-country-club-wellness">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="The Heights Country Club and Wellness"
                                            draggable="false" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover" sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_f10dad83a0.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_f10dad83a0.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_f10dad83a0.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_f10dad83a0.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_f10dad83a0.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-the-heights-country-club-wellness">
                                        The Heights Country Club and Wellness</h2>
                                    <p class="MzCc7G_tag">Destination Designed for Wellness and Belonging</p>
                                    <p class="MzCc7G_type">Villas</p>
                                    <p class="MzCc7G_desc">Open landscapes and wellness-focused amenities set the tone
                                        for a balanced lifestyle at The Heights Country Club &amp; Wellness.</p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/the-heights-country-club-wellness"><span>Explore</span><span
                                                class="sr-only"> The Heights Country Club and Wellness</span><span
                                                class="MzCc7G_arrow" aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-emaar-south">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="Emaar South" draggable="false" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_8d14864b10.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_8d14864b10.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_8d14864b10.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_8d14864b10.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_8d14864b10.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-emaar-south">Emaar South</h2>
                                    <p class="MzCc7G_tag">Local Community With A Global Gateway</p>
                                    <p class="MzCc7G_type">Villas, Townhouses &amp; Apartments</p>
                                    <p class="MzCc7G_desc">A championship golf course forms the heart of Emaar South, a
                                        dynamic community connected to key business hubs and Dubai's future growth
                                        corridor.</p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/emaar-south"><span>Explore</span><span
                                                class="sr-only"> Emaar South</span><span class="MzCc7G_arrow"
                                                aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-emaar-beachfront">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="Emaar Beachfront" draggable="false"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_5277e296f9.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_5277e296f9.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_5277e296f9.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_5277e296f9.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_5277e296f9.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-emaar-beachfront">Emaar Beachfront
                                    </h2>
                                    <p class="MzCc7G_tag">Redefining Private Beach Living</p>
                                    <p class="MzCc7G_type">Apartments &amp; Villas</p>
                                    <p class="MzCc7G_desc">Framed by the Arabian Gulf and Dubai's most iconic landmarks,
                                        Emaar Beachfront delivers an exclusive island lifestyle with direct beach access
                                        and panoramic sea views.</p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/emaar-beachfront"><span>Explore</span><span
                                                class="sr-only"> Emaar Beachfront</span><span class="MzCc7G_arrow"
                                                aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-address-al-marjan-island-ras-al-khaimah">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="Address Al Marjan Island in Ras Al Khaimah"
                                            draggable="false" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover" sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_3a113152eb.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_3a113152eb.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_3a113152eb.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_3a113152eb.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_3a113152eb.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName"
                                        id="clv-h-address-al-marjan-island-ras-al-khaimah">Address Al Marjan Island in
                                        Ras Al Khaimah</h2>
                                    <p class="MzCc7G_tag">New vision of luxury beachfront living</p>
                                    <p class="MzCc7G_type">Apartments, Townhouses and Sea Front-Homes</p>
                                    <p class="MzCc7G_desc">The signature hospitality of Address Hotels + Resorts finds a
                                        new home on Al Marjan Island, offering beachfront living surrounded by the
                                        natural beauty of the Arabian Gulf.</p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/address-al-marjan-island-ras-al-khaimah"><span>Explore</span><span
                                                class="sr-only"> Address Al Marjan Island in Ras Al Khaimah</span><span
                                                class="MzCc7G_arrow" aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                        <li data-testid="our-communities-featured-item" class="MzCc7G_e">
                            <article class="MzCc7G_eIn" aria-labelledby="clv-h-expo-living">
                                <div class="MzCc7G_ePic">
                                    <div class="MzCc7G_eFrame"><img alt="Expo Living" draggable="false" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 1023px) 142vw, min(77vw, 1126px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_86c106d289.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_86c106d289.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_86c106d289.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F01_Community_Image_2400x1600px_86c106d289.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/01_Community_Image_2400x1600px_86c106d289.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div><span class="MzCc7G_badge"><span class="MzCc7G_badgeDot"
                                            aria-hidden="true"></span>Featured</span>
                                </div>
                                <div class="MzCc7G_eBody">
                                    <p class="MzCc7G_eye"><span class="MzCc7G_eyeT">Featured</span><span
                                            class="MzCc7G_eyeRule" aria-hidden="true"></span></p>
                                    <h2 class="MzCc7G_name MzCc7G_eName" id="clv-h-expo-living">Expo Living</h2>
                                    <p class="MzCc7G_tag">A community designed for tomorrow</p>
                                    <p class="MzCc7G_type">Apartments</p>
                                    <p class="MzCc7G_desc">Inspired by the legacy of Expo 2020 Dubai, Expo Living
                                        embraces innovation, connectivity, and a vision for sustainable urban growth.
                                    </p>
                                    <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover MzCc7G_go"
                                            href="https://www.emaar.com/en/our-communities/expo-living"><span>Explore</span><span
                                                class="sr-only"> Expo Living</span><span class="MzCc7G_arrow"
                                                aria-hidden="true">→</span></a></div>
                                </div>
                            </article>
                        </li>
                    </ul>
                </div>
                <section data-testid="our-communities-rest" class="MzCc7G_rest" aria-labelledby="clv-rest-h">
                    <div class="MzCc7G_wrap">
                        <h2 class="MzCc7G_restH" id="clv-rest-h">More Communities to Discover</h2>
                        <ul data-testid="our-communities-rest-list" class="MzCc7G_rl" role="list"
                            aria-labelledby="clv-rest-h">
                            <li data-testid="our-communities-rest-item" class="MzCc7G_r">
                                <article class="MzCc7G_rIn" aria-labelledby="clv-h-downtown-dubai">
                                    <div class="MzCc7G_rPic"><img alt="Downtown Dubai" draggable="false" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover min-[600px]:hidden!"
                                            sizes="(max-width: 599px) 100vw, 1px"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown-mobile.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown-mobile.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown-mobile.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown-mobile.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown-mobile.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown-mobile.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown-mobile.webp&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/downtown-mobile.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"><img
                                            alt="Downtown Dubai" draggable="false" loading="lazy" decoding="async"
                                            data-nimg="fill" class="object-cover max-[599px]:hidden!"
                                            sizes="(max-width: 599px) 100vw, min(45vw, 660px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdowntown_desktop_bc9a2f8d92.webp&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/downtown_desktop_bc9a2f8d92.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="MzCc7G_rBody">
                                        <h3 class="MzCc7G_name MzCc7G_rName" id="clv-h-downtown-dubai">Downtown Dubai
                                        </h3>
                                        <p class="MzCc7G_tag">THE ULTIMATE ADDRESS</p>
                                        <p class="MzCc7G_type">Apartments</p>
                                        <p class="MzCc7G_desc">Few places capture the spirit of Dubai quite like
                                            Downtown Dubai, home to world-famous landmarks, luxury residences, and a
                                            vibrant urban lifestyle.</p>
                                        <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash MzCc7G_go"
                                                href="https://www.emaar.com/en/our-communities/downtown-dubai"><span>Explore</span><span
                                                    class="sr-only"> Downtown Dubai</span><span class="MzCc7G_arrow"
                                                    aria-hidden="true">→</span></a></div>
                                    </div>
                                </article>
                            </li>
                            <li data-testid="our-communities-rest-item" class="MzCc7G_r">
                                <article class="MzCc7G_rIn" aria-labelledby="clv-h-dubai-marina">
                                    <div class="MzCc7G_rPic"><img alt="Dubai Marina" draggable="false" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 599px) 100vw, min(45vw, 660px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F2822_hero_Image_dc232572ee_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F2822_hero_Image_dc232572ee_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F2822_hero_Image_dc232572ee_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F2822_hero_Image_dc232572ee_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F2822_hero_Image_dc232572ee_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F2822_hero_Image_dc232572ee_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F2822_hero_Image_dc232572ee_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/2822_hero_Image_dc232572ee_prod.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="MzCc7G_rBody">
                                        <h3 class="MzCc7G_name MzCc7G_rName" id="clv-h-dubai-marina">Dubai Marina</h3>
                                        <p class="MzCc7G_tag">A pioneering waterfront project</p>
                                        <p class="MzCc7G_type">Apartments</p>
                                        <p class="MzCc7G_desc">Embrace the cosmopolitan allure of waterfront living.
                                            Experience luxury, stunning views, and a dynamic lifestyle. Step into your
                                            future.</p>
                                        <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash MzCc7G_go"
                                                href="https://www.emaar.com/en/our-communities/dubai-marina"><span>Explore</span><span
                                                    class="sr-only"> Dubai Marina</span><span class="MzCc7G_arrow"
                                                    aria-hidden="true">→</span></a></div>
                                    </div>
                                </article>
                            </li>
                            <li data-testid="our-communities-rest-item" class="MzCc7G_r">
                                <article class="MzCc7G_rIn" aria-labelledby="clv-h-arabian-ranches">
                                    <div class="MzCc7G_rPic"><img alt="Arabian Ranches" draggable="false" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 599px) 100vw, min(45vw, 660px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F1268_hero_Image_70e56c5ea9_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F1268_hero_Image_70e56c5ea9_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F1268_hero_Image_70e56c5ea9_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F1268_hero_Image_70e56c5ea9_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F1268_hero_Image_70e56c5ea9_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F1268_hero_Image_70e56c5ea9_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F1268_hero_Image_70e56c5ea9_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/1268_hero_Image_70e56c5ea9_prod.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="MzCc7G_rBody">
                                        <h3 class="MzCc7G_name MzCc7G_rName" id="clv-h-arabian-ranches">Arabian Ranches
                                        </h3>
                                        <p class="MzCc7G_tag">Journey beyond the ordinary</p>
                                        <p class="MzCc7G_type">Villas &amp; Townhouses</p>
                                        <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash MzCc7G_go"
                                                href="https://www.emaar.com/en/our-communities/arabian-ranches"><span>Explore</span><span
                                                    class="sr-only"> Arabian Ranches</span><span class="MzCc7G_arrow"
                                                    aria-hidden="true">→</span></a></div>
                                    </div>
                                </article>
                            </li>
                            <li data-testid="our-communities-rest-item" class="MzCc7G_r">
                                <article class="MzCc7G_rIn" aria-labelledby="clv-h-arabian-ranches-iii">
                                    <div class="MzCc7G_rPic"><img alt="Arabian Ranches III" draggable="false"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 599px) 100vw, min(45vw, 660px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F1286_hero_Image_dd2a3822b6_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F1286_hero_Image_dd2a3822b6_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F1286_hero_Image_dd2a3822b6_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F1286_hero_Image_dd2a3822b6_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F1286_hero_Image_dd2a3822b6_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F1286_hero_Image_dd2a3822b6_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F1286_hero_Image_dd2a3822b6_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/1286_hero_Image_dd2a3822b6_prod.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="MzCc7G_rBody">
                                        <h3 class="MzCc7G_name MzCc7G_rName" id="clv-h-arabian-ranches-iii">Arabian
                                            Ranches III</h3>
                                        <p class="MzCc7G_tag">Find your happy place</p>
                                        <p class="MzCc7G_type">Villas &amp; Townhouses</p>
                                        <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash MzCc7G_go"
                                                href="https://www.emaar.com/en/our-communities/arabian-ranches-iii"><span>Explore</span><span
                                                    class="sr-only"> Arabian Ranches III</span><span
                                                    class="MzCc7G_arrow" aria-hidden="true">→</span></a></div>
                                    </div>
                                </article>
                            </li>
                            <li data-testid="our-communities-rest-item" class="MzCc7G_r">
                                <article class="MzCc7G_rIn" aria-labelledby="clv-h-address-residence-zabeel">
                                    <div class="MzCc7G_rPic"><img alt="Zabeel" draggable="false" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 599px) 100vw, min(45vw, 660px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FCommunities-Zabeel-thumbnail.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FCommunities-Zabeel-thumbnail.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FCommunities-Zabeel-thumbnail.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FCommunities-Zabeel-thumbnail.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FCommunities-Zabeel-thumbnail.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FCommunities-Zabeel-thumbnail.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FCommunities-Zabeel-thumbnail.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/Communities-Zabeel-thumbnail.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="MzCc7G_rBody">
                                        <h3 class="MzCc7G_name MzCc7G_rName" id="clv-h-address-residence-zabeel">Zabeel
                                        </h3>
                                        <p class="MzCc7G_tag">Signature residences with panoramic views</p>
                                        <p class="MzCc7G_type">Apartments</p>
                                        <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash MzCc7G_go"
                                                href="https://www.emaar.com/en/our-communities/address-residence-zabeel"><span>Explore</span><span
                                                    class="sr-only"> Zabeel</span><span class="MzCc7G_arrow"
                                                    aria-hidden="true">→</span></a></div>
                                    </div>
                                </article>
                            </li>
                            <li data-testid="our-communities-rest-item" class="MzCc7G_r">
                                <article class="MzCc7G_rIn" aria-labelledby="clv-h-emirates-living">
                                    <div class="MzCc7G_rPic"><img alt="Emirates Living" draggable="false" loading="lazy"
                                            decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 599px) 100vw, min(45vw, 660px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F418659_hero_Image_d97aa11971_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F418659_hero_Image_d97aa11971_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F418659_hero_Image_d97aa11971_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F418659_hero_Image_d97aa11971_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F418659_hero_Image_d97aa11971_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F418659_hero_Image_d97aa11971_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F418659_hero_Image_d97aa11971_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/418659_hero_Image_d97aa11971_prod.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="MzCc7G_rBody">
                                        <h3 class="MzCc7G_name MzCc7G_rName" id="clv-h-emirates-living">Emirates Living
                                        </h3>
                                        <p class="MzCc7G_tag">Comfort of Home, Spirit of Community</p>
                                        <p class="MzCc7G_type">Villas</p>
                                        <p class="MzCc7G_desc">Emirates Living is where the spirit of community finds
                                            peace in nature. Established in 2003, this residential hub covers over 52
                                            million square feet of greenery. It has beautiful villas nestled among
                                            trees, calm waterways, and well-kept flower paths. Shaded streets weave
                                            through vibrant gardens, giving residents a quiet escape from the city's
                                            energetic pulse. It’s a place where families thrive and leisure lingers in
                                            the air.</p>
                                        <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash MzCc7G_go"
                                                href="https://www.emaar.com/en/our-communities/emirates-living"><span>Explore</span><span
                                                    class="sr-only"> Emirates Living</span><span class="MzCc7G_arrow"
                                                    aria-hidden="true">→</span></a></div>
                                    </div>
                                </article>
                            </li>
                            <li data-testid="our-communities-rest-item" class="MzCc7G_r">
                                <article class="MzCc7G_rIn" aria-labelledby="clv-h-the-greens-and-views">
                                    <div class="MzCc7G_rPic"><img alt="The Greens &amp; Views" draggable="false"
                                            loading="lazy" decoding="async" data-nimg="fill" class="object-cover"
                                            sizes="(max-width: 599px) 100vw, min(45vw, 660px)"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F2765_hero_Image_0e53a06000_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F2765_hero_Image_0e53a06000_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F2765_hero_Image_0e53a06000_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F2765_hero_Image_0e53a06000_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F2765_hero_Image_0e53a06000_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F2765_hero_Image_0e53a06000_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F2765_hero_Image_0e53a06000_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Emaar Communities _ Luxury Apartments, Villas &amp; Townhouses _ Emaar Properties_files/2765_hero_Image_0e53a06000_prod.jpeg"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                    </div>
                                    <div class="MzCc7G_rBody">
                                        <h3 class="MzCc7G_name MzCc7G_rName" id="clv-h-the-greens-and-views">The Greens
                                            &amp; Views</h3>
                                        <p class="MzCc7G_tag">Spaces that breathe, Lives that flow</p>
                                        <p class="MzCc7G_type">Villas</p>
                                        <p class="MzCc7G_desc">The Greens &amp; Views combines homes with a peaceful
                                            retreat, just moments from Dubai Internet City, Media City, Dubai Marina,
                                            and the American University in Dubai. World‑class hotels, gourmet dining,
                                            and championship golf courses sit within easy reach, yet this lakeside
                                            refined haven remains blissful away from the city’s hustle. Meandering green
                                            boulevards, peaceul parks, and lakeside promenades weave through the
                                            neighbourhood, while the vibrant Greens Souk, with its organic cafés,
                                            curated boutiques, and artisan market, imbue the neighbourhood a cosy feel.
                                            Located alongside Sheikh Zayed Road, mid‑ and high‑rise towers, chic
                                            townhouses, and waterfront apartments frame panoramic views of shimmering
                                            waterways and the Emirates Golf Club beyond. Framed by tranquil lakes and
                                            leafy promenades, the homes at The Greens &amp; Views blend elegant
                                            architecture with serene outlooks, offering airy, light-filled living across
                                            apartments and townhouses. Balconies overlook garden courtyards, beautiful
                                            waterways, or the lush fairways.</p>
                                        <div class="MzCc7G_acts"><a data-testid="our-communities-explore-link"
                                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash MzCc7G_go"
                                                href="https://www.emaar.com/en/our-communities/the-greens-and-views"><span>Explore</span><span
                                                    class="sr-only"> The Greens &amp; Views</span><span
                                                    class="MzCc7G_arrow" aria-hidden="true">→</span></a></div>
                                    </div>
                                </article>
                            </li>
                        </ul>
                    </div>
                </section>
            </section>
        </div>
    </main>
  </div>
</section>

@endsection