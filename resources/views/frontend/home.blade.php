@extends('layouts.frontend')

@section('title', 'Home | Sumiram Sai Realtors')

@push('frontend-head')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/home-hero.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/style.css') }}">
@endpush

@section('content')

    <section class="home-section">

        <div data-testid="site-header-mega-menu"
            class="mIo1JG_megaRoot pointer-events-none fixed inset-0 z-[calc(var(--z-header)-1)]" data-skin="home">
            <div data-testid="site-header-mega-scrim"
                class="mIo1JG_scrim pointer-events-auto absolute bottom-0 start-0 end-0 top-[var(--em-header-height)] bg-[rgba(var(--em-rgb-veil),0.42)]"
                aria-hidden="true">
            </div>
            <div data-testid="site-header-mega-panel" role="region" aria-label="New Launches" data-mega-panel="launches"
                hidden=""
                class="mIo1JG_panel pointer-events-auto absolute start-0 end-0 top-[var(--em-header-height)] border-b border-[rgba(var(--em-rgb-sand),0.18)] bg-[rgba(16,15,13,0.93)] text-ink-on-inverse shadow-modal backdrop-blur-[28px] backdrop-saturate-[1.25]">
                <div
                    class="mx-auto max-w-[calc(var(--mega-rem)*93.75)] px-[clamp(20px,4vw,64px)] pt-[clamp(34px,3.6vw,50px)] pb-[clamp(40px,4.2vw,58px)]">
                    <div class="mb-[clamp(24px,2.6vw,34px)] flex items-baseline gap-[calc(var(--mega-rem)*1.25)]">
                        <p
                            class="font-nav font-semibold uppercase m-0 whitespace-nowrap text-[10px] tracking-[0.3em] text-ink-eyebrow-neutral-on-inverse">
                            New Launches</p><span class="h-px flex-1 bg-[rgba(var(--em-rgb-on-inverse),0.16)]"
                            aria-hidden="true"></span>
                        <p class="m-0 whitespace-nowrap font-body text-[12.5px] text-[rgba(var(--em-rgb-on-inverse),0.55)]">
                            14 newly
                            launched · 63 with units available</p>
                    </div>
                    <div data-testid="site-header-mega-columns" class="flex flex-nowrap gap-[clamp(30px,4vw,84px)]">
                        <div data-testid="site-header-mega-column"
                            class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i:0">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                Newly launched</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/valia-at-dubai-creek-harbour"><span>Valia</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Dubai
                                        Creek
                                        Harbour</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/golf-trails-at-emaar-south"><span>Golf
                                        Trails</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Emaar
                                        South</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/golf-fields-at-emaar-south"><span>Golf
                                        Fields</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Emaar
                                        South</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/golf-vale-at-emaar-south"><span>Golf
                                        Vale</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Emaar
                                        South</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/fior-1-at-rashid-yachts-and-marina"><span>Fior
                                        1</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Rashid
                                        Yachts &amp;
                                        Marina</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="#"><span>All latest launches</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">69
                                        releases</span></a></div>
                        </div>
                        <div data-testid="site-header-mega-column"
                            class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i:1">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                Most availability</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/terra-woods-at-expo-living"><span>Terra Woods
                                        at Expo Living
                                        by Emaar</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">33
                                        units</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/creek-haven-at-dubai-creek-harbour"><span>Creek
                                        Haven at Dubai
                                        Creek Harbour</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">26
                                        units</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/avarra-by-palace-at-business-bay"><span>Avarra
                                        by
                                        Palace</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">20
                                        units</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/baystar-by-vida-at-rashid-yachts-marina"><span>Baystar
                                        by Vida
                                        at Rashid Yachts &amp; Marina</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">20
                                        units</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/greencrest-at-dubai-hills-estate"><span>Greencrest
                                        at Dubai
                                        Hills Estate</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">20
                                        units</span></a></div>
                        </div>
                        <div data-testid="site-header-mega-column"
                            class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i:2">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                By community</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/dubai-creek-harbour"><span>Dubai Creek
                                        Harbour</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">19
                                        releases</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/dubai-hills-estate"><span>Dubai Hills
                                        Estate</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">12
                                        releases</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/emaar-south"><span>Emaar
                                        South</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">12
                                        releases</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/rashid-yachts-marina"><span>Rashid Yachts
                                        &amp;
                                        Marina</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">9
                                        releases</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/downtown-dubai"><span>Downtown
                                        Dubai</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">3
                                        releases</span></a></div>
                        </div>
                        <div data-testid="site-header-mega-feature"
                            class="mIo1JG_item mIo1JG_feature ms-auto w-[min(calc(var(--mega-rem)*22.5),100%)] min-w-[calc(var(--mega-rem)*12.5)] shrink"
                            style="--i:3">

                            <div class="relative aspect-[16/10] overflow-hidden bg-[#26241f]">
                                <img src="{{ asset('assets/frontend/images/mega_launches_valia_54abb0670e.webp') }}"
                                    alt="Valia" loading="lazy" decoding="async" class="mIo1JG_featureImage object-cover"
                                    style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent"
                                    width="1600" height="1000">
                            </div>

                            <div
                                class="mt-[var(--mega-rem)] flex items-baseline justify-between gap-[calc(var(--mega-rem)*0.875)]">
                                <div>
                                    <p
                                        class="font-nav font-semibold uppercase m-0 text-[9.5px] tracking-[0.22em] text-ink-eyebrow-neutral-on-inverse">
                                        Newly launched</p>
                                    <p
                                        class="mt-[calc(var(--mega-rem)*0.3125)] mb-0 font-display text-[20px] leading-[1.1] text-ink-on-inverse">
                                        Valia</p>
                                    <p
                                        class="mt-[calc(var(--mega-rem)*0.1875)] mb-0 font-body text-[12.5px] text-[rgba(var(--em-rgb-on-inverse),0.6)]">
                                        Dubai Creek Harbour</p>
                                </div><a data-testid="site-header-mega-feature-cta"
                                    class="mIo1JG_featureCta flex-none border-b border-[rgba(var(--em-rgb-on-inverse),0.5)] pb-[3px] bg-transparent font-nav text-[10.5px] font-semibold uppercase tracking-[0.16em] text-ink-on-inverse whitespace-nowrap no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/valia-at-dubai-creek-harbour">Explore</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div data-testid="site-header-mega-panel" role="region" aria-label="Communities" data-mega-panel="communities"
                hidden=""
                class="mIo1JG_panel pointer-events-auto absolute start-0 end-0 top-[var(--em-header-height)] border-b border-[rgba(var(--em-rgb-sand),0.18)] bg-[rgba(16,15,13,0.93)] text-ink-on-inverse shadow-modal backdrop-blur-[28px] backdrop-saturate-[1.25]">
                <div
                    class="mx-auto max-w-[calc(var(--mega-rem)*93.75)] px-[clamp(20px,4vw,64px)] pt-[clamp(34px,3.6vw,50px)] pb-[clamp(40px,4.2vw,58px)]">
                    <div class="mb-[clamp(24px,2.6vw,34px)] flex items-baseline gap-[calc(var(--mega-rem)*1.25)]">
                        <p
                            class="font-nav font-semibold uppercase m-0 whitespace-nowrap text-[10px] tracking-[0.3em] text-ink-eyebrow-neutral-on-inverse">
                            Communities</p><span class="h-px flex-1 bg-[rgba(var(--em-rgb-on-inverse),0.16)]"
                            aria-hidden="true"></span>
                        <p class="m-0 whitespace-nowrap font-body text-[12.5px] text-[rgba(var(--em-rgb-on-inverse),0.55)]">
                            Ten
                            communities across the UAE</p>
                    </div>
                    <div data-testid="site-header-mega-columns" class="flex flex-nowrap gap-[clamp(30px,4vw,84px)]">
                        <div data-testid="site-header-mega-column"
                            class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i:0">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                Flagship</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/downtown-dubai"><span>Downtown
                                        Dubai</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">17
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/dubai-creek-harbour"><span>Dubai Creek
                                        Harbour</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">41
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/dubai-hills-estate"><span>Dubai Hills
                                        Estate</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">43
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/emaar-beachfront"><span>Emaar
                                        Beachfront</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">11
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/emaar-south"><span>Emaar
                                        South</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">30
                                        collections</span></a>
                            </div>
                        </div>
                        <div data-testid="site-header-mega-column"
                            class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i:1">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                Rising</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/the-heights-country-club-wellness"><span>The
                                        Heights
                                        Country Club</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">3
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/the-oasis"><span>The Oasis</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">9
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/the-valley"><span>The Valley</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">24
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/rashid-yachts-marina"><span>Rashid Yachts
                                        &amp;
                                        Marina</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">19
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/grand-polo-club-and-resort"><span>Grand
                                        Polo Club &amp;
                                        Resort</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">12
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities"><span>All communities</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Overview</span></a>
                            </div>
                        </div>
                        <div data-testid="site-header-mega-feature"
                            class="mIo1JG_item mIo1JG_feature ms-auto w-[min(calc(var(--mega-rem)*22.5),100%)] min-w-[calc(var(--mega-rem)*12.5)] shrink"
                            style="--i:2">
                            <div class="relative aspect-[16/10] overflow-hidden bg-[#26241f]"><img alt="The Oasis"
                                    loading="lazy" decoding="async" data-nimg="fill"
                                    class="mIo1JG_featureImage object-cover"
                                    style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent"
                                    sizes="360px"
                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=2560&amp;q=75 2560w"
                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/mega_places_oasis_d99e005623.jpeg">
                            </div>
                            <div
                                class="mt-[var(--mega-rem)] flex items-baseline justify-between gap-[calc(var(--mega-rem)*0.875)]">
                                <div>
                                    <p
                                        class="font-nav font-semibold uppercase m-0 text-[9.5px] tracking-[0.22em] text-ink-eyebrow-neutral-on-inverse">
                                        New phases</p>
                                    <p
                                        class="mt-[calc(var(--mega-rem)*0.3125)] mb-0 font-display text-[20px] leading-[1.1] text-ink-on-inverse">
                                        The Oasis</p>
                                    <p
                                        class="mt-[calc(var(--mega-rem)*0.1875)] mb-0 font-body text-[12.5px] text-[rgba(var(--em-rgb-on-inverse),0.6)]">
                                        Dubailand · Villas &amp; mansions</p>
                                </div><a data-testid="site-header-mega-feature-cta"
                                    class="mIo1JG_featureCta flex-none border-b border-[rgba(var(--em-rgb-on-inverse),0.5)] pb-[3px] bg-transparent font-nav text-[10.5px] font-semibold uppercase tracking-[0.16em] text-ink-on-inverse whitespace-nowrap no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/the-oasis">Explore</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <main data-testid="site-chrome-main" id="main-content"
            class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0"><svg class="mark-sprite"
                xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                <symbol id="mark-e" viewBox="0 0 70 100" fill="currentColor" fill-rule="evenodd">
                    <path d="M4 9h58.5v8.2H19.2v25.6h33.2v7.8H19.2v26.4H64v8.2H4V9Zm8.4 8.2v65.8h-3.2V17.2h3.2Z"></path>
                </symbol>
                <symbol id="mark-m" viewBox="0 0 96 100" fill="currentColor" fill-rule="evenodd">
                    <path d="M4 9h15.6L48 47.2 76.4 9H92v82H76.4V38.6L48 67.8 19.6 38.6V91H4V9Z"></path>
                </symbol>
                <symbol id="mark-a" viewBox="0 0 80 100" fill="currentColor" fill-rule="evenodd">
                    <path d="M40 8 78 91H61.4L54.2 70.2H25.8L18.6 91H2L40 8Zm0 24.5L28.8 62.2h22.4L40 32.5Z"></path>
                </symbol>
                <symbol id="mark-r" viewBox="0 0 76 100" fill="currentColor" fill-rule="evenodd">
                    <path
                        d="M5 9h46.2c12.6 0 20.4 7.4 20.4 19.2 0 9.6-5.2 16.4-14.6 18.8L73 91H56.6L40.8 50.2H18.4V91H5V9Zm13.4 8.4V42h26.8c7.2 0 11.4-3.6 11.4-10.6 0-7-4.2-10.6-11.4-10.6H18.4Z">
                    </path>
                </symbol>
                <symbol id="emaar-e" viewBox="0 0 28 38" fill="currentColor" fill-rule="evenodd">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M27.8283 34.0275L27.2571 37.7969H0C1.12707 35.19 1.05477 33.7196 1.05477 31.8414V5.9508C1.05477 4.13488 1.12707 2.52583 0 0H8.17271H26.6017L26.6479 3.83399C26.1489 3.63066 25.7507 3.45906 25.381 3.29686C24.3961 2.93015 23.1411 2.59047 21.8445 2.5987H7.26134V17.3975H24.3677L23.5298 20.3053H7.26134V35.1183H22.6883C25.2921 35.1606 27.8722 33.702 27.8722 33.702L27.7987 34.0275H27.8283Z">
                    </path>
                </symbol>
                <symbol id="emaar-m" viewBox="0 0 48 38" fill="currentColor" fill-rule="evenodd">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M38.9983 37.7957C39.368 35.9304 39.368 33.3082 39.0682 31.1609L36.6481 13.3555L23.4314 37.7793H20.9082L7.46639 12.2518L4.86025 31.557C4.57463 33.7807 4.48813 36.6039 4.72752 37.7957H0C0.911375 35.8587 1.13774 35.0278 1.56676 31.8473L5.84038 0H8.02222L23.7017 29.7211L39.368 0H41.0059L45.4241 31.7815C45.8638 34.9514 46.1921 35.8587 47.0738 37.7957H38.9983Z">
                    </path>
                </symbol>
                <symbol id="emaar-a" viewBox="0 0 39 38" fill="currentColor" fill-rule="evenodd">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M33.9768 31.624L19.5358 0H17.8814L3.21056 32.5325C2.09772 34.9549 1.56557 35.8505 0 37.7969H0.0272618H4.40755H4.93491L11.1392 23.9525H23.8012L30.0931 37.7969H38.4555C36.2428 35.6789 35.5187 34.714 33.9768 31.624ZM12.3646 21.3185L17.4228 10.0269L22.5852 21.3185H12.3646Z">
                    </path>
                </symbol>
                <symbol id="emaar-a2" viewBox="0 0 39 38" fill="currentColor" fill-rule="evenodd">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M33.9792 31.624L19.5394 0H17.8803L3.2141 32.5325C2.10006 34.9549 1.56913 35.8505 0 37.7969H0.0296347H4.40993H4.9385L11.1487 23.9525H23.8048L30.0955 37.7969H38.459C36.2464 35.6789 35.5211 34.714 33.9792 31.624ZM12.3669 21.3185L17.4299 10.0269L22.5888 21.3185H12.3669Z">
                    </path>
                </symbol>
                <symbol id="emaar-r" viewBox="0 0 34 38" fill="currentColor" fill-rule="evenodd">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M15.4104 20.1468L17.0068 19.9893C22.3731 19.2053 26.9442 16.1095 26.9442 10.3737C26.9442 -0.500584 13.7607 0.00363139 8.17627 0.00363139H0C1.12351 2.53063 1.05477 4.13969 1.05477 5.9556V31.8662C1.05477 33.742 1.12351 35.2124 0 37.8193H8.32914C7.26488 35.2124 7.26487 33.742 7.26487 31.8662V20.2243C8.06248 20.2725 9.29978 20.5288 11.0514 22.5821C17.1916 29.8293 22.0934 34.4038 25.8799 37.8464H33.5727C32.8154 37.1141 15.4104 20.1468 15.4104 20.1468ZM7.26255 18.3508V2.23445C19.2254 1.75726 20.4508 7.66103 20.5823 10.3714C20.6961 13.1805 19.5098 16.5079 15.9923 17.8396L16.0088 17.8231C16.0088 17.8231 15.9496 17.8454 15.8358 17.896C13.9538 18.7058 7.26255 18.3508 7.26255 18.3508Z">
                    </path>
                </symbol>
                <symbol id="mark-0" viewBox="0 0 56 100" fill="currentColor" fill-rule="evenodd">
                    <path
                        d="M28 8c14.4 0 22 12.6 22 42s-7.6 42-22 42S6 79.4 6 50 13.6 8 28 8Zm0 12.2c-7.6 0-10.6 8.8-10.6 29.8S20.4 79.8 28 79.8s10.6-8.8 10.6-29.8S35.6 20.2 28 20.2Z">
                    </path>
                </symbol>
                <symbol id="mark-1" viewBox="0 0 56 100" fill="currentColor">
                    <path d="M16.4 22.5 31.2 9h8.4v74.2H50v7.8H6v-7.8h17.6V24.8l-7.2 5.4-3.2-7.7Z"></path>
                </symbol>
                <symbol id="mark-2" viewBox="0 0 56 100" fill="currentColor">
                    <path
                        d="M8 17.2c0-6.6 8.4-9.2 20.8-9.2 13.6 0 21.6 5.8 21.6 16.4 0 10.2-6.4 15.6-16.8 23.4L14.4 64.6V75.4h33.2v7.8H6.4V61.8L29 42.4c7.4-5.6 10.2-8.8 10.2-14.2 0-5-3.4-7.8-10.2-7.8-7.4 0-10.6 2.6-10.8 7.6H8Z">
                    </path>
                </symbol>
                <symbol id="mark-3" viewBox="0 0 56 100" fill="currentColor">
                    <path
                        d="M10.2 9h32.4c10.2 0 16 6.2 16 15.8 0 8-4.2 13.2-11.6 15.2 8.8 1.8 14 8.2 14 17.8 0 12.8-8.8 20.4-23.6 20.4H10.2v-8.2h25.2c8.6 0 13.4-4.2 13.4-12 0-7.4-4.8-11.4-13.8-11.4H21.4v-7.4h13.2c7.6 0 12-3.6 12-10.2 0-6.4-4.2-9.6-12.2-9.6H10.2V9Z">
                    </path>
                </symbol>
                <symbol id="mark-4" viewBox="0 0 56 100" fill="currentColor" fill-rule="evenodd">
                    <path
                        d="M33.6 9 8 61.4v7.2h25.6V91h10.8V68.6H50v-7.2h-5.6L44.2 9H33.6Zm1.6 16.4 1.2 36.2H19.8L35.2 25.4Z">
                    </path>
                </symbol>
                <symbol id="mark-5" viewBox="0 0 56 100" fill="currentColor">
                    <path
                        d="M12.2 9h33.2v8.2H22.6v22.4h16.4c12.2 0 18.8 7.6 18.8 19.8 0 13.4-9.2 22.8-24.6 22.8-13.2 0-21.8-6.4-24-17.2l10.2-2.2c1.4 6.6 6.4 10.6 13.8 10.6 8.4 0 13.4-5.2 13.4-13.8 0-8-4.8-12.2-13.6-12.2H12.2V9Z">
                    </path>
                </symbol>
                <symbol id="mark-6" viewBox="0 0 56 100" fill="currentColor" fill-rule="evenodd">
                    <path
                        d="M29.4 8c14.2 0 22.2 7.6 23.4 18.6l-10.6 1.8c-.8-6.2-5.4-10-12.4-10-11.2 0-16.6 10.8-16.6 31.2 2.4-4.4 7.8-7.2 14.6-7.2 13.6 0 22.2 8.6 22.2 21.8 0 14-9.8 23-23.8 23C11.2 87.2 5 72.8 5 49.6 5 22.4 13.8 8 29.4 8Zm-1.2 42.6c-7.6 0-12.2 5.2-12.2 13.6s4.6 13.6 12.2 13.6 12.2-5.2 12.2-13.6-4.6-13.6-12.2-13.6Z">
                    </path>
                </symbol>
                <symbol id="mark-7" viewBox="0 0 56 100" fill="currentColor">
                    <path d="M8 9h40.4v8.4L24.6 91h-11.4L37.4 17.4H8V9Z"></path>
                </symbol>
                <symbol id="mark-8" viewBox="0 0 56 100" fill="currentColor" fill-rule="evenodd">
                    <path
                        d="M28 8c13.2 0 21.4 7.2 21.4 17.8 0 7.4-3.8 12.8-10.4 15.4 8.6 2.8 13.6 9.6 13.6 18.8C52.6 75.2 42.4 87 28 87S3.4 75.2 3.4 60c0-9.2 5-16 13.6-18.8C10.4 38.6 6.6 33.2 6.6 25.8 6.6 15.2 14.8 8 28 8Zm0 8.6c-6.8 0-10.6 3.6-10.6 9.2S21.2 35 28 35s10.6-3.6 10.6-9.2S34.8 16.6 28 16.6Zm0 32.2c-8.2 0-13.2 5.4-13.2 13.4S19.8 75.6 28 75.6s13.2-5.4 13.2-13.4S36.2 48.8 28 48.8Z">
                    </path>
                </symbol>
                <symbol id="mark-9" viewBox="0 0 56 100" fill="currentColor" fill-rule="evenodd">
                    <path
                        d="M26.6 8C40.8 8 51 20.6 51 42.8c0 27.2-8.8 44.4-24.4 44.4-14 0-22-7.4-23.4-18.4l10.6-1.8c.8 6.2 5.2 10 12.2 10 11.4 0 17-11.2 17-31.8-2.4 4.4-7.8 7.2-14.6 7.2C15.8 52.4 7 43.8 7 30.6 7 16.6 16.8 8 26.6 8Zm1.4 10.4c-7.6 0-12.2 5-12.2 13.2S20.4 44.8 28 44.8s12.2-5 12.2-13.2S35.6 18.4 28 18.4Z">
                    </path>
                </symbol>
            </svg>
            <div data-testid="home-page" class="page" data-page="true" data-discover-v3-bound="">
                <section data-testid="home-hero" id="top" class="hero-shutter is-shutter" aria-label="Property search"
                    style="position: sticky; top: 0px; z-index: 10;">

                    <div class="hero-shutter__scene">
                        <div class="hero-shutter__layer hero-shutter__layer--video" data-depth-scroll="1"
                            data-depth-mouse="12">

                            <picture>
                                <source type="image/avif" srcset="{{ asset('assets/frontend/images/banner-poster.avif') }}"
                                    sizes="100vw">

                                <source type="image/webp" srcset="{{ asset('assets/frontend/images/banner-poster.webp') }}"
                                    sizes="100vw">

                                <img class="hero-shutter__poster"
                                    src="{{ asset('assets/frontend/images/banner-poster.jpg') }}"
                                    alt="Burj Khalifa, Downtown Dubai" width="1920" height="1080" fetchpriority="high"
                                    decoding="async">
                            </picture>

                            <video class="hero-shutter__video" autoplay muted loop playsinline preload="auto"
                                poster="{{ asset('assets/frontend/images/banner-poster.jpg') }}" aria-hidden="true">

                                <source src="{{ asset('assets/frontend/videos/bannerc164.mp4') }}" type="video/mp4">

                            </video>

                        </div>
                        <div class="hero-shutter__veil" aria-hidden="true"></div><button
                            data-testid="home-hero-video-toggle" type="button"
                            class="comm-collage__ctrl hero-shutter__film-ctrl is-shown" data-hero-film-toggle="true"
                            aria-label="Play video" fdprocessedid="9r3zhe"><span data-ic-pause="true" hidden=""><svg
                                    width="12" height="12" viewBox="0 0 12 12" aria-hidden="true">
                                    <rect x="2" y="1.5" width="2.6" height="9" rx="0.8" fill="currentColor"></rect>
                                    <rect x="7.4" y="1.5" width="2.6" height="9" rx="0.8" fill="currentColor"></rect>
                                </svg></span><span data-ic-play="true"><svg width="12" height="12" viewBox="0 0 12 12"
                                    aria-hidden="true">
                                    <path d="M3.2 1.8v8.4L10.4 6z" fill="currentColor"></path>
                                </svg></span></button>
                        <div data-testid="home-hero-search-dock" class="hero-search-dock" data-hero-search-dock="true"
                            style="">
                            <div class="hero-search-dock__inner">
                                <form data-testid="home-search-form"
                                    class="banner-search banner-search--hero banner-search--address is-visible"
                                    data-hero-search="true" data-status="Any" aria-label="Search properties">
                                    <div class="banner-search__grid"><button data-testid="home-search-compact" type="button"
                                            class="banner-search__compact" data-search-compact="true"
                                            aria-label="Find homes"><svg class="banner-search__compact-icon" width="18"
                                                height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.6">
                                                </circle>
                                                <path d="M16.2 16.2L21 21" stroke="currentColor" stroke-width="1.6"
                                                    stroke-linecap="round"></path>
                                            </svg><span class="banner-search__compact-label">Search</span><span
                                                class="banner-search__compact-go">Search</span></button><label
                                            class="banner-search__field" style="--i:0" aria-haspopup="listbox"
                                            tabindex="0"><span class="banner-search__label">Community</span><select
                                                data-testid="home-search-select" data-search-field="community"
                                                aria-label="Community" fdprocessedid="v43pvq">
                                                <option value="Any" selected="">Any</option>
                                                <option value="Downtown Dubai">Downtown Dubai</option>
                                                <option value="Dubai Creek Harbour">Dubai Creek Harbour</option>
                                                <option value="Dubai Hills Estate">Dubai Hills Estate</option>
                                                <option value="Emaar Beachfront">Emaar Beachfront</option>
                                                <option value="Emaar South">Emaar South</option>
                                                <option value="The Heights Country Club">The Heights Country Club and
                                                    Wellness</option>
                                                <option value="The Oasis">The Oasis by Emaar</option>
                                                <option value="The Valley">The Valley</option>
                                                <option value="Rashid Yachts &amp; Marina">Rashid Yachts &amp; Marina
                                                </option>
                                                <option value="Grand Polo Club &amp; Resort">Grand Polo Club &amp; Resort
                                                </option>
                                            </select></label><span class="banner-search__divider"
                                            aria-hidden="true"></span><label class="banner-search__field" style="--i:1"
                                            aria-haspopup="listbox" tabindex="0"><span class="banner-search__label">Property
                                                Type</span><select data-testid="home-search-select" data-search-field="type"
                                                aria-label="Property type" fdprocessedid="2efmp">
                                                <option value="Any" selected="">Any</option>
                                                <option value="Apartment">Apartment</option>
                                                <option value="Villa">Villa</option>
                                                <option value="Townhouse">Townhouse</option>
                                            </select></label><span class="banner-search__divider"
                                            aria-hidden="true"></span><label class="banner-search__field" style="--i:2"
                                            aria-haspopup="listbox" tabindex="0"><span
                                                class="banner-search__label">Bedrooms</span><select
                                                data-testid="home-search-select" data-search-field="bedrooms"
                                                aria-label="Bedrooms" fdprocessedid="i7aa8l">
                                                <option value="Any" selected="">Any</option>
                                                <option value="1">1 bedroom</option>
                                                <option value="2">2 bedrooms</option>
                                                <option value="3">3 bedrooms</option>
                                                <option value="4">4 bedrooms</option>
                                                <option value="5+">5+ bedrooms</option>
                                            </select></label><span class="banner-search__divider"
                                            aria-hidden="true"></span><label class="banner-search__field" style="--i:3"
                                            aria-haspopup="listbox" tabindex="0"><span
                                                class="banner-search__label">Price</span><select
                                                data-testid="home-search-select" data-search-field="price"
                                                aria-label="Price range" fdprocessedid="jurmie">
                                                <option value="any" selected="">Any</option>
                                                <option value="1.5">Under AED 1.5M</option>
                                                <option value="2">Under AED 2M</option>
                                                <option value="3">Under AED 3M</option>
                                                <option value="5">Under AED 5M</option>
                                                <option value="10">Under AED 10M</option>
                                                <option value="10plus">AED 10M+</option>
                                            </select></label><span class="banner-search__divider" aria-hidden="true"></span>
                                        <div class="banner-search__actions" style="--i:4"><button
                                                data-testid="home-search-filter-trigger" type="button"
                                                class="banner-search__filter" data-search-filter="true"
                                                aria-label="Advanced filters" aria-expanded="false"
                                                fdprocessedid="gtmjwkf"><svg width="16" height="16" viewBox="0 0 16 16"
                                                    fill="none" aria-hidden="true">
                                                    <path d="M2 4.5h5.2M11.9 4.5H14M2 11.5h2.1M8.8 11.5H14"
                                                        stroke="currentColor" stroke-width="1.3" stroke-linecap="round">
                                                    </path>
                                                    <circle cx="9.6" cy="4.5" r="1.9" stroke="currentColor"
                                                        stroke-width="1.3"></circle>
                                                    <circle cx="6.4" cy="11.5" r="1.9" stroke="currentColor"
                                                        stroke-width="1.3"></circle>
                                                </svg></button><button data-testid="home-search-submit" type="submit"
                                                class="banner-search__submit" fdprocessedid="tzz8p">Search</button></div>
                                    </div>
                                </form>
                                <div class="field-tray" data-field-tray="" hidden="">
                                    <ul class="field-tray__list" data-field-tray-list="" role="listbox"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script async src="{{ asset('assets/frontend/js/home-hero.js') }}"></script>
                </section>

                <section data-testid="home-launch" id="launching"
                    class="launch-scroll launch-scroll--cover launch-scroll--flip is-shutter is-open" aria-label="Launching"
                    style="position: sticky; top: -2188px; z-index: 11; --zoom: 0; --through: 0; --wipe: 0.7863; --rise: 1.0000; --enter: 1.000; --cover: 0.000;">
                    <div class="launch-flip-track" data-launch-flip-track="true">
                        <div class="launch-flip-pin" data-launch-flip-pin="true" style="opacity: 1;">
                            <div class="launch-flip__under" data-launch-flip-under="true" aria-hidden="true"></div>
                            <div class="launch-scroll__intro" data-launch-intro="true">
                                <div class="launch-flip__veil" aria-hidden="true"></div>
                                <div class="launch-flip__stage" data-launch-flip-stage="true">
                                    <div class="launch-scroll__intro-inner" data-launch-flip-source="true">
                                        <p class="launch-scroll__kicker">Our Flagship Projects</p>
                                        <h2 data-testid="home-launch-heading" class="launch-scroll__heading"
                                            data-choreo="true" data-choreo-ready="1"
                                            aria-label="Unveil the Latest in Exceptional Living" style="--scene: 0.8157;">
                                            <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                                    style="--i: 0.0000;">T</span><span class="choreo-char"
                                                    style="--i: 0.6818;">h</span><span class="choreo-char"
                                                    style="--i: 3.4091;">e</span></span> <span class="choreo-word"
                                                aria-hidden="true"><span class="choreo-char"
                                                    style="--i: 4.0909;">K</span><span class="choreo-char"
                                                    style="--i: 4.7727;">o</span><span class="choreo-char"
                                                    style="--i: 4.7727;">r</span><span class="choreo-char"
                                                    style="--i: 5.4545;">e</span></span> <span class="choreo-word"
                                                aria-hidden="true"><span class="choreo-char"
                                                    style="--i: 6.1364;">V</span><span class="choreo-char"
                                                    style="--i: 6.8182;">i</span><span class="choreo-char"
                                                    style="--i: 7.5000;">l</span><span class="choreo-char"
                                                    style="--i: 8.1818;">l</span><span class="choreo-char"
                                                    style="--i: 8.8636;">e</span><span class="choreo-char"
                                                    style="--i: 9.5455;">t</span></span>
                                            <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                                    style="--i: 10.2273;">i</span><span class="choreo-char"
                                                    style="--i: 10.9091;">n</span></span>
                                            <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                                    style="--i: 11.5909;">E</span><span class="choreo-char"
                                                    style="--i: 12.2727;">x</span><span class="choreo-char"
                                                    style="--i: 12.9545;">c</span><span class="choreo-char"
                                                    style="--i: 13.6364;">e</span><span class="choreo-char"
                                                    style="--i: 14.3182;">p</span><span class="choreo-char"
                                                    style="--i: 15.0000;">t</span><span class="choreo-char"
                                                    style="--i: 15.6818;">i</span><span class="choreo-char"
                                                    style="--i: 16.3636;">o</span><span class="choreo-char"
                                                    style="--i: 17.0455;">n</span><span class="choreo-char"
                                                    style="--i: 17.7273;">a</span><span class="choreo-char"
                                                    style="--i: 18.4091;">l</span></span>
                                            <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                                    style="--i: 19.0909;">L</span><span class="choreo-char"
                                                    style="--i: 19.7727;">i</span><span class="choreo-char"
                                                    style="--i: 20.4545;">v</span><span class="choreo-char"
                                                    style="--i: 21.1364;">i</span><span class="choreo-char"
                                                    style="--i: 21.8182;">n</span><span class="choreo-char"
                                                    style="--i: 22.5000;">g</span></span>
                                        </h2>
                                        <div class="launch-scroll__rule" aria-hidden="true"></div>
                                        <p class="launch-scroll__lede">Explore the latest residences taking shape across
                                            Sumiramsairealtors masterplans,
                                            each responding to the character, light and landscape of its setting. View every
                                            release, its
                                            location and starting price.</p><a data-testid="home-launch-cue"
                                            class="fold-cue launch-scroll__cue" href="#" data-fold-cue="true"><span
                                                class="fold-cue__label">Scroll to explore</span><span
                                                class="fold-cue__track" aria-hidden="true"><span
                                                    class="fold-cue__trace"></span></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div data-testid="home-launch-list" class="launch-scroll__stack" data-launch-stack="true">
                        <article id="launch-first" class="launch-scroll__panel is-inview" data-launch-panel="true"
                            data-testid="home-launch-item" style="--copy-rise: 0.7863; --panel-in: 0.7863;">
                            <div class="launch-scroll__frame" style="--grad-end: 106px;">
                                <div class="launch-scroll__visual"><video autoplay muted loop playsinline preload="auto"
                                        aria-label="Valia residences film" data-launch-video="true"
                                        poster="{{ asset('assets/frontend/images/The koru ville website banner image.webp') }}">
                                        <source src="{{ asset('assets/frontend/videos/valia_89d943758d.mp4') }}"
                                            type="video/mp4">
                                    </video></div>
                                <div class="launch-scroll__scrim"></div>
                                <div class="launch-scroll__copy">
                                    <p class="launch-scroll__index">01 / 03</p>
                                    <h3 class="launch-scroll__name">The Koru Ville</h3>
                                    <p class="launch-scroll__place"> Kilawali, Jim Corbett, Uttarakhand</p>
                                    <!-- <p class="launch-scroll__homes">Apartments<i aria-hidden="true">/</i>1–4 bedrooms</p> -->
                                    <dl class="launch-scroll__facts">
                                        <div>
                                            <dt>From</dt>
                                            <dd class="launch-scroll__price">Starting Price: ₹ 34990/ Sq.Yd*</dd>
                                        </div>
                                    </dl>
                                    <div data-testid="home-launch-acts" class="launch-scroll__acts"><a
                                            data-testid="home-launch-explore-link"
                                            class="launch-scroll__act launch-scroll__act--explore" href="#"><span
                                                class="launch-scroll__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->The Koru Ville</span></span><span class="launch-scroll__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-launch-register-trigger" type="button"
                                            class="launch-scroll__act launch-scroll__act--register" aria-haspopup="dialog"
                                            data-project="Valia" fdprocessedid="z3hy0k">Register<span
                                                class="visually-hidden"> <!-- -->The Koru Ville</span></button></div>
                                </div>
                            </div>
                        </article>
                        <article class="launch-scroll__panel" data-launch-panel="true" data-testid="home-launch-item"
                            style="--copy-rise: 0.0000; --panel-in: 0.0000;">
                            <div class="launch-scroll__frame" style="--grad-end: 200px;">
                                <div class="launch-scroll__visual"><video autoplay muted loop playsinline preload="auto"
                                        aria-label="Valia residences film" data-launch-video="true"
                                        poster="{{ asset('assets/frontend/images/The_HanuDharaa_banner.webp') }}">
                                        <source src="{{ asset('assets/frontend/videos/golf_fields_a263541ff6.mp4') }}"
                                            type="video/mp4">
                                    </video>
                                </div>
                                <div class="launch-scroll__scrim"></div>
                                <div class="launch-scroll__copy">
                                    <p class="launch-scroll__index">02 / 03</p>
                                    <h3 class="launch-scroll__name">The Hanudharaa Dholera</h3>
                                    <p class="launch-scroll__place">Kotda, Dholera, Gujarat</p>
                                    <!-- <p class="launch-scroll__homes">Apartments &amp; Townhouses<i
                                                                                                aria-hidden="true">/</i>1–3
                                                                                            bedrooms</p> -->
                                    <dl class="launch-scroll__facts">
                                        <div>
                                            <dt>From</dt>
                                            <dd class="launch-scroll__price">Starting Price: ₹ 9999*/ Sq.yd.</dd>
                                        </div>
                                    </dl>
                                    <div data-testid="home-launch-acts" class="launch-scroll__acts"><a
                                            data-testid="home-launch-explore-link"
                                            class="launch-scroll__act launch-scroll__act--explore" href="#"><span
                                                class="launch-scroll__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->The Hanudharaa Dholera</span></span><span
                                                class="launch-scroll__act-a" aria-hidden="true">→</span></a><button
                                            data-testid="home-launch-register-trigger" type="button"
                                            class="launch-scroll__act launch-scroll__act--register" aria-haspopup="dialog"
                                            data-project="Golf Fields" fdprocessedid="rqull">Register<span
                                                class="visually-hidden"> in
                                                The Hanudharaa Dholera</span></button></div>
                                </div>
                            </div>
                        </article>
                        <!-- <article class="launch-scroll__panel" data-launch-panel="true" data-testid="home-launch-item"
                                                                                style="--copy-rise: 0.0000; --panel-in: 0.0000;">
                                                                                <div class="launch-scroll__frame" style="--grad-end: 116px;">
                                                                                    <div class="launch-scroll__visual"><video muted="" loop="" playsinline="" preload="none"
                                                                                            aria-label="Fior 1 residences film" data-launch-video="true"
                                                                                            data-video-src="/cms-media/uploads/fior_7b9b5f5487.mp4"
                                                                                            poster="/cms-media/uploads/fior_poster_800_a938a66a97.webp"></video></div>
                                                                                    <div class="launch-scroll__scrim"></div>
                                                                                    <div class="launch-scroll__copy">
                                                                                        <p class="launch-scroll__index">03 / 03</p>
                                                                                        <h3 class="launch-scroll__name">Fior 1</h3>
                                                                                        <p class="launch-scroll__place">Rashid Yachts &amp; Marina</p>
                                                                                        <p class="launch-scroll__homes">Apartments<i aria-hidden="true">/</i>1–3 bedrooms</p>
                                                                                        <dl class="launch-scroll__facts">
                                                                                            <div>
                                                                                                <dt>From</dt>
                                                                                                <dd class="launch-scroll__price">AED 2.2M</dd>
                                                                                            </div>
                                                                                        </dl>
                                                                                        <div data-testid="home-launch-acts" class="launch-scroll__acts"><a
                                                                                                data-testid="home-launch-explore-link"
                                                                                                class="launch-scroll__act launch-scroll__act--explore"
                                                                                                href="https://www.emaar.com/en/properties/fior-1-at-rashid-yachts-and-marina"><span
                                                                                                    class="launch-scroll__act-l">Explore<span class="visually-hidden">
                                                                                                       Fior
                                                                                                        1</span></span><span class="launch-scroll__act-a"
                                                                                                    aria-hidden="true">→</span></a><button
                                                                                                data-testid="home-launch-register-trigger" type="button"
                                                                                                class="launch-scroll__act launch-scroll__act--register" aria-haspopup="dialog"
                                                                                                data-project="Fior 1" fdprocessedid="wfb21">Register<span
                                                                                                    class="visually-hidden"> in Fior 1</span></button></div>
                                                                                    </div>
                                                                                </div>
                                                                            </article> -->
                    </div>
                    <div class="launch-scroll__rail is-active" data-launch-rail="true" aria-hidden="true"><button
                            type="button" class="launch-scroll__dot" data-launch-dot="0" aria-label="Launch 1"
                            data-active="true" fdprocessedid="9ncsrh"></button><button type="button"
                            class="launch-scroll__dot" data-launch-dot="1" aria-label="Launch 2" data-active="false"
                            fdprocessedid="tbdk3g"></button><button type="button" class="launch-scroll__dot"
                            data-launch-dot="2" aria-label="Launch 3" data-active="false" fdprocessedid="l1lece"></button>
                    </div>
                </section>

                <section id="why-choose-us" class="wcu" data-wcu="true" aria-labelledby="wcu-heading">
                    <div class="wcu__container">

                        <!-- Heading -->
                        <header class="wcu__head">

                            <h6 id="wcu-heading" class="wcu__title" data-wcu-rise="true" style="--i:0">Why Choose Us as Your
                                Real Estate Consultant</h6>

                            <p class="wcu__lede" data-wcu-rise="true" style="--i:1">Real estate decisions involve serious
                                money — we make sure every step is clear, verified, and in your interest.</p>
                        </header>

                        <div class="wcu__grid">

                            <!-- Card 1 -->
                            <article class="wcu-card" data-wcu-rise="true" style="--i:0">
                                <div class="wcu-card__media">
                                    <img class="wcu-card__img wcu-card__img--default"
                                        src="{{ asset('image/awards/Luxury Property Sales.png') }}"
                                        alt="Property Sales Logo" title="Property Sales Logo" width="210" height="210">
                                    <img class="wcu-card__img wcu-card__img--hover"
                                        src="{{ asset('image/awards/golden/Luxury Property Sales.png') }}"
                                        alt="Property Sales Logo" title="Property Sales Logo" width="210" height="210">
                                </div>
                                <div class="wcu-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <path d="M3 9.5L12 3l9 6.5V21H3V9.5z" />
                                        <path d="M9 21V12h6v9" />
                                    </svg></div>
                                <h3 class="wcu-card__title">Luxury Property Sales</h3>
                                <p class="wcu-card__desc">We work with serious buyers looking for premium residential flats
                                    and commercial properties across Noida's most in-demand sectors, as well as select
                                    locations in Gujarat and Uttarakhand. Every listing we present is independently verified
                                    for pricing, legal status, and builder credibility — so you are never walking into a
                                    transaction blind.</p>
                            </article>

                            <!-- Card 2 -->
                            <article class="wcu-card" data-wcu-rise="true" style="--i:1">
                                <div class="wcu-card__media">
                                    <img class="wcu-card__img wcu-card__img--default"
                                        src="{{ asset('image/awards/InvestmentAdvisory.png') }}"
                                        alt="InvestmentAdvisory Logo" title="InvestmentAdvisory Logo" width="210"
                                        height="210">
                                    <img class="wcu-card__img wcu-card__img--hover"
                                        src="{{ asset('image/awards/golden/InvestmentAdvisory.png') }}"
                                        alt="InvestmentAdvisory Logo" title="InvestmentAdvisory Logo" width="210"
                                        height="210">
                                </div>
                                <div class="wcu-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8v4l3 3" />
                                    </svg></div>
                                <h3 class="wcu-card__title">Investment Advisory</h3>
                                <p class="wcu-card__desc">Finding a property is straightforward. Finding one that genuinely
                                    delivers returns is not. Our investment advisory focuses on RERA-approved commercial and
                                    residential projects in Noida NCR, Gujarat, and Uttarakhand — where the location,
                                    developer track record, and demand fundamentals are strong, not just the brochure.</p>
                            </article>

                            <!-- Card 3 -->
                            <article class="wcu-card" data-wcu-rise="true" style="--i:2">
                                <div class="wcu-card__media">
                                    <img class="wcu-card__img wcu-card__img--default"
                                        src="{{ asset('image/awards/MarketValuation.png') }}" alt="MarketValuationLogo"
                                        title="MarketValuationLogo" width="210" height="210">
                                    <img class="wcu-card__img wcu-card__img--hover"
                                        src="{{ asset('image/awards/golden/MarketValuation.png') }}"
                                        alt="MarketValuationLogo" title="MarketValuationLogo" width="210" height="210">
                                </div>
                                <div class="wcu-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <rect x="2" y="7" width="20" height="14" rx="1" />
                                        <path d="M16 7V5a4 4 0 0 0-8 0v2" />
                                    </svg></div>
                                <h3 class="wcu-card__title">Market Valuation</h3>
                                <p class="wcu-card__desc">Before you buy any property in Noida, Gujarat, or Uttarakhand, you
                                    need to know what it is actually worth at the current market rate — not what the
                                    developer claims, and not an outdated estimate. We provide honest, ground-level
                                    valuations for retail shops, office spaces, flats, and plots based on current
                                    transaction data in the area.</p>
                            </article>

                            <!-- Card 4 -->
                            <article class="wcu-card" data-wcu-rise="true" style="--i:0">
                                <div class="wcu-card__media">
                                    <img class="wcu-card__img wcu-card__img--default"
                                        src="{{ asset('image/awards/Dedicated Consultant.png') }}"
                                        alt="Dedicated Consultant Logo" title="Dedicated Consultant Logo" width="210"
                                        height="210">
                                    <img class="wcu-card__img wcu-card__img--hover"
                                        src="{{ asset('image/awards/golden/Dedicated Consultant.png') }}"
                                        alt="Dedicated Consultant Logo" title="Dedicated Consultant Logo" width="210"
                                        height="210">
                                </div>
                                <div class="wcu-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                        <circle cx="12" cy="9" r="2.5" />
                                    </svg></div>
                                <h3 class="wcu-card__title">Dedicated Consultant</h3>
                                <p class="wcu-card__desc">From your first site visit to possession day, one consultant
                                    handles your case — not a rotating team. This means the person advising you already
                                    understands your budget, your timeline, and what matters most to you, without you having
                                    to repeat yourself at every meeting.</p>
                            </article>

                            <!-- Card 5 -->
                            <article class="wcu-card" data-wcu-rise="true" style="--i:1">
                                <div class="wcu-card__media">
                                    <img class="wcu-card__img wcu-card__img--default"
                                        src="{{ asset('image/awards/Legal & Compliance.png') }}"
                                        alt="Legal &amp; Compliance Logo" title="Legal &amp; Compliance Logo" width="210"
                                        height="210">
                                    <img class="wcu-card__img wcu-card__img--hover"
                                        src="{{ asset('image/awards/golden/Legal & Compliance.png') }}"
                                        alt="Legal &amp; Compliance Logo" title="Legal &amp; Compliance Logo" width="210"
                                        height="210">
                                </div>
                                <div class="wcu-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <path d="M9 17H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5" />
                                        <path d="M17 21a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" />
                                        <path d="M21 21l-2-2" />
                                    </svg></div>
                                <h3 class="wcu-card__title">Legal &amp; Compliance</h3>
                                <p class="wcu-card__desc">Property transactions involve RERA registration checks, title
                                    verification, builder-buyer agreement review, and registry documentation — all of which
                                    carry real financial risk if handled carelessly. Our team manages every legal and
                                    compliance step for both residential and commercial transactions, keeping your deal
                                    clean and documented from start to finish.</p>
                            </article>

                            <!-- Card 6 -->
                            <article class="wcu-card" data-wcu-rise="true" style="--i:2">
                                <div class="wcu-card__media">
                                    <img class="wcu-card__img wcu-card__img--default"
                                        src="{{ asset('image/awards/Commercial_Leasing.png') }}"
                                        alt="Commercial_Leasing Logo" title="Commercial_Leasing Logo" width="210"
                                        height="210">
                                    <img class="wcu-card__img wcu-card__img--hover"
                                        src="{{ asset('image/awards/golden/commercialleasing_hover.png') }}"
                                        alt="Commercial_Leasing Logo" title="Commercial_Leasing Logo" width="210"
                                        height="210">
                                </div>
                                <div class="wcu-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    </svg></div>
                                <h3 class="wcu-card__title">Commercial Leasing</h3>
                                <p class="wcu-card__desc">We help businesses and investors find reliable tenants for
                                    commercial shops, office spaces, and retail units across Noida NCR, Gujarat, and
                                    Uttarakhand. For residential properties, we match verified tenants with flats and
                                    apartments in key sectors. Every leasing assignment — commercial or residential — is
                                    handled with proper documentation, agreement drafting, and legal support from start to
                                    finish.</p>
                            </article>

                        </div>
                    </div>
                </section>
                <section data-testid="home-more-launches" id="more-launches" class="more-launches is-shutter"
                    aria-labelledby="more-launches-title" data-more-launches="true"
                    style="--scene: 0.0000; position: sticky; top: -48px; z-index: 12; --enter: 0.000; --cover: 0.000; transform: translate3d(0px, 0px, 0px);">
                    <div class="more-launches__inner">
                        <div class="more-launches__head">
                            <div class="more-launches__intro">
                                <p class="more-launches__eyebrow">Newly Launched</p>
                                <h2 data-testid="home-more-launches-title" class="more-launches__title"
                                    id="more-launches-title" data-choreo="true" data-choreo-ready="1"
                                    aria-label="Explore All Launches" style="--scene: 0.0000;">
                                    <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                            style="--i: 0.0000;">E</span><span class="choreo-char"
                                            style="--i: 1.0000;">x</span><span class="choreo-char"
                                            style="--i: 2.0000;">p</span><span class="choreo-char"
                                            style="--i: 3.0000;">l</span><span class="choreo-char"
                                            style="--i: 4.0000;">o</span><span class="choreo-char"
                                            style="--i: 5.0000;">r</span><span class="choreo-char"
                                            style="--i: 6.0000;">e</span></span> <span class="choreo-word"
                                        aria-hidden="true"><span class="choreo-char" style="--i: 7.0000;">A</span><span
                                            class="choreo-char" style="--i: 8.0000;">l</span><span class="choreo-char"
                                            style="--i: 9.0000;">l</span></span> <span class="choreo-word"
                                        aria-hidden="true"><span class="choreo-char" style="--i: 10.0000;">L</span><span
                                            class="choreo-char" style="--i: 11.0000;">a</span><span class="choreo-char"
                                            style="--i: 12.0000;">u</span><span class="choreo-char"
                                            style="--i: 13.0000;">n</span><span class="choreo-char"
                                            style="--i: 14.0000;">c</span><span class="choreo-char"
                                            style="--i: 15.0000;">h</span><span class="choreo-char"
                                            style="--i: 16.0000;">e</span><span class="choreo-char"
                                            style="--i: 17.0000;">s</span></span>
                                </h2>
                                <p class="more-launches__say" style="--delay:0.18">11 further releases across 5 communities.
                                    View each
                                    launch, its community and its starting price.</p>
                            </div><a data-testid="home-more-launches-all-link" class="more-launches__all"
                                style="--delay:0.26" href="https://www.emaar.com/en/latest-launches">View all
                                launches<!-- --> <span aria-hidden="true">→</span></a>
                        </div><span class="more-launches__rule" aria-hidden="true"></span>
                    </div>
                    <div class="more-launches__rail">
                        <p class="more-launches__say" data-hero-search-results role="status" hidden></p>
                        <ul data-testid="home-more-launches-list" class="more-launches__track" id="more-launches-track"
                            data-launches-track="true" tabindex="0" aria-label="More new launches">
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0">

                                <figure>
                                    <img src="{{ asset('assets/frontend/images/ph-golf-trails-at-emaar-south.jpeg') }}"
                                        alt="Golf Trails at Emaar South" loading="lazy" decoding="async" width="1600"
                                        height="900" style="width: 100%; height: 100%; object-fit: cover;">
                                </figure>

                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>Emaar South</span></p>
                                    <p class="more-launches__card-head">Golf Trails</p>
                                    <p class="more-launches__type">Apartments<i aria-hidden="true">/</i>1–3 bedrooms</p>
                                    <p class="more-launches__fact">from AED 1.91M<i aria-hidden="true">/</i>13 units
                                        available</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/golf-trails-at-emaar-south"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Golf
                                                    Trails</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Golf Trails at Emaar South" fdprocessedid="hu6e8m">Register<span
                                                class="visually-hidden"> <!-- -->in Golf Trails</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.06">

                                <figure class="more-launches__card-media">
                                    <img src="{{ asset('assets/frontend/images/ph-golf-vale-at-emaar-south.jpeg') }}"
                                        alt="Golf Vale, Emaar South" draggable="false" loading="lazy" width="1200"
                                        height="655" decoding="async" style="color: transparent;">
                                </figure>

                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>Emaar South</span></p>
                                    <p class="more-launches__card-head">Golf Vale</p>
                                    <p class="more-launches__type">Apartments &amp; Townhouses<i aria-hidden="true">/</i>1–3
                                        bedrooms</p>
                                    <p class="more-launches__fact">from AED 3.15M<i aria-hidden="true">/</i>9 units
                                        available</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/golf-vale-at-emaar-south"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Golf
                                                    Vale</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Golf Vale" fdprocessedid="pzu5c">Register<span
                                                class="visually-hidden"> <!-- -->in
                                                Golf Vale</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.12">
                                <figure class="more-launches__card-media"><img alt="Terra Woods, Expo Living"
                                        draggable="false" loading="lazy" width="1200" height="655" decoding="async"
                                        data-nimg="1" style="color:transparent"
                                        sizes="(max-width: 599px) 78vw, (max-width: 1023px) 46vw, 40vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-terra-woods-at-expo-living.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/ph-terra-woods-at-expo-living.jpeg">
                                </figure>
                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>Expo Living</span></p>
                                    <p class="more-launches__card-head">Terra Woods</p>
                                    <p class="more-launches__type">Apartments &amp; Townhouses<i aria-hidden="true">/</i>1–3
                                        bedrooms</p>
                                    <p class="more-launches__fact">from AED 1.60M<i aria-hidden="true">/</i>33 units
                                        available</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/terra-woods-at-expo-living"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Terra
                                                    Woods</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Terra Woods" fdprocessedid="nvlt6p">Register<span
                                                class="visually-hidden"> <!-- -->in
                                                Terra Woods</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.18">
                                <figure class="more-launches__card-media"><img
                                        alt="Serro 2, The Heights Country Club and Wellness" draggable="false"
                                        loading="lazy" width="1200" height="655" decoding="async" data-nimg="1"
                                        style="color:transparent"
                                        sizes="(max-width: 599px) 78vw, (max-width: 1023px) 46vw, 40vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-2-at-the-heights-country-club-and-wellness.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/ph-serro-2-at-the-heights-country-club-and-wellness.jpeg">
                                </figure>
                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>The Heights Country Club and Wellness</span></p>
                                    <p class="more-launches__card-head">Serro 2</p>
                                    <p class="more-launches__type">Villas<i aria-hidden="true">/</i>3–5 bedrooms</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/serro-2-at-the-heights-country-club-and-wellness"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Serro
                                                    2</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Serro 2" fdprocessedid="jwa7pb">Register<span
                                                class="visually-hidden"> <!-- -->in
                                                Serro 2</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.24">
                                <figure class="more-launches__card-media"><img
                                        alt="Serro, The Heights Country Club and Wellness" draggable="false" loading="lazy"
                                        width="1200" height="655" decoding="async" data-nimg="1" style="color:transparent"
                                        sizes="(max-width: 599px) 78vw, (max-width: 1023px) 46vw, 40vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-serro-at-the-heights-country-club-and-wellness.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/ph-serro-at-the-heights-country-club-and-wellness.jpeg">
                                </figure>
                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>The Heights Country Club and Wellness</span></p>
                                    <p class="more-launches__card-head">Serro</p>
                                    <p class="more-launches__type">Villas<i aria-hidden="true">/</i>3–5 bedrooms</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/serro-at-the-heights-country-club-and-wellness"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Serro</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Serro">Register<span class="visually-hidden"> <!-- -->in
                                                Serro</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.3">
                                <figure class="more-launches__card-media"><img
                                        alt="Salva, The Heights Country Club and Wellness" draggable="false" loading="lazy"
                                        width="1200" height="655" decoding="async" data-nimg="1" style="color:transparent"
                                        sizes="(max-width: 599px) 78vw, (max-width: 1023px) 46vw, 40vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-salva-at-the-heights-country-club-and-wellness.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/ph-salva-at-the-heights-country-club-and-wellness.jpeg">
                                </figure>
                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>The Heights Country Club and Wellness</span></p>
                                    <p class="more-launches__card-head">Salva</p>
                                    <p class="more-launches__type">Villas<i aria-hidden="true">/</i>3–5 bedrooms</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/salva-at-the-heights-country-club-and-wellness"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Salva</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Salva">Register<span class="visually-hidden"> <!-- -->in
                                                Salva</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.36">
                                <figure class="more-launches__card-media"><img alt="Greencrest, Dubai Hills Estate"
                                        draggable="false" loading="lazy" width="1200" height="655" decoding="async"
                                        data-nimg="1" style="color:transparent"
                                        sizes="(max-width: 599px) 78vw, (max-width: 1023px) 46vw, 40vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-greencrest-at-dubai-hills-estate.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/ph-greencrest-at-dubai-hills-estate.jpeg">
                                </figure>
                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>Dubai Hills Estate</span></p>
                                    <p class="more-launches__card-head">Greencrest</p>
                                    <p class="more-launches__type">Apartments<i aria-hidden="true">/</i>1–3 bedrooms</p>
                                    <p class="more-launches__fact">from AED 1.74M<i aria-hidden="true">/</i>20 units
                                        available</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/greencrest-at-dubai-hills-estate"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Greencrest</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Greencrest">Register<span class="visually-hidden"> <!-- -->in
                                                Greencrest</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.42">
                                <figure class="more-launches__card-media"><img alt="Vista Ridge, Emaar South"
                                        draggable="false" loading="lazy" width="1200" height="655" decoding="async"
                                        data-nimg="1" style="color:transparent"
                                        sizes="(max-width: 599px) 78vw, (max-width: 1023px) 46vw, 40vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-vista-ridge-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/ph-vista-ridge-at-emaar-south.jpeg">
                                </figure>
                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>Emaar South</span></p>
                                    <p class="more-launches__card-head">Vista Ridge</p>
                                    <p class="more-launches__type">Apartments &amp; Townhouses<i aria-hidden="true">/</i>1–3
                                        bedrooms</p>
                                    <p class="more-launches__fact">from AED 2.61M<i aria-hidden="true">/</i>10 units
                                        available</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/vista-ridge-at-emaar-south"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Vista
                                                    Ridge</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Vista Ridge">Register<span class="visually-hidden"> <!-- -->in
                                                Vista
                                                Ridge</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.42">
                                <figure class="more-launches__card-media"><img alt="Grove Ridge, Emaar South"
                                        draggable="false" loading="lazy" width="1200" height="655" decoding="async"
                                        data-nimg="1" style="color:transparent"
                                        sizes="(max-width: 599px) 78vw, (max-width: 1023px) 46vw, 40vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-grove-ridge-at-emaar-south.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/ph-grove-ridge-at-emaar-south.jpeg">
                                </figure>
                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>Emaar South</span></p>
                                    <p class="more-launches__card-head">Grove Ridge</p>
                                    <p class="more-launches__type">Apartments &amp; Townhouses<i aria-hidden="true">/</i>1–3
                                        bedrooms</p>
                                    <p class="more-launches__fact">from AED 2.63M<i aria-hidden="true">/</i>16 units
                                        available</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/grove-ridge-at-emaar-south"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Grove
                                                    Ridge</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Grove Ridge">Register<span class="visually-hidden"> <!-- -->in
                                                Grove
                                                Ridge</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.42">
                                <figure class="more-launches__card-media"><img alt="Creek Haven, Dubai Creek Harbour"
                                        draggable="false" loading="lazy" width="1200" height="655" decoding="async"
                                        data-nimg="1" style="color:transparent"
                                        sizes="(max-width: 599px) 78vw, (max-width: 1023px) 46vw, 40vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-haven-at-dubai-creek-harbour.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/ph-creek-haven-at-dubai-creek-harbour.jpeg">
                                </figure>
                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>Dubai Creek Harbour</span></p>
                                    <p class="more-launches__card-head">Creek Haven</p>
                                    <p class="more-launches__type">Apartments<i aria-hidden="true">/</i>1–3 bedrooms</p>
                                    <p class="more-launches__fact">from AED 3.17M<i aria-hidden="true">/</i>26 units
                                        available</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/creek-haven-at-dubai-creek-harbour"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Creek
                                                    Haven</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Creek Haven at Dubai Creek Harbour">Register<span
                                                class="visually-hidden"> <!-- -->in
                                                Creek Haven</span></button></div>
                                </div>
                            </li>
                            <li data-testid="home-more-launches-item" class="more-launches__card" style="--delay:0.42">
                                <figure class="more-launches__card-media"><img alt="Creek Bay, Dubai Creek Harbour"
                                        draggable="false" loading="lazy" width="1200" height="655" decoding="async"
                                        data-nimg="1" style="color:transparent"
                                        sizes="(max-width: 599px) 78vw, (max-width: 1023px) 46vw, 40vw"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fph-creek-bay-at-dubai-creek-harbour.jpg&amp;w=2560&amp;q=75 2560w"
                                        src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/ph-creek-bay-at-dubai-creek-harbour.jpeg">
                                </figure>
                                <div class="more-launches__card-body">
                                    <p class="more-launches__meta"><span>Dubai Creek Harbour</span></p>
                                    <p class="more-launches__card-head">Creek Bay</p>
                                    <p class="more-launches__type">Apartments<i aria-hidden="true">/</i>1–3 bedrooms</p>
                                    <p class="more-launches__fact">from AED 3.25M<i aria-hidden="true">/</i>16 units
                                        available</p>
                                    <div data-testid="home-more-launches-acts" class="more-launches__acts"><a
                                            data-testid="home-more-launches-explore-link"
                                            class="more-launches__act more-launches__act--explore" draggable="false"
                                            href="https://www.emaar.com/en/properties/creek-bay-at-dubai-creek-harbour"><span
                                                class="more-launches__act-l">Explore<span class="visually-hidden">
                                                    <!-- -->Creek
                                                    Bay</span></span><span class="more-launches__act-a"
                                                aria-hidden="true">→</span></a><button
                                            data-testid="home-more-launches-register-trigger" type="button"
                                            class="more-launches__act more-launches__act--register" aria-haspopup="dialog"
                                            data-project="Creek Bay">Register<span class="visually-hidden"> <!-- -->in Creek
                                                Bay</span></button>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <div class="more-launches__controls">
                            <div class="more-launches__progress" aria-hidden="true"><span data-launches-bar="true"
                                    style="width: 21.91%; left: 0%;"></span></div>
                            <div class="more-launches__arrows"><button type="button" data-testid="home-more-launches-prev"
                                    class="more-launches__arrow" data-launches-prev="true" aria-label="Previous launches"
                                    aria-controls="more-launches-track" disabled=""><svg viewBox="0 0 26 10" width="26"
                                        height="10" aria-hidden="true" focusable="false">
                                        <path d="M25 5H1M6 1L1 5l5 4" fill="none" stroke="currentColor" stroke-width="1.1">
                                        </path>
                                    </svg></button><button type="button" data-testid="home-more-launches-next"
                                    class="more-launches__arrow" data-launches-next="true" aria-label="More launches"
                                    aria-controls="more-launches-track" fdprocessedid="ykkuyi"><svg viewBox="0 0 26 10"
                                        width="26" height="10" aria-hidden="true" focusable="false">
                                        <path d="M1 5h24M20 1l5 4-5 4" fill="none" stroke="currentColor" stroke-width="1.1">
                                        </path>
                                    </svg></button></div>
                        </div>
                    </div>
                </section>
                {{-- ===== ABOUT + FEATURES: paste after #more-launches ===== --}}
                <div class="about-feat-block" style="position: relative; z-index: 13; background: #fff;">

                    <section class="abt">
                        <div class="abt-wrap">

                            <h3>
                                The people and principles behind every
                                property decision we make.
                            </h3>

                            <div class="abt-text">
                                <p>
                                    Based in Sector 63, Noida, we work with buyers,
                                    investors, and businesses across Noida NCR,
                                    Noida Extension, Ghaziabad, Gujarat, and Uttarakhand.

                                    We specialise in commercial and residential property,
                                    helping people compare options clearly and make
                                    decisions they are confident about.
                                </p>

                                <p>
                                    We are dedicated to implementing sustainable
                                    solutions that reduce environmental impact while
                                    collaborating with our partners, tenants, and
                                    local neighborhoods to bring our properties to life,
                                    creating lasting value and inspiring communities
                                    for future generations.
                                </p>
                            </div>

                            <div class="abt-quote">
                                <blockquote>
                                    “Our work is built on one principle: the right
                                    property for the right person, with complete
                                    transparency at every step.

                                    That is what Sumiram Sai Realtors stands for.”
                                </blockquote>

                                <img src="{{ asset('image/stamp.png') }}" alt="SSR logo" width="65" height="65">

                                <p>
                                    <strong>Sumiram Sai Realtors</strong><br>
                                    Lokesh Sharma (Founder)
                                </p>
                            </div>

                            <a class="abt-btn" href="{{ url('/about-us') }}">
                                More About Us
                            </a>
                        </div>
                    </section>

                    <!-- FEATURES SECTION -->
                    <section class="feat">
                        <div class="feat-wrap">

                            <!-- FEATURE 1 -->
                            <div class="feat-item">
                                <div class="feat-icon" aria-hidden="true">
                                    <svg viewBox="0 0 48 48">
                                        <path d="M9 43V33C5 29 4 24 5 20C7 10 14 5 23 5" />
                                        <path d="M9 43h18v-7h6c2 0 3-1 3-3v-7" />
                                        <path d="M31 20c-3-2-5-4-5-8a8 8 0 0 1 16 0c0 4-2 6-5 8v4h-6zM31 28h6" />
                                    </svg>
                                </div>
                                <h4>Affordable Realty Options</h4>
                                <p>
                                    We provide well-priced properties with high
                                    potential, helping you invest for steady
                                    long-term growth.
                                </p>
                            </div>

                            <!-- FEATURE 2 -->
                            <div class="feat-item">
                                <div class="feat-icon" aria-hidden="true">
                                    <svg viewBox="0 0 48 48">
                                        <circle cx="19" cy="13" r="8" />
                                        <path d="M5 43v-7c0-6 4-10 10-10h8c6 0 10 4 10 10v7M30 23l5 5 10-10" />
                                    </svg>
                                </div>
                                <h4>Expertise You Can Trust</h4>
                                <p>
                                    Our experienced real estate experts guide
                                    you through every step with knowledge,
                                    care, and dedication.
                                </p>
                            </div>

                            <!-- FEATURE 3 -->
                            <div class="feat-item">
                                <div class="feat-icon" aria-hidden="true">
                                    <svg viewBox="0 0 48 48">
                                        <path
                                            d="M24 4v7M11 23c0-16 26-16 26 0M7 23h34M10 23v16M19 23v16M29 23v16M38 23v16M7 39h34M4 44h40" />
                                    </svg>
                                </div>
                                <h4>Building For Long-Term Value</h4>
                                <p>
                                    Every property we recommend is checked
                                    for quality and future value, so it can
                                    benefit generations to come.
                                </p>
                            </div>

                        </div>
                    </section>
                </div>
                {{-- ===== END ABOUT + FEATURES ===== --}}

                <div data-testid="home-life-cover-stack" class="cover-stack is-shutter" data-cover-stack="true"
                    style="position: sticky; top: -3369px; z-index: 13; --enter: 0.000; --cover: 0.000;">
                    <section data-testid="home-life-intro" class="life-intro" data-life-intro="true"
                        aria-labelledby="life-intro-heading" style="--rise: 0.0000;">
                        <div class="life-intro__inner">
                            <p class="life-intro__kicker">Commercial & Residential Properties</p>
                            <h2 data-testid="home-life-intro-heading" class="life-intro__heading" id="life-intro-heading"
                                data-choreo="true" data-choreo-ready="1" aria-label="A World Built Around Life"
                                style="--scene: 0.0000;">
                                <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                        style="--i: 0.0000;">A</span></span> <span class="choreo-word"
                                    aria-hidden="true"><span class="choreo-char" style="--i: 1.0000;">W</span><span
                                        class="choreo-char" style="--i: 2.0000;">o</span><span class="choreo-char"
                                        style="--i: 3.0000;">r</span><span class="choreo-char"
                                        style="--i: 4.0000;">l</span><span class="choreo-char"
                                        style="--i: 5.0000;">d</span></span> <span class="choreo-word"
                                    aria-hidden="true"><span class="choreo-char" style="--i: 6.0000;">B</span><span
                                        class="choreo-char" style="--i: 7.0000;">u</span><span class="choreo-char"
                                        style="--i: 8.0000;">i</span><span class="choreo-char"
                                        style="--i: 9.0000;">l</span><span class="choreo-char"
                                        style="--i: 10.0000;">t</span></span> <span class="choreo-word"
                                    aria-hidden="true"><span class="choreo-char" style="--i: 11.0000;">A</span><span
                                        class="choreo-char" style="--i: 12.0000;">r</span><span class="choreo-char"
                                        style="--i: 13.0000;">o</span><span class="choreo-char"
                                        style="--i: 14.0000;">u</span><span class="choreo-char"
                                        style="--i: 15.0000;">n</span><span class="choreo-char"
                                        style="--i: 16.0000;">d</span></span> <span class="choreo-word"
                                    aria-hidden="true"><span class="choreo-char" style="--i: 17.0000;">L</span><span
                                        class="choreo-char" style="--i: 18.0000;">i</span><span class="choreo-char"
                                        style="--i: 19.0000;">f</span><span class="choreo-char"
                                        style="--i: 20.0000;">e</span></span>
                            </h2>
                            <span class="life-intro__rule" aria-hidden="true"></span>
                            <p class="life-intro__lede">Sumiramsairealtors shapes skylines and creates places that people
                                experience,
                                enjoy and call
                                home.</p><a data-testid="home-life-intro-cue" class="fold-cue life-intro__cue" href="#"
                                data-fold-cue="true"><span class="fold-cue__label">Scroll to
                                    explore</span><span class="fold-cue__track" aria-hidden="true"><span
                                        class="fold-cue__trace"></span></span></a>
                        </div>
                    </section>


                    <section data-testid="home-collage" id="featured" class="comm-collage" aria-label="Communities"
                        data-collage="true">
                        <div class="comm-collage__shell">
                            <div class="comm-collage__blocks">
                                <article class="comm-collage__block" data-collage-block="true"
                                    data-testid="home-collage-item">
                                    <div class="comm-collage__stage">
                                        <div class="comm-collage__grid is-lead" data-collage-grid="true">
                                            <figure class="comm-collage__tile comm-collage__tile--a"><img
                                                    alt="Dubai Creek Harbour" loading="lazy" width="1600" height="920"
                                                    decoding="async" data-nimg="1" style="color:transparent"
                                                    sizes="(max-width: 900px) 94vw, 50vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fdch_02_84d0a130fe.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_02_84d0a130fe.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_02_84d0a130fe.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_02_84d0a130fe.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_02_84d0a130fe.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_02_84d0a130fe.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_02_84d0a130fe.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_02_84d0a130fe.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_02_84d0a130fe.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/dch_02_84d0a130fe.avif">
                                            </figure>
                                            <figure class="comm-collage__tile comm-collage__tile--b"><img
                                                    alt="Dubai Creek Harbour" loading="lazy" width="1600" height="1193"
                                                    decoding="async" data-nimg="1" style="color:transparent"
                                                    sizes="(max-width: 900px) 94vw, 50vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fdch_01_ccde1fceb1.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_01_ccde1fceb1.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_01_ccde1fceb1.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_01_ccde1fceb1.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_01_ccde1fceb1.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_01_ccde1fceb1.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_01_ccde1fceb1.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_01_ccde1fceb1.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_01_ccde1fceb1.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/dch_01_ccde1fceb1.avif">
                                            </figure>
                                            <figure class="comm-collage__tile comm-collage__tile--c"><img
                                                    alt="Dubai Creek Harbour" loading="lazy" width="1200" height="1601"
                                                    decoding="async" data-nimg="1" style="color:transparent"
                                                    sizes="(max-width: 900px) 94vw, 50vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fdch_03_f18da42f20.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_03_f18da42f20.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_03_f18da42f20.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_03_f18da42f20.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_03_f18da42f20.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_03_f18da42f20.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_03_f18da42f20.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_03_f18da42f20.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdch_03_f18da42f20.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/dch_03_f18da42f20.avif">
                                            </figure>
                                            <figure class="comm-collage__tile comm-collage__tile--video"><video muted=""
                                                    loop="" playsinline="" preload="none" width="1280" height="720"
                                                    data-poster="/emaar-v3/assets/discover-v12/images/dubai-creek-harbour-poster-800.webp?v=2"
                                                    aria-label="Dubai Creek Harbour film" data-collage-video="true"
                                                    data-video-src="/cms-media/uploads/dubai_creek_harbour_31834949c6.mp4"></video><button
                                                    data-testid="home-collage-video-play" type="button"
                                                    class="comm-collage__ctrl comm-collage__ctrl--play"
                                                    data-collage-play="true" aria-label="Play video"><span
                                                        data-ic-pause="true" hidden=""><svg width="12" height="12"
                                                            viewBox="0 0 12 12" aria-hidden="true">
                                                            <rect x="2" y="1.5" width="2.6" height="9" rx="0.8"
                                                                fill="currentColor"></rect>
                                                            <rect x="7.4" y="1.5" width="2.6" height="9" rx="0.8"
                                                                fill="currentColor"></rect>
                                                        </svg></span><span data-ic-play="true"><svg width="12" height="12"
                                                            viewBox="0 0 12 12" aria-hidden="true">
                                                            <path d="M3.2 1.8v8.4L10.4 6z" fill="currentColor"></path>
                                                        </svg></span></button>
                                                <div class="comm-collage__controls"><button
                                                        data-testid="home-collage-video-mute" type="button"
                                                        class="comm-collage__ctrl" data-collage-mute="true"
                                                        aria-label="Unmute video" fdprocessedid="fb5nor"><span
                                                            data-ic-muted="true"><svg width="13" height="13"
                                                                viewBox="0 0 14 14" aria-hidden="true">
                                                                <path d="M2 5h2.4L8 2v10L4.4 9H2z" fill="currentColor">
                                                                </path>
                                                                <path d="M10 5.5l3 3M13 5.5l-3 3" stroke="currentColor"
                                                                    stroke-width="1.2" stroke-linecap="round"></path>
                                                            </svg></span><span data-ic-sound="true" hidden=""><svg
                                                                width="13" height="13" viewBox="0 0 14 14"
                                                                aria-hidden="true">
                                                                <path d="M2 5h2.4L8 2v10L4.4 9H2z" fill="currentColor">
                                                                </path>
                                                                <path d="M10 4.5a3.5 3.5 0 0 1 0 5" stroke="currentColor"
                                                                    stroke-width="1.2" fill="none" stroke-linecap="round">
                                                                </path>
                                                            </svg></span></button></div>
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="comm-collage__panel">
                                        <p class="comm-collage__eyebrow" style="color:black;">The Koru Ville</p>
                                        <h3 class="comm-collage__name">Resort Style Plots Near Jim Corbett at The Koru Ville
                                        </h3>
                                        <p class="comm-collage__blurb">The Koru Ville is a resort-themed plotted township in
                                            a peaceful setting of Kilawali village near Kashipur-Ramnagar corridor. It is
                                            just a walking distance from Tumaria Dam, which makes it an outstanding
                                            residential hub for people who are interested in second home ownership near Jim
                                            Corbett. </p>
                                        <div class="comm-collage__actions"><a data-testid="home-collage-item-link"
                                                class="comm-collage__more" href="#"><span class="comm-collage__more-line"
                                                    aria-hidden="true"></span>Discover
                                                More</a></div>
                                    </div>
                                </article>
                                <article class="comm-collage__block comm-collage__block--flip" data-collage-block="true"
                                    data-testid="home-collage-item">
                                    <div class="comm-collage__stage">
                                        <div class="comm-collage__grid is-lead" data-collage-grid="true">
                                            <figure class="comm-collage__tile comm-collage__tile--a"><img
                                                    alt="Dubai Hills Estate" loading="lazy" width="1600" height="944"
                                                    decoding="async" data-nimg="1" style="color:transparent"
                                                    sizes="(max-width: 900px) 94vw, 50vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_01_7e01437146.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_01_7e01437146.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_01_7e01437146.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_01_7e01437146.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_01_7e01437146.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_01_7e01437146.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_01_7e01437146.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_01_7e01437146.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_01_7e01437146.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/dhe_01_7e01437146.avif">
                                            </figure>
                                            <figure class="comm-collage__tile comm-collage__tile--b"><img
                                                    alt="Dubai Hills Estate" loading="lazy" width="1600" height="1740"
                                                    decoding="async" data-nimg="1" style="color:transparent"
                                                    sizes="(max-width: 900px) 94vw, 50vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_02_3d45869ce3.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_02_3d45869ce3.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_02_3d45869ce3.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_02_3d45869ce3.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_02_3d45869ce3.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_02_3d45869ce3.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_02_3d45869ce3.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_02_3d45869ce3.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_02_3d45869ce3.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/dhe_02_3d45869ce3.avif">
                                            </figure>
                                            <figure class="comm-collage__tile comm-collage__tile--c"><img
                                                    alt="Dubai Hills Estate" loading="lazy" width="1200" height="1608"
                                                    decoding="async" data-nimg="1" style="color:transparent"
                                                    sizes="(max-width: 900px) 94vw, 50vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_03_3d8b85f0eb.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_03_3d8b85f0eb.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_03_3d8b85f0eb.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_03_3d8b85f0eb.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_03_3d8b85f0eb.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_03_3d8b85f0eb.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_03_3d8b85f0eb.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_03_3d8b85f0eb.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fdhe_03_3d8b85f0eb.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/dhe_03_3d8b85f0eb.avif">
                                            </figure>
                                            <figure class="comm-collage__tile comm-collage__tile--video"><video muted=""
                                                    loop="" playsinline="" preload="none" width="1280" height="720"
                                                    data-poster="/emaar-v3/assets/discover-v12/images/dubai-hills-estate-poster-800.webp?v=3"
                                                    aria-label="Dubai Hills Estate film" data-collage-video="true"
                                                    data-video-src="/cms-media/uploads/dubai_hills_estate_45ffbf0cc3.mp4"></video><button
                                                    data-testid="home-collage-video-play" type="button"
                                                    class="comm-collage__ctrl comm-collage__ctrl--play"
                                                    data-collage-play="true" aria-label="Play video"><span
                                                        data-ic-pause="true" hidden=""><svg width="12" height="12"
                                                            viewBox="0 0 12 12" aria-hidden="true">
                                                            <rect x="2" y="1.5" width="2.6" height="9" rx="0.8"
                                                                fill="currentColor"></rect>
                                                            <rect x="7.4" y="1.5" width="2.6" height="9" rx="0.8"
                                                                fill="currentColor"></rect>
                                                        </svg></span><span data-ic-play="true"><svg width="12" height="12"
                                                            viewBox="0 0 12 12" aria-hidden="true">
                                                            <path d="M3.2 1.8v8.4L10.4 6z" fill="currentColor"></path>
                                                        </svg></span></button>
                                                <div class="comm-collage__controls"><button
                                                        data-testid="home-collage-video-mute" type="button"
                                                        class="comm-collage__ctrl" data-collage-mute="true"
                                                        aria-label="Unmute video" fdprocessedid="g5sjw8"><span
                                                            data-ic-muted="true"><svg width="13" height="13"
                                                                viewBox="0 0 14 14" aria-hidden="true">
                                                                <path d="M2 5h2.4L8 2v10L4.4 9H2z" fill="currentColor">
                                                                </path>
                                                                <path d="M10 5.5l3 3M13 5.5l-3 3" stroke="currentColor"
                                                                    stroke-width="1.2" stroke-linecap="round"></path>
                                                            </svg></span><span data-ic-sound="true" hidden=""><svg
                                                                width="13" height="13" viewBox="0 0 14 14"
                                                                aria-hidden="true">
                                                                <path d="M2 5h2.4L8 2v10L4.4 9H2z" fill="currentColor">
                                                                </path>
                                                                <path d="M10 4.5a3.5 3.5 0 0 1 0 5" stroke="currentColor"
                                                                    stroke-width="1.2" fill="none" stroke-linecap="round">
                                                                </path>
                                                            </svg></span></button></div>
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="comm-collage__panel">
                                        <p class="comm-collage__eyebrow">The Hanudharaa Dholera</p>
                                        <h3 class="comm-collage__name">The Hanudharaa — Freehold Residential Plots, Kotda,
                                            Dholera Smart City</h3>
                                        <p class="comm-collage__blurb">The Hanudharaa is a gated plots township offering
                                            residential plots in Dholera Smart City, located in Kotda village along the
                                            Ahmedabad–Bhavnagar Highway. Positioned on the outer edge of the Dholera Special
                                            Investment Region (SIR), this township gives buyers direct access to one of
                                            India's most infrastructure-backed land investment corridors, backed by
                                            confirmed semiconductor investment from Tata Electronics, an operational
                                            six-lane expressway, and an upcoming international airport approximately 45
                                            minutes away.</p>
                                        <div class="comm-collage__actions"><a data-testid="home-collage-item-link"
                                                class="comm-collage__more" href="#"><span class="comm-collage__more-line"
                                                    aria-hidden="true"></span>Discover
                                                More</a></div>
                                    </div>
                                </article>
                                <article class="comm-collage__block" data-collage-block="true"
                                    data-testid="home-collage-item">
                                    <div class="comm-collage__stage">
                                        <div class="comm-collage__grid is-lead" data-collage-grid="true">
                                            <figure class="comm-collage__tile comm-collage__tile--a"><img
                                                    alt="The Oasis By Emaar" loading="lazy" width="1600" height="1684"
                                                    decoding="async" data-nimg="1" style="color:transparent"
                                                    sizes="(max-width: 900px) 94vw, 50vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_01_2911e8f22b.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_01_2911e8f22b.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_01_2911e8f22b.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_01_2911e8f22b.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_01_2911e8f22b.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_01_2911e8f22b.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_01_2911e8f22b.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_01_2911e8f22b.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_01_2911e8f22b.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/oasis_home_01_2911e8f22b.avif">
                                            </figure>
                                            <figure class="comm-collage__tile comm-collage__tile--b"><img
                                                    alt="The Oasis By Emaar" loading="lazy" width="1600" height="900"
                                                    decoding="async" data-nimg="1" style="color:transparent"
                                                    sizes="(max-width: 900px) 94vw, 50vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_02_db6323dc85.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_02_db6323dc85.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_02_db6323dc85.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_02_db6323dc85.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_02_db6323dc85.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_02_db6323dc85.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_02_db6323dc85.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_02_db6323dc85.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_02_db6323dc85.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/oasis_home_02_db6323dc85.avif">
                                            </figure>
                                            <figure class="comm-collage__tile comm-collage__tile--c"><img
                                                    alt="The Oasis By Emaar" loading="lazy" width="1200" height="1490"
                                                    decoding="async" data-nimg="1" style="color:transparent"
                                                    sizes="(max-width: 900px) 94vw, 50vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_03_347c224121.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_03_347c224121.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_03_347c224121.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_03_347c224121.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_03_347c224121.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_03_347c224121.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_03_347c224121.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_03_347c224121.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Foasis_home_03_347c224121.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/oasis_home_03_347c224121.avif">
                                            </figure>
                                            <figure class="comm-collage__tile comm-collage__tile--video"><video muted=""
                                                    loop="" playsinline="" preload="none" width="1280" height="720"
                                                    data-poster="/emaar-v3/assets/discover-v12/images/the-oasis-home-poster-800.webp"
                                                    aria-label="The Oasis By Emaar film" data-collage-video="true"
                                                    data-video-src="/cms-media/uploads/the_oasis_home_6169eeca08.mp4"></video><button
                                                    data-testid="home-collage-video-play" type="button"
                                                    class="comm-collage__ctrl comm-collage__ctrl--play"
                                                    data-collage-play="true" aria-label="Play video"><span
                                                        data-ic-pause="true" hidden=""><svg width="12" height="12"
                                                            viewBox="0 0 12 12" aria-hidden="true">
                                                            <rect x="2" y="1.5" width="2.6" height="9" rx="0.8"
                                                                fill="currentColor"></rect>
                                                            <rect x="7.4" y="1.5" width="2.6" height="9" rx="0.8"
                                                                fill="currentColor"></rect>
                                                        </svg></span><span data-ic-play="true"><svg width="12" height="12"
                                                            viewBox="0 0 12 12" aria-hidden="true">
                                                            <path d="M3.2 1.8v8.4L10.4 6z" fill="currentColor"></path>
                                                        </svg></span></button>
                                                <div class="comm-collage__controls"><button
                                                        data-testid="home-collage-video-mute" type="button"
                                                        class="comm-collage__ctrl" data-collage-mute="true"
                                                        aria-label="Unmute video" fdprocessedid="nnn8mn"><span
                                                            data-ic-muted="true"><svg width="13" height="13"
                                                                viewBox="0 0 14 14" aria-hidden="true">
                                                                <path d="M2 5h2.4L8 2v10L4.4 9H2z" fill="currentColor">
                                                                </path>
                                                                <path d="M10 5.5l3 3M13 5.5l-3 3" stroke="currentColor"
                                                                    stroke-width="1.2" stroke-linecap="round"></path>
                                                            </svg></span><span data-ic-sound="true" hidden=""><svg
                                                                width="13" height="13" viewBox="0 0 14 14"
                                                                aria-hidden="true">
                                                                <path d="M2 5h2.4L8 2v10L4.4 9H2z" fill="currentColor">
                                                                </path>
                                                                <path d="M10 4.5a3.5 3.5 0 0 1 0 5" stroke="currentColor"
                                                                    stroke-width="1.2" fill="none" stroke-linecap="round">
                                                                </path>
                                                            </svg></span></button></div>
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="comm-collage__panel">
                                        <p class="comm-collage__eyebrow">Galactic City Greater Noida</p>
                                        <h3 class="comm-collage__name">Galactic City — Where Business Meets the Future</h3>
                                        <p class="comm-collage__blurb">Situated at Plot No. 6, Noida–Greater Noida Road,
                                            Knowledge Park V, Tusiana Village, Greater Noida, Uttar Pradesh – 201306,
                                            Galactic City occupies a prime position on a 130-metre-wide highway. The project
                                            encompasses 20 acres of meticulously planned commercial and IT space, making it
                                            one of the most ambitious mixed-use developments in this part of NCR.</p>
                                        <div class="comm-collage__actions"><a data-testid="home-collage-item-link"
                                                class="comm-collage__more" href="# "><span class="comm-collage__more-line"
                                                    aria-hidden="true"></span>Discover
                                                More</a></div>
                                    </div>
                                </article>
                            </div>
                            <div class="comm-collage__foot"><a data-testid="home-collage-all-link" class="comm-collage__all"
                                    href="#">View All Projects</a></div>
                        </div>
                        <div data-testid="home-collage-rail" class="comm-collage__rail" data-collage-rail="true"
                            aria-label="Communities"><button data-testid="home-collage-dot" type="button"
                                class="comm-collage__dot" data-collage-dot="0" data-active="true"
                                aria-label="Dubai Creek Harbour" fdprocessedid="iho64"></button><button
                                data-testid="home-collage-dot" type="button" class="comm-collage__dot" data-collage-dot="1"
                                data-active="false" aria-label="Dubai Hills Estate" fdprocessedid="q49bzi"></button><button
                                data-testid="home-collage-dot" type="button" class="comm-collage__dot" data-collage-dot="2"
                                data-active="false" aria-label="The Oasis By Emaar" fdprocessedid="fg1ilr"></button></div>
                    </section>
                </div>


                <section class="ssr-content">
                    <div class="ssr-wrap">

                        <h2 class="ssr-hero">
                            <span class="ssr-kicker">Real Estate Consultants in Noida</span>
                            <span class="ssr-title">Real Estate Consultants in Noida for Commercial and Residential
                                Property</span>
                        </h2>

                        <p>Most property buyers frequently make mistakes before finalising their bookings. They usually
                            attract a model unit and a lucrative price and sign the paper without checking the ground
                            reality. One small mistake can turn into a lifetime regret and loss of money. To avoid this, you
                            can rely on Sumiram Sai Realtors to accomplish your property goal and help you prevent costly
                            real estate mistakes. We feel proud to be a <a href="https://sumiramsairealtors.com/">leading
                                real estate agency in Noida</a>, based in Sector 63.</p>

                        <div id="ssrMore" hidden>
                            <p>As your real estate consultants in Noida, we help buyers, investors, and business owners, and
                                first-time property buyers, to purchase shops, offices, flats, villas, and plots. We offer
                                registered property projects with reasonable prices, check legal status, and check builder
                                records before your suggestion. As one of the most trustworthy real estate companies in
                                Noida, our work covers all prominent areas such as Noida, Greater Noida, Noida Extension,
                                Ghaziabad, Dholera, Gujarat, and Jim Corbett in Uttarakhand. Our core expertise and years of
                                experience bring the most appropriate property solutions on your table that you are looking
                                for. We are just one call away at <a href="tel:+917293100100">+917293100100</a>, and our
                                consultants will assist you with the first site visit to possession.</p>

                            <h3>Top real estate consultants in Noida you can rely on</h3>
                            <p>One question always pops up in the property buyer's mind: why should they hire the property
                                consultants in Delhi NCR? Sumiram Sai Realtors consultants understand market insights and
                                market trends, share listed properties, provide legal documentation support, and provide
                                price negotiation assistance. As a property buyer or investor, you will be able to access
                                premium residential and commercial projects.</p>
                            <p>Sumiram Sai Realtors is registered with UP RERA as a real estate agent (UPRERAAGT21812), and
                                our office is at G-192, Sector 63, Noida. We have an energetic team that brings exceptional
                                real estate solutions, built on integrity and expertise. Visit the team profiles to know
                                more. Our client-centric approach and ethical practices ensure you get a transparent deal on
                                your investment. We use our broad market network to bring the most desirable properties that
                                align with your goals and budgets.</p>
                            <p>Our real estate advisory work was recognised by ET Leadership Excellence Awards 2024, which
                                is another milestone achieved by the Sumiram Sai Realtors in the most competitive field. Our
                                valuable clients' feedback justifies our hard work, which is more than trophies. Read the
                                Sumiram Sai Realtors reviews that showcase our clients' trust in our real estate agency in
                                Noida. As your trustworthy property advisor in Noida, we understand every inch of property
                                matters in real estate. That's why we tirelessly help you understand the real figures of the
                                property, what the paperwork shows, and what is right or wrong for you.</p>

                            <h3>Commercial Property in Noida: shops, showrooms, and offices</h3>
                            <p>People who usually search commercial property for sale in Noida but get easily confused about
                                which one to choose: shop or office. Both properties have their own purpose and use.</p>
                            <p><strong>Shops and Showrooms:</strong> Foot traffic does matter before investing in commercial
                                property for rent in Noida. If you're planning to buy a retail shop or food court unit in
                                Noida, NCR, it is a great opportunity to reach thousands of visitors who are gourmets and
                                love to shop from high-fashion brands. Commercial shops in Noida's busy mixed-use projects
                                can attract steady tenants, but ground-floor and upper-floor units behave very differently.
                                Ask which retail space for sale in Noida opens onto the street and which sits behind a
                                lobby.</p>
                            <p><strong>Offices:</strong> Office space for sale in Noida suits buyers who want a long lease
                                to a business tenant, or who plan to run their own firm from the unit. Commercial office
                                space in Noida can stay vacant longer than a good shop, so read the lease terms closely. If
                                you want to compare office space in Noida with a unit in another city, we can assist you
                                from start to finish.</p>
                            <p><strong>Renting out or renting in:</strong> If you own a unit, we help you list commercial
                                property for rent in Noida, find a verified tenant and draft the agreement. If you are the
                                tenant, tell us your business and budget and we will suggest suitable units.</p>
                            <p>Whether you are weighing commercial real estate in Noida against a flat or another asset, the
                                answer depends on your budget, your holding period and how you manage a tenant. We do not
                                quote income figures. A commercial property investment in Noida can be analysed based on the
                                asking price against recent sales, the lease terms and how much of the project is occupied.
                                Our <a href="https://sumiramsairealtors.com/emi-calculator">EMI calculator</a> helps you
                                test whether a purchase fits your monthly budget, and our projects page lists current
                                commercial space for sale in Noida and nearby cities.</p>

                            <h3>Commercial property in Greater Noida, Greater Noida West and Noida Extension</h3>
                            <p>Buyers looking at <a
                                    href="https://sumiramsairealtors.com/project/mahagun-marina-walk-noida-extension">commercial
                                    property in Greater Noida</a> should expect newer, larger projects and a market that is
                                still taking shape. That is both the appeal and the risk, so the checks matter more here.
                                Office space for sale in Greater Noida works best where institutions, IT parks and housing
                                already create daily demand. The number of people currently living nearby, rather than the
                                number of planned residents, determines the demand for shops for sale in Greater Noida. We
                                consider all aspects to find any commercial property for sale in Greater Noida, including
                                occupancy, lease terms and road access.</p>
                            <p>Greater Noida West, also called Noida Extension, is a large and still-developing belt. Our
                                real estate consultants in Noida cover commercial property in Greater Noida West, commercial
                                property in Noida Extension and retail shops in Noida Extension, along with property in
                                Greater Noida West of other kinds. People who are searching for property in Noida Extension
                                usually ask about possession dates and access roads first.</p>

                            <h3>Property in Ghaziabad and across Delhi NCR</h3>
                            <p>Anyone searching for property in Delhi NCR soon finds the good options spread over several
                                cities. As property dealers in Delhi NCR, we cover them together so you can compare in one
                                conversation instead of calling a different agent for each city.</p>
                            <p>For property in Ghaziabad we advise on residential apartments as well as shops and offices.
                                If you are comparing <a
                                    href="https://sumiramsairealtors.com/project/the-core-mall-ghaziabad">commercial
                                    property in Ghaziabad</a>, the township belt around Crossing Republik and the
                                established neighbourhood of Vaishali make a useful contrast, and the second has commercial
                                property for sale in Ghaziabad on our <a
                                    href="https://sumiramsairealtors.com/projects">projects page</a>.</p>
                            <p>Our property consultants in Delhi NCR also handle enquiries about commercial property in
                                Delhi NCR and commercial property for sale in Delhi NCR, along with residential purchases
                                and tenant matching for flats. Whichever city you choose, the checks do not change: RERA
                                status, title, builder record and a price comparison with nearby sales.</p>

                            <h3>Property in Dholera, Gujarat and near Jim Corbett, Uttarakhand</h3>
                            <p>Some clients want land rather than a unit, and a few want it far from the city. For them we
                                keep a small set of projects and we are direct about what each one is and is not.</p>
                            <p><strong>Dholera.</strong> Dholera is a planned Special Investment Region, and interest in
                                property in Dholera comes from its long-term infrastructure plans. Much of the area is still
                                being built, so Dholera real estate investment suits people who can wait years, not months.
                                Before you book any of the <a
                                    href="https://sumiramsairealtors.com/project/the-hanudharaa-dholera">Dholera smart city
                                    plots</a> on our list, we check the layout approval, the title and the access to the
                                plot, and we explain what the development timeline depends on. If you are comparing property
                                in Gujarat with something closer to home, we set the options side by side.</p>
                            <p><strong>Jim Corbett.</strong> Property in Jim Corbett attracts buyers looking for a holiday
                                home or a future hospitality site, and most begin with <a
                                    href="https://sumiramsairealtors.com/project/the-koru-ville">plots in Jim Corbett</a>.
                                Land rules in Uttarakhand differ by use and by buyer, and they have changed in recent years,
                                so we confirm your eligibility and the permitted use before you pay a booking amount. For
                                property in Uttarakhand more broadly, we also explain what road access and local approvals
                                mean for your plans.</p>

                            <h3>What our real estate consultancy in Noida does for you</h3>
                            <p>We keep the service list short, because each item is something the team does itself.</p>
                            <ul>
                                <li><strong>Property sales advisory:</strong> Shortlisting flats, shops and offices that
                                    match your budget, with verified pricing and builder credentials.</li>
                                <li><strong>Investment advisory:</strong> A view on RERA-approved projects that covers
                                    location, developer record and demand, not just the brochure.</li>
                                <li><strong>Market valuation:</strong> A ground-level estimate of what a shop, office, flat
                                    or plot is worth today, based on recent transactions in the area.</li>
                                <li><strong>Legal and compliance support:</strong> RERA registration checks, title
                                    verification, builder-buyer agreement review and registry paperwork.</li>
                                <li><strong>Commercial leasing:</strong> Finding tenants for shops, offices and retail
                                    units, and matching verified tenants with flats, with the agreement drafted properly.
                                </li>
                                <li><strong>A dedicated consultant:</strong> One person handles your case from site visit to
                                    possession, so you never have to repeat your requirements.</li>
                            </ul>

                            <h3>How we check a property before you see it</h3>
                            <p>What separates top real estate consultants in Noida from the rest is the checking, not the
                                pitch. Here is ours.</p>
                            <ol>
                                <li><strong>Understand the brief.</strong> Budget, purpose, holding period and whether you
                                    need rent, resale or your own use.</li>
                                <li><strong>Shortlist a few options.</strong> Fewer, better-matched properties instead of a
                                    long catalogue.</li>
                                <li><strong>Verify the project.</strong> UP RERA registration, approvals and the builder's
                                    delivery record.</li>
                                <li><strong>Check the price.</strong> Compare the asking rate with recent sales and listings
                                    nearby.</li>
                                <li><strong>Visit the site with you.</strong> Look at access, surroundings and what is
                                    actually built, not only the model unit.</li>
                                <li><strong>Review the paperwork.</strong> Title, builder-buyer agreement, payment plan and
                                    registry documents.</li>
                                <li><strong>Stay on until handover.</strong> The same consultant follows up on payments,
                                    possession and, if needed, leasing.</li>
                            </ol>

                            <h3>Frequently asked questions</h3>

                            <details name="faq">
                                <summary>How do I choose the best property dealer in Noida?</summary>
                                <p>Rankings of top property dealers in Noida differ from one list to the next, so use
                                    criteria instead. Search the dealer's name or registration number in the registered
                                    agents section of the UP RERA website at up-rera.in. Ask to see recent comparable prices
                                    and insist on written paperwork. Check the project's own RERA number separately, because
                                    an agent's registration does not approve the project they are selling.</p>
                            </details>
                            <details name="faq">
                                <summary>Is commercial property in Noida a good investment?</summary>
                                <p>It can be, but the result depends on the location, the project's footfall or employer
                                    demand, the lease terms and how long you hold. Rental income varies from unit to unit,
                                    and no honest consultant can promise a figure. Compare the asking price with recent
                                    sales and look at how many units in the project are already occupied.</p>
                            </details>
                            <details name="faq">
                                <summary>Should I buy a shop or an office space in Noida?</summary>
                                <p>Shops depend on footfall and suit buyers who can attract retail or food tenants. Office
                                    space depends on employer demand and often comes with longer leases, but may stay vacant
                                    longer. Choose based on the tenant you can realistically find and how long you can wait
                                    for one.</p>
                            </details>
                            <details name="faq">
                                <summary>Which areas do you cover in Greater Noida West and Noida Extension?</summary>
                                <p>We advise on commercial and residential property across both, from retail shops to office
                                    units and flats. Availability and prices change, so call us for the current list and we
                                    will match it to your budget and purpose.</p>
                            </details>
                            <details name="faq">
                                <summary>Can you help with commercial property for rent in Noida?</summary>
                                <p>Yes. If you own a shop, office or retail unit, we find and verify tenants and prepare the
                                    agreement. We do the same for residential flats. If you are the one looking to rent,
                                    tell us your business type and budget and we will suggest suitable units.</p>
                            </details>
                            <details name="faq">
                                <summary>Do you only work in Noida?</summary>
                                <p>No. Besides Noida, Greater Noida and Ghaziabad, we advise on select projects in Dholera,
                                    Gujarat, and near Jim Corbett, Uttarakhand. Our office is in Sector 63, Noida, and we
                                    can brief you by phone and arrange site visits for projects outside the city.</p>
                            </details>
                            <details name="faq">
                                <summary>Is Dholera a safe place to invest?</summary>
                                <p>Nobody can call any investment safe, and Dholera is a long-horizon one because the
                                    planned infrastructure is still developing. Check the layout approval, the title, road
                                    access and the development status, and put in only money you can leave untouched for
                                    several years.</p>
                            </details>
                            <details name="faq">
                                <summary>Can anyone buy a plot near Jim Corbett?</summary>
                                <p>It depends on the land's permitted use and on the buyer, and Uttarakhand's land rules
                                    have been amended in recent years. We confirm eligibility and land use for your case
                                    before you pay any booking amount.</p>
                            </details>
                            <details name="faq">
                                <summary>What documents should I check before buying commercial property?</summary>
                                <p>Ask for the project's UP RERA registration, the land title, the building approval, the
                                    occupancy certificate where the building is complete, and any NOCs the project needs. We
                                    review these with you as part of our legal and compliance support.</p>
                            </details>
                            <details name="faq">
                                <summary>Where can I read Sumiram Sai Realtors reviews?</summary>
                                <p>Search for Sumiram Sai Realtors on Google and open the reviews on our business profile.
                                    Read the recent ones, and look for reviews that describe specific work rather than
                                    general praise.</p>
                            </details>
                            <details name="faq">
                                <summary>Where is Sumiram Sai Realtors located and how do I contact you?</summary>
                                <p>Our office is at G-192, Sector 63, Noida, Uttar Pradesh 201301. Call <a
                                        href="tel:+917293100100">+91 7293 100 100</a> or write to <a
                                        href="mailto:info@sumiramsairealtors.com">info@sumiramsairealtors.com</a>.</p>
                            </details>
                        </div>

                        <button type="button" class="ssr-btn" aria-expanded="false" aria-controls="ssrMore">Read
                            More</button>

                    </div>
                </section>

                @php
                    // Apni image ke file names yahan likhein (public/image/awards/ ke andar)
                    $awards = [
                        [
                            'img' => asset('assets/frontend/images/dubai.jpeg'),
                            'title' => 'ET Leadership Excellence Awards 2024 in Real Estate Advisory',
                            'url' => '#'
                        ],
                        [
                            'img' => asset('assets/frontend/images/navratri.jpeg'),
                            'title' => 'Navratri Garba Utsav Event 2024',
                            'url' => '#'
                        ],
                        [
                            'img' => asset('assets/frontend/images/etaward.jpeg'),
                            'title' => 'CA Chapter in Bahrain',
                            'url' => '#'
                        ],
                    ];
                @endphp

                <section class="awd" aria-labelledby="awd-title">
                    <div class="awd-head">
                        <p class="awd-kicker">Awards</p>
                        <h2 id="awd-title">Recognized by the Best</h2>
                        <p class="awd-lede">A dedicated team of professionals bringing expertise, vision, and passion to
                            every project we deliver.</p>
                    </div>

                    <div class="awd-grid">
                        @foreach ($awards as $award)
                            <a class="awd-card" href="{{ $award['url'] }}">
                                <span class="awd-photo">
                                    <img src="{{ asset($award['img']) }}" alt="{{ $award['title'] }}" loading="lazy">
                                    <span class="awd-arrow" aria-hidden="true">↗</span>
                                </span>
                                <span class="awd-name">{{ $award['title'] }}</span>
                            </a>
                        @endforeach

                        <aside class="awd-panel">
                            <img src="{{ asset('assets/frontend/images/stamp.png') }}" alt="Sumiram Sai Realtors seal"
                                width="140" height="140">
                            <h3>Proudly recognized with leading real estate awards for excellence.</h3>
                            <p>Honored with industry awards for excellence in real estate.</p>
                        </aside>
                    </div>
                </section>

                <section id="shr_wrapper" aria-label="Google Reviews">

                    <div class="shr_header_box">
                        <div class="shr_google_left">
                            <img src="https://cdn-icons-png.flaticon.com/512/300/300221.png" class="shr_google_logo"
                                alt="Google" width="28" height="28">
                            <span class="shr_title">Google Reviews</span>
                            <span class="shr_rating"></span>
                        </div>
                        <div>
                            <a href="https://maps.google.com/maps?cid=1407523523043493200" class="shr_link" target="_blank"
                                rel="noopener">See all reviews →</a>
                            <a href="https://g.page/r/CVCFA9Qvh4gTEAE/review" class="shr_link" target="_blank"
                                rel="noopener">Write a review</a>
                        </div>
                    </div>
 
                    <div class="shr_carousel_wrapper">
                        <button type="button" class="shr_btn" data-dir="-1" aria-label="Previous review">❮</button>
                        <div class="shr_carousel">
                            <div class="shr_track" id="shr_track"></div>
                        </div>
                        <button type="button" class="shr_btn" data-dir="1" aria-label="Next review">❯</button>
                    </div>

                </section>

                <div data-testid="home-dest-cover-stack" class="cover-stack is-shutter" data-cover-stack="true"
                    data-dest-cover="true"
                    style="position: sticky; top: -1532px; z-index: 14; --enter: 0.000; --cover: 0.000;">
                    <section data-testid="home-dest-intro" class="dest-mosaic__intro" data-dest-intro="true"
                        aria-labelledby="dest-intro-heading" style="--rise: 0.0000;">
                        <div class="dest-mosaic__copy">
                            <p class="dest-mosaic__kicker">Sumiramsairealtors Properties</p>
                            <h2 data-testid="home-dest-intro-heading" class="dest-mosaic__heading" id="dest-intro-heading"
                                data-choreo="true" data-choreo-ready="1" aria-label="More than A Destination"
                                style="--scene: 0.0000;">
                                <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                        style="--i: 0.0000;">M</span><span class="choreo-char"
                                        style="--i: 1.0000;">o</span><span class="choreo-char"
                                        style="--i: 2.0000;">r</span><span class="choreo-char"
                                        style="--i: 3.0000;">e</span></span> <span class="choreo-word"
                                    aria-hidden="true"><span class="choreo-char" style="--i: 4.0000;">t</span><span
                                        class="choreo-char" style="--i: 5.0000;">h</span><span class="choreo-char"
                                        style="--i: 6.0000;">a</span><span class="choreo-char"
                                        style="--i: 7.0000;">n</span></span> <span class="choreo-word"
                                    aria-hidden="true"><span class="choreo-char" style="--i: 8.0000;">A</span></span>
                                <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                        style="--i: 9.0000;">D</span><span class="choreo-char"
                                        style="--i: 10.0000;">e</span><span class="choreo-char"
                                        style="--i: 11.0000;">s</span><span class="choreo-char"
                                        style="--i: 12.0000;">t</span><span class="choreo-char"
                                        style="--i: 13.0000;">i</span><span class="choreo-char"
                                        style="--i: 14.0000;">n</span><span class="choreo-char"
                                        style="--i: 15.0000;">a</span><span class="choreo-char"
                                        style="--i: 16.0000;">t</span><span class="choreo-char"
                                        style="--i: 17.0000;">i</span><span class="choreo-char"
                                        style="--i: 18.0000;">o</span><span class="choreo-char"
                                        style="--i: 19.0000;">n</span></span>
                            </h2><span class="dest-mosaic__rule" aria-hidden="true"></span>
                            <p class="dest-mosaic__lede">Sumiramsairealtors creates destinations people return to, defined
                                as much by the
                                experiences
                                they offer as by the landmarks within them.</p><a data-testid="home-dest-intro-cue"
                                class="fold-cue dest-mosaic__cue" href="#" data-fold-cue="true"><span
                                    class="fold-cue__label">Scroll to explore</span><span class="fold-cue__track"
                                    aria-hidden="true"><span class="fold-cue__trace"></span></span></a>
                        </div>
                    </section>

                    <!-- ==========================================
                                             EMAAR DESTINATION MOSAIC SECTION
                                        ========================================== -->


                    <section id="destinations" class="dest-mosaic" data-dest-mosaic="true">

                        <div class="dest-mosaic__track">
                            <div class="dest-mosaic__pin">

                                <div class="dest-mosaic__scene">

                                    <!-- CENTER VIDEO -->
                                    <figure class="dest-mosaic__video">
                                        <video class="dest-mosaic__video-element" autoplay muted loop playsinline
                                            webkit-playsinline preload="auto" disablepictureinpicture
                                            poster="{{ asset('assets/frontend/images/abc.png') }}">

                                            <source
                                                src="{{ asset('assets/frontend/videos/emaar_brand_2026_web_dad223430b.mp4') }}"
                                                type="video/mp4">
                                        </video>
                                    </figure>

                                    <!-- IMAGE GRID -->
                                    <div class="dest-mosaic__grid">

                                        <!-- LEFT TOP -->
                                        <figure class="dest-mosaic__tile dest-mosaic__tile--a">
                                            <img src="{{ asset('assets/frontend/images/abc.png') }}"
                                                alt="Emaar Hospitality">

                                            <figcaption class="dest-mosaic__label">
                                                Emaar Hospitality
                                            </figcaption>
                                        </figure>

                                        <!-- LEFT BOTTOM -->
                                        <figure class="dest-mosaic__tile dest-mosaic__tile--b">
                                            <img src="{{ asset('assets/frontend/images/abc.png') }}" alt="Emaar Malls">

                                            <figcaption class="dest-mosaic__label">
                                                Emaar Malls
                                            </figcaption>
                                        </figure>

                                        <!-- CENTER VIDEO SPACE -->
                                        <div class="dest-mosaic__slot"></div>

                                        <!-- RIGHT TOP -->
                                        <figure class="dest-mosaic__tile dest-mosaic__tile--c">
                                            <img src="{{ asset('assets/frontend/images/abc.png') }}" alt="Emaar Properties">

                                            <figcaption class="dest-mosaic__label">
                                                Emaar Properties
                                            </figcaption>
                                        </figure>

                                        <!-- RIGHT BOTTOM -->
                                        <figure class="dest-mosaic__tile dest-mosaic__tile--d">
                                            <img src="{{ asset('assets/frontend/images/abc.png') }}"
                                                alt="Emaar Entertainment">

                                            <figcaption class="dest-mosaic__label">
                                                Emaar Entertainment
                                            </figcaption>
                                        </figure>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- END EMAAR DESTINATION MOSAIC -->
                </div>
                <section data-testid="home-legacy-vision" id="legacy" class="legacy-vision is-shutter"
                    aria-label="A legacy built on vision" data-legacy="true"
                    style="--scene: 0.0000; position: sticky; top: 0px; z-index: 15; --enter: 0.000; --cover: 0.000;">
                    <div class="legacy-vision__track" data-legacy-track="true">
                        <div class="legacy-vision__pin">
                            <div class="legacy-vision__inner">
                                <h2 data-testid="home-legacy-vision-heading" class="legacy-vision__heading"
                                    data-choreo="true" data-legacy-rise="true" style="--i: 0; --scene: 0.0000;"
                                    data-choreo-ready="1" aria-label="A Legacy Built on Vision"><span class="choreo-word"
                                        aria-hidden="true"><span class="choreo-char" style="--i: 0.0000;">A</span></span>
                                    <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                            style="--i: 1.0000;">L</span><span class="choreo-char"
                                            style="--i: 2.0000;">e</span><span class="choreo-char"
                                            style="--i: 3.0000;">g</span><span class="choreo-char"
                                            style="--i: 4.0000;">a</span><span class="choreo-char"
                                            style="--i: 5.0000;">c</span><span class="choreo-char"
                                            style="--i: 6.0000;">y</span></span> <span class="choreo-word"
                                        aria-hidden="true"><span class="choreo-char" style="--i: 7.0000;">B</span><span
                                            class="choreo-char" style="--i: 8.0000;">u</span><span class="choreo-char"
                                            style="--i: 9.0000;">i</span><span class="choreo-char"
                                            style="--i: 10.0000;">l</span><span class="choreo-char"
                                            style="--i: 11.0000;">t</span></span> <span class="choreo-word"
                                        aria-hidden="true"><span class="choreo-char" style="--i: 12.0000;">o</span><span
                                            class="choreo-char" style="--i: 13.0000;">n</span></span> <span
                                        class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                            style="--i: 14.0000;">V</span><span class="choreo-char"
                                            style="--i: 15.0000;">i</span><span class="choreo-char"
                                            style="--i: 16.0000;">s</span><span class="choreo-char"
                                            style="--i: 17.0000;">i</span><span class="choreo-char"
                                            style="--i: 18.0000;">o</span><span class="choreo-char"
                                            style="--i: 19.0000;">n</span></span>
                                </h2>
                                <p class="legacy-vision__lede" data-legacy-rise="true" style="--i:1">Across residential,
                                    commercial
                                    and etc, our portfolio brings together destinations and experiences
                                    created to stand the
                                    test of time.</p>
                                <div class="legacy-vision__rule" data-legacy-rise="true" style="--i:2" aria-hidden="true">
                                </div>
                                <dl data-testid="home-legacy-vision-stat-list" class="legacy-vision__stats"
                                    data-legacy-rise="true" style="--i:3; margin-top: 30px;">
                                    <div data-testid="home-legacy-vision-stat-item" class="legacy-vision__stat">
                                        <dt>
                                            <span class="legacy-vision__num" data-count="98" data-decimals="0"
                                                data-prefix="" data-suffix="%">
                                                <span class="legacy-vision__num-ghost" aria-hidden="true">98%</span>
                                                <span class="legacy-vision__num-live">0%</span>
                                            </span>
                                        </dt>
                                        <dd>Client Satisfaction Rate</dd>
                                    </div>

                                    <div data-testid="home-legacy-vision-stat-item" class="legacy-vision__stat">
                                        <dt>
                                            <span class="legacy-vision__num" data-count="360" data-decimals="0"
                                                data-prefix="" data-suffix="°">
                                                <span class="legacy-vision__num-ghost" aria-hidden="true">360°</span>
                                                <span class="legacy-vision__num-live">0°</span>
                                            </span>
                                        </dt>
                                        <dd>Real Estate Solutions</dd>
                                    </div>

                                    <div data-testid="home-legacy-vision-stat-item" class="legacy-vision__stat">
                                        <dt>
                                            <span class="legacy-vision__num" data-count="15" data-decimals="0"
                                                data-prefix="" data-suffix="+">
                                                <span class="legacy-vision__num-ghost" aria-hidden="true">15+</span>
                                                <span class="legacy-vision__num-live">0+</span>
                                            </span>
                                        </dt>
                                        <dd>Completed Projects</dd>
                                    </div>

                                    <div data-testid="home-legacy-vision-stat-item" class="legacy-vision__stat">
                                        <dt>
                                            <span class="legacy-vision__num" data-count="500" data-decimals="0"
                                                data-prefix="" data-suffix="+">
                                                <span class="legacy-vision__num-ghost" aria-hidden="true">500+</span>
                                                <span class="legacy-vision__num-live">0+</span>
                                            </span>
                                        </dt>
                                        <dd>Happy Clients</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                </section>



                <section data-testid="home-press" id="beyond" class="press-latest is-shutter"
                    aria-labelledby="press-latest-title"
                    style="position: sticky; top: 0px; z-index: 16; --enter: 0.000; --cover: 0.000; transform: translate3d(0px, 0px, 0px);">
                    <div class="press-latest__inner">
                        <div class="press-latest__head" data-press="true" style="--scene: 0.0000;">
                            <div class="press-latest__intro">
                                <p class="press-latest__eyebrow">Press Releases</p>
                                <h2 data-testid="home-press-title" class="press-latest__title" id="press-latest-title"
                                    data-choreo="true" data-choreo-ready="1" aria-label="The Latest from Emaar"
                                    style="--scene: 0.0000;"><span class="choreo-word" aria-hidden="true"><span
                                            class="choreo-char" style="--i: 0.0000;">T</span><span class="choreo-char"
                                            style="--i: 1.0000;">h</span><span class="choreo-char"
                                            style="--i: 2.0000;">e</span></span> <span class="choreo-word"
                                        aria-hidden="true"><span class="choreo-char" style="--i: 3.0000;">L</span><span
                                            class="choreo-char" style="--i: 4.0000;">a</span><span class="choreo-char"
                                            style="--i: 5.0000;">t</span><span class="choreo-char"
                                            style="--i: 6.0000;">e</span><span class="choreo-char"
                                            style="--i: 7.0000;">s</span><span class="choreo-char"
                                            style="--i: 8.0000;">t</span></span> <span class="choreo-word"
                                        aria-hidden="true"><span class="choreo-char" style="--i: 9.0000;">f</span><span
                                            class="choreo-char" style="--i: 10.0000;">r</span><span class="choreo-char"
                                            style="--i: 11.0000;">o</span><span class="choreo-char"
                                            style="--i: 12.0000;">m</span></span> <span class="choreo-word"
                                        aria-hidden="true"><span class="choreo-char" style="--i: 13.0000;">E</span><span
                                            class="choreo-char" style="--i: 14.0000;">m</span><span class="choreo-char"
                                            style="--i: 15.0000;">a</span><span class="choreo-char"
                                            style="--i: 16.0000;">a</span><span class="choreo-char"
                                            style="--i: 17.0000;">r</span></span></h2>
                                <p class="press-latest__say" style="--delay:0.18">Results, partnerships and masterplans,
                                    announced from
                                    Dubai.</p>
                            </div><a data-testid="home-press-all-link" class="press-latest__all" style="--delay:0.26"
                                href="https://www.emaar.com/en/press-release-listing">All press releases<!-- --> <span
                                    aria-hidden="true">→</span></a>
                        </div><span class="press-latest__rule" aria-hidden="true" data-press="true"
                            style="--scene: 0.0000;"></span>
                    </div>
                    <div class="press-latest__rail" data-press="true" style="--scene: 0.0000;">
                        <ul data-testid="home-press-list" class="press-latest__track" id="press-latest-track"
                            data-press-track="true" tabindex="0" aria-label="Latest press releases">
                            <li data-testid="home-press-item" class="press-latest__card" style="--delay:0"><a
                                    data-testid="home-press-item-link" draggable="false" aria-labelledby="press-card-head-0"
                                    href="https://www.emaar.com/en/press-release-listing/emaar-celebrates-dubais-unstoppable-spirit-with-spectacular-nye-2027-and-special-performance-by-cirque-du-soleil">
                                    <figure class="press-latest__card-media"><img
                                            alt="Emaar Celebrates Dubai’s Unstoppable Spirit with Spectacular NYE 2027 and Special Performance by Cirque du Soleil"
                                            draggable="false" loading="lazy" width="900" height="514" decoding="async"
                                            data-nimg="1" style="color:transparent" sizes="(max-width: 760px) 78vw, 42vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FImage-Oct-29-2026-04_03_52-PM-1.png&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FImage-Oct-29-2026-04_03_52-PM-1.png&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FImage-Oct-29-2026-04_03_52-PM-1.png&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FImage-Oct-29-2026-04_03_52-PM-1.png&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FImage-Oct-29-2026-04_03_52-PM-1.png&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FImage-Oct-29-2026-04_03_52-PM-1.png&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FImage-Oct-29-2026-04_03_52-PM-1.png&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FImage-Oct-29-2026-04_03_52-PM-1.png&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FImage-Oct-29-2026-04_03_52-PM-1.png&amp;w=2560&amp;q=75 2560w"
                                            src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/Image-Oct-29-2026-04_03_52-PM-1.avif">
                                    </figure>
                                    <div class="press-latest__card-body">
                                        <p class="press-latest__meta"><time datetime="2026-11-17T15:52:28.140Z">NOV 17,
                                                2026</time><i aria-hidden="true">/</i><span>Business Segments</span></p>
                                        <p class="press-latest__card-head" id="press-card-head-0">Emaar Celebrates Dubai’s
                                            Unstoppable Spirit
                                            with Spectacular NYE 2027 and Special Performance by Cirque du Soleil</p>
                                    </div>
                                </a></li>
                            <li data-testid="home-press-item" class="press-latest__card" style="--delay:0.06"><a
                                    data-testid="home-press-item-link" draggable="false" aria-labelledby="press-card-head-1"
                                    href="https://www.emaar.com/en/press-release-listing/dubai-square-business-district-the-address-of-ambition">
                                    <figure class="press-latest__card-media"><img
                                            alt="Dubai Square Business District: The Address of Ambition" draggable="false"
                                            loading="lazy" width="900" height="514" decoding="async" data-nimg="1"
                                            style="color:transparent" sizes="(max-width: 760px) 78vw, 42vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F260201_AerialViewUpdate_Highres_NoIcon.png&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F260201_AerialViewUpdate_Highres_NoIcon.png&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F260201_AerialViewUpdate_Highres_NoIcon.png&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F260201_AerialViewUpdate_Highres_NoIcon.png&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F260201_AerialViewUpdate_Highres_NoIcon.png&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F260201_AerialViewUpdate_Highres_NoIcon.png&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F260201_AerialViewUpdate_Highres_NoIcon.png&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F260201_AerialViewUpdate_Highres_NoIcon.png&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F260201_AerialViewUpdate_Highres_NoIcon.png&amp;w=2560&amp;q=75 2560w"
                                            src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/260201_AerialViewUpdate_Highres_NoIcon.png">
                                    </figure>
                                    <div class="press-latest__card-body">
                                        <p class="press-latest__meta"><time datetime="2026-11-09T08:26:50.699Z">NOV 09,
                                                2026</time><i aria-hidden="true">/</i><span>Business Segments</span></p>
                                        <p class="press-latest__card-head" id="press-card-head-1">Dubai Square Business
                                            District: The Address
                                            of Ambition</p>
                                    </div>
                                </a></li>
                            <li data-testid="home-press-item" class="press-latest__card" style="--delay:0.12"><a
                                    data-testid="home-press-item-link" draggable="false" aria-labelledby="press-card-head-2"
                                    href="https://www.emaar.com/en/press-release-listing/emaars-net-profit-before-tax-increased-by-18-to-aed-19-8-billion-us-5-4-billion-in-the-first-nine-months-of-2026-revenue-backlog-stands-at-aed-158-8-billion-us-43-2-billion">
                                    <figure class="press-latest__card-media"><img
                                            alt="Emaar’s Net Profit before Tax increased by 18% to AED 19.8 billion (US$ 5.4 billion) in the First Nine Months of 2026; Revenue Backlog stands at AED 158.8 billion (US$ 43.2 billion)"
                                            draggable="false" loading="lazy" width="900" height="514" decoding="async"
                                            data-nimg="1" style="color:transparent" sizes="(max-width: 760px) 78vw, 42vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/776404E4-99DE-4F15-B108-60FC2C887F1DCRM00144-Enhanced-NR.jpeg">
                                    </figure>
                                    <div class="press-latest__card-body">
                                        <p class="press-latest__meta"><time datetime="2026-11-05T12:07:39.505Z">NOV 05,
                                                2026</time><i aria-hidden="true">/</i><span>Business Segments</span></p>
                                        <p class="press-latest__card-head" id="press-card-head-2">Emaar’s Net Profit before
                                            Tax increased by
                                            18% to AED 19.8 billion (US$ 5.4 billion) in the First Nine Months of 2026;
                                            Revenue Backlog stands
                                            at AED 158.8 billion (US$ 43.2 billion)</p>
                                    </div>
                                </a></li>
                            <li data-testid="home-press-item" class="press-latest__card" style="--delay:0.18"><a
                                    data-testid="home-press-item-link" draggable="false" aria-labelledby="press-card-head-3"
                                    href="https://www.emaar.com/en/press-release-listing/emaar-developments-revenue-rises-26-to-aed-22-2-billion-us-6-billion-net-profit-increases-by-24-to-aed-10-8-billion-us-2-9-billion-in-the-first-nine-months-of-2026">
                                    <figure class="press-latest__card-media"><img
                                            alt="Emaar Development’s revenue rises 26% to AED 22.2 billion (US$ 6.0 billion); net profit increases by 24% to AED 10.8 billion (US$ 2.9 billion) in the first nine months of 2026"
                                            draggable="false" loading="lazy" width="900" height="514" decoding="async"
                                            data-nimg="1" style="color:transparent" sizes="(max-width: 760px) 78vw, 42vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/97D934C5-29BF-4EF1-AA26-C18BE6368474Address-Creek-Harbour---Night.jpeg">
                                    </figure>
                                    <div class="press-latest__card-body">
                                        <p class="press-latest__meta"><time datetime="2026-11-05T11:34:30.849Z">NOV 05,
                                                2026</time><i aria-hidden="true">/</i><span>Business Segments</span></p>
                                        <p class="press-latest__card-head" id="press-card-head-3">Emaar Development’s
                                            revenue rises 26% to AED
                                            22.2 billion (US$ 6.0 billion); net profit increases by 24% to AED 10.8 billion
                                            (US$ 2.9 billion) in
                                            the first nine months of 2026</p>
                                    </div>
                                </a></li>
                            <li data-testid="home-press-item" class="press-latest__card" style="--delay:0.24"><a
                                    data-testid="home-press-item-link" draggable="false" aria-labelledby="press-card-head-4"
                                    href="https://www.emaar.com/en/press-release-listing/dubai-square-mall-air-conditioned-parking-with-full-interior-design-treatment">
                                    <figure class="press-latest__card-media"><img
                                            alt="Dubai Square Mall Air-Conditioned Parking with Full Interior Design Treatment"
                                            draggable="false" loading="lazy" width="900" height="514" decoding="async"
                                            data-nimg="1" style="color:transparent" sizes="(max-width: 760px) 78vw, 42vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FCarpark_Planters_Update_fa606945fe_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FCarpark_Planters_Update_fa606945fe_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FCarpark_Planters_Update_fa606945fe_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FCarpark_Planters_Update_fa606945fe_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FCarpark_Planters_Update_fa606945fe_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FCarpark_Planters_Update_fa606945fe_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FCarpark_Planters_Update_fa606945fe_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FCarpark_Planters_Update_fa606945fe_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FCarpark_Planters_Update_fa606945fe_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/Carpark_Planters_Update_fa606945fe_prod.jpeg">
                                    </figure>
                                    <div class="press-latest__card-body">
                                        <p class="press-latest__meta"><time datetime="2026-09-07T06:24:37.808Z">SEP 07,
                                                2026</time><i aria-hidden="true">/</i><span>Business Segments</span></p>
                                        <p class="press-latest__card-head" id="press-card-head-4">Dubai Square Mall
                                            Air-Conditioned Parking
                                            with Full Interior Design Treatment</p>
                                    </div>
                                </a></li>
                            <li data-testid="home-press-item" class="press-latest__card" style="--delay:0.3"><a
                                    data-testid="home-press-item-link" draggable="false" aria-labelledby="press-card-head-5"
                                    href="https://www.emaar.com/en/press-release-listing/emaar-development-reports-property-sales-of-aed-22-4-billion-us-6-1-billion-net-profit-increases-by-43-to-aed-6-7-billion-us-1-8-billion-in-h1-2026">
                                    <figure class="press-latest__card-media"><img
                                            alt="Emaar Development reports property sales of AED 22.4 billion (US$ 6.1 billion); net profit increases by 43% to AED 6.7 billion (US$ 1.8 billion) in H1 2026"
                                            draggable="false" loading="lazy" width="900" height="514" decoding="async"
                                            data-nimg="1" style="color:transparent" sizes="(max-width: 760px) 78vw, 42vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FAddress_Creek_Harbour_Night_cd28d2f902_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FAddress_Creek_Harbour_Night_cd28d2f902_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FAddress_Creek_Harbour_Night_cd28d2f902_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FAddress_Creek_Harbour_Night_cd28d2f902_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FAddress_Creek_Harbour_Night_cd28d2f902_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FAddress_Creek_Harbour_Night_cd28d2f902_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FAddress_Creek_Harbour_Night_cd28d2f902_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FAddress_Creek_Harbour_Night_cd28d2f902_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FAddress_Creek_Harbour_Night_cd28d2f902_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/Address_Creek_Harbour_Night_cd28d2f902_prod.jpeg">
                                    </figure>
                                    <div class="press-latest__card-body">
                                        <p class="press-latest__meta"><time datetime="2026-08-07T07:44:02.378Z">AUG 07,
                                                2026</time><i aria-hidden="true">/</i><span>Business Segments</span></p>
                                        <p class="press-latest__card-head" id="press-card-head-5">Emaar Development reports
                                            property sales of
                                            AED 22.4 billion (US$ 6.1 billion); net profit increases by 43% to AED 6.7
                                            billion (US$ 1.8 billion)
                                            in H1 2026</p>
                                    </div>
                                </a></li>
                            <li data-testid="home-press-item" class="press-latest__card" style="--delay:0.36"><a
                                    data-testid="home-press-item-link" draggable="false" aria-labelledby="press-card-head-6"
                                    href="https://www.emaar.com/en/press-release-listing/emaars-net-profit-before-tax-increased-by-23-to-aed-12-8-billion-us-3-5-billion-revenue-backlog-reaches-aed-164-9-billion-us-44-9-billion-in-h1-2026">
                                    <figure class="press-latest__card-media"><img
                                            alt="Emaar's Net Profit before Tax increased by 23% to AED 12.8 billion (US$ 3.5 billion); Revenue Backlog reaches AED 164.9 billion (US$ 44.9 billion) in H1 2026"
                                            draggable="false" loading="lazy" width="900" height="514" decoding="async"
                                            data-nimg="1" style="color:transparent" sizes="(max-width: 760px) 78vw, 42vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FCRM_00144_Enhanced_NR_5f96580e63_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FCRM_00144_Enhanced_NR_5f96580e63_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FCRM_00144_Enhanced_NR_5f96580e63_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FCRM_00144_Enhanced_NR_5f96580e63_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FCRM_00144_Enhanced_NR_5f96580e63_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FCRM_00144_Enhanced_NR_5f96580e63_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FCRM_00144_Enhanced_NR_5f96580e63_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FCRM_00144_Enhanced_NR_5f96580e63_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FCRM_00144_Enhanced_NR_5f96580e63_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/CRM_00144_Enhanced_NR_5f96580e63_prod.jpeg">
                                    </figure>
                                    <div class="press-latest__card-body">
                                        <p class="press-latest__meta"><time datetime="2026-08-07T07:37:03.857Z">AUG 07,
                                                2026</time><i aria-hidden="true">/</i><span>Business Segments</span></p>
                                        <p class="press-latest__card-head" id="press-card-head-6">Emaar's Net Profit before
                                            Tax increased by
                                            23% to AED 12.8 billion (US$ 3.5 billion); Revenue Backlog reaches AED 164.9
                                            billion (US$ 44.9
                                            billion) in H1 2026</p>
                                    </div>
                                </a></li>
                            <li data-testid="home-press-item" class="press-latest__card" style="--delay:0.42"><a
                                    data-testid="home-press-item-link" draggable="false" aria-labelledby="press-card-head-7"
                                    href="https://www.emaar.com/en/press-release-listing/emaar-development-and-adcb-form-strategic-collaboration-to-transform-the-home-buying-experience-with-innovative-financing-solutions">
                                    <figure class="press-latest__card-media"><img
                                            alt="Emaar Development and ADCB Form Strategic Collaboration to Transform the Home-Buying Experience with Innovative Financing Solutions"
                                            draggable="false" loading="lazy" width="900" height="514" decoding="async"
                                            data-nimg="1" style="color:transparent" sizes="(max-width: 760px) 78vw, 42vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FDSC_3651_ffe3e32a65_prod.JPG&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FDSC_3651_ffe3e32a65_prod.JPG&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FDSC_3651_ffe3e32a65_prod.JPG&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FDSC_3651_ffe3e32a65_prod.JPG&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FDSC_3651_ffe3e32a65_prod.JPG&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FDSC_3651_ffe3e32a65_prod.JPG&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FDSC_3651_ffe3e32a65_prod.JPG&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FDSC_3651_ffe3e32a65_prod.JPG&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FDSC_3651_ffe3e32a65_prod.JPG&amp;w=2560&amp;q=75 2560w"
                                            src="./Leading Real Estate Property Developer in Dubai, UAE _ Emaar Properties_files/DSC_3651_ffe3e32a65_prod.jpeg">
                                    </figure>
                                    <div class="press-latest__card-body">
                                        <p class="press-latest__meta"><time datetime="2026-07-29T08:06:36.198Z">JUL 29,
                                                2026</time><i aria-hidden="true">/</i><span>Business Segments</span></p>
                                        <p class="press-latest__card-head" id="press-card-head-7">Emaar Development and ADCB
                                            Form Strategic
                                            Collaboration to Transform the Home-Buying Experience with Innovative Financing
                                            Solutions</p>
                                    </div>
                                </a></li>
                        </ul>
                        <div class="press-latest__controls">
                            <div class="press-latest__progress" aria-hidden="true"><span data-press-bar="true"
                                    style="width: 27.51%; left: 0%;"></span></div>
                            <div class="press-latest__arrows"><button data-testid="home-press-prev" type="button"
                                    class="press-latest__arrow" aria-label="Previous press releases"
                                    aria-controls="press-latest-track" data-press-prev="" disabled=""><svg
                                        viewBox="0 0 26 10" width="26" height="10" aria-hidden="true" focusable="false">
                                        <path d="M25 5H1M6 1L1 5l5 4" fill="none" stroke="currentColor" stroke-width="1.1">
                                        </path>
                                    </svg></button><button data-testid="home-press-next" type="button"
                                    class="press-latest__arrow" aria-label="More press releases"
                                    aria-controls="press-latest-track" data-press-next="" fdprocessedid="r1783o"><svg
                                        viewBox="0 0 26 10" width="26" height="10" aria-hidden="true" focusable="false">
                                        <path d="M1 5h24M20 1l5 4-5 4" fill="none" stroke="currentColor" stroke-width="1.1">
                                        </path>
                                    </svg></button></div>
                        </div>
                    </div>
                </section>
                <section data-testid="home-converse" id="converse" class="converse is-shutter" aria-label="Speak with us"
                    style="--scene: 0.0000; z-index: 18; --enter: 0.000;">
                    <div class="converse__media" aria-hidden="true">
                        <div class="converse__stage"><video class="dest-mosaic__video-element" autoplay muted loop
                                playsinline webkit-playsinline preload="auto" disablepictureinpicture
                                poster="{{ asset('assets/frontend/images/abc.png') }}">

                                <source src="{{ asset('assets/frontend/videos/converse_74b876e654.mp4') }}"
                                    type="video/mp4">
                            </video>
                            <div class="converse__slide converse__slide--ais-active"
                                data-bg="{{ asset('assets/frontend/images/abc.png') }}"></div>
                            <div class="converse__slide converse__slide--b"
                                data-bg="{{ asset('assets/frontend/images/abc.png') }}"></div>
                            <div class="converse__slide converse__slide--c"
                                data-bg="{{ asset('assets/frontend/images/abc.png') }}"></div>
                        </div>
                        <div class="converse__wash"></div>
                    </div>
                    <div class="converse__inner">
                        <h2 data-testid="home-converse-heading" class="converse__heading reveal" data-choreo="true"
                            data-choreo-ready="1" aria-label="The journey begins with a conversation"
                            style="--scene: 0.0000;"><span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                    style="--i: 0.0000;">T</span><span class="choreo-char"
                                    style="--i: 0.7031;">h</span><span class="choreo-char"
                                    style="--i: 1.4063;">e</span></span> <span class="choreo-word" aria-hidden="true"><span
                                    class="choreo-char" style="--i: 2.1094;">j</span><span class="choreo-char"
                                    style="--i: 2.8125;">o</span><span class="choreo-char"
                                    style="--i: 3.5156;">u</span><span class="choreo-char"
                                    style="--i: 4.2188;">r</span><span class="choreo-char"
                                    style="--i: 4.9219;">n</span><span class="choreo-char"
                                    style="--i: 5.6250;">e</span><span class="choreo-char"
                                    style="--i: 6.3281;">y</span></span> <span class="choreo-word" aria-hidden="true"><span
                                    class="choreo-char" style="--i: 7.0313;">b</span><span class="choreo-char"
                                    style="--i: 7.7344;">e</span><span class="choreo-char"
                                    style="--i: 8.4375;">g</span><span class="choreo-char"
                                    style="--i: 9.1406;">i</span><span class="choreo-char"
                                    style="--i: 9.8438;">n</span><span class="choreo-char"
                                    style="--i: 10.5469;">s</span></span> <span class="choreo-word" aria-hidden="true"><span
                                    class="choreo-char" style="--i: 11.2500;">w</span><span class="choreo-char"
                                    style="--i: 11.9531;">i</span><span class="choreo-char"
                                    style="--i: 12.6563;">t</span><span class="choreo-char"
                                    style="--i: 13.3594;">h</span></span> <span class="choreo-word" aria-hidden="true"><span
                                    class="choreo-char" style="--i: 14.0625;">a</span></span>
                            <span class="choreo-word" aria-hidden="true"><span class="choreo-char"
                                    style="--i: 14.7656;">c</span><span class="choreo-char"
                                    style="--i: 15.4688;">o</span><span class="choreo-char"
                                    style="--i: 16.1719;">n</span><span class="choreo-char"
                                    style="--i: 16.8750;">v</span><span class="choreo-char"
                                    style="--i: 17.5781;">e</span><span class="choreo-char"
                                    style="--i: 18.2813;">r</span><span class="choreo-char"
                                    style="--i: 18.9844;">s</span><span class="choreo-char"
                                    style="--i: 19.6875;">a</span><span class="choreo-char"
                                    style="--i: 20.3906;">t</span><span class="choreo-char"
                                    style="--i: 21.0938;">i</span><span class="choreo-char"
                                    style="--i: 21.7969;">o</span><span class="choreo-char"
                                    style="--i: 22.5000;">n</span></span>
                        </h2>
                        <p class="converse__text reveal" style="transition-delay:80ms">Explore a home or investment, begin a
                            media
                            conversation, propose a brand partnership or enquire about becoming a supplier. Our team will
                            connect you
                            with the people best placed to help.</p><a data-testid="home-converse-cta"
                            class="converse__cta reveal" style="transition-delay:140ms"
                            href="mailto:info@sumiramsairealtors.com" aria-haspopup="dialog">Speak with us</a>
                    </div>
                </section>

            </div>
    </section>

@endsection