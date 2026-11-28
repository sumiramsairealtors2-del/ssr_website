@extends('layouts.frontend')

@section('title', 'About Us')

@section('content')
<section class="about-us">
    <div class="container">
        <div data-testid="site-header-mega-menu"
            class="mIo1JG_megaRoot pointer-events-none fixed inset-0 z-[calc(var(--z-header)-1)]" data-skin="interior">
            <div data-testid="site-header-mega-scrim"
                class="mIo1JG_scrim pointer-events-auto absolute bottom-0 start-0 end-0 top-[var(--em-header-height)] bg-[rgba(var(--em-rgb-veil),0.42)]"
                aria-hidden="true"></div>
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
                        <p class="m-0 whitespace-nowrap font-body text-[12.5px] text-[rgba(var(--em-rgb-on-inverse),0.55)]">14 newly
                            launched · 63 with units available</p>
                    </div>
                    <div data-testid="site-header-mega-columns" class="flex flex-nowrap gap-[clamp(30px,4vw,84px)]">
                        <div data-testid="site-header-mega-column" class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink"
                            style="--i: 0;">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                Newly launched</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/valia-at-dubai-creek-harbour"><span>Valia</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Dubai Creek
                                        Harbour</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/golf-trails-at-emaar-south"><span>Golf Trails</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Emaar South</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/golf-fields-at-emaar-south"><span>Golf Fields</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Emaar South</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/golf-vale-at-emaar-south"><span>Golf Vale</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Emaar South</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/fior-1-at-rashid-yachts-and-marina"><span>Fior 1</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Rashid Yachts &amp;
                                        Marina</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/latest-launches"><span>All latest launches</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">68 releases</span></a></div>
                        </div>
                        <div data-testid="site-header-mega-column" class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink"
                            style="--i: 1;">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                Most availability</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/terra-woods-at-expo-living"><span>Terra Woods at Expo Living
                                        by Emaar</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">31
                                        units</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/creek-haven-at-dubai-creek-harbour"><span>Creek Haven at Dubai
                                        Creek Harbour</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">26
                                        units</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/avarra-by-palace-at-business-bay"><span>Avarra by
                                        Palace</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">20
                                        units</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/baystar-by-vida-at-rashid-yachts-marina"><span>Baystar by Vida
                                        at Rashid Yachts &amp; Marina</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">20 units</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/properties/greencrest-at-dubai-hills-estate"><span>Greencrest at Dubai
                                        Hills Estate</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">20
                                        units</span></a></div>
                        </div>
                        <div data-testid="site-header-mega-column" class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink"
                            style="--i: 2;">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                By community</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/dubai-creek-harbour"><span>Dubai Creek
                                        Harbour</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">18
                                        releases</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/dubai-hills-estate"><span>Dubai Hills Estate</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">12 releases</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/emaar-south"><span>Emaar South</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">12 releases</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/rashid-yachts-marina"><span>Rashid Yachts &amp;
                                        Marina</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">9
                                        releases</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/downtown-dubai"><span>Downtown Dubai</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">3 releases</span></a></div>
                        </div>
                        <div data-testid="site-header-mega-feature"
                            class="mIo1JG_item mIo1JG_feature ms-auto w-[min(calc(var(--mega-rem)*22.5),100%)] min-w-[calc(var(--mega-rem)*12.5)] shrink"
                            style="--i: 3;">
                            <div class="relative aspect-[16/10] overflow-hidden bg-[#26241f]"><img alt="Valia" loading="lazy"
                                    decoding="async" data-nimg="fill" class="mIo1JG_featureImage object-cover" sizes="360px"
                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=2560&amp;q=75 2560w"
                                    src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/mega_launches_valia_54abb0670e.avif"
                                    style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                            <div class="mt-[var(--mega-rem)] flex items-baseline justify-between gap-[calc(var(--mega-rem)*0.875)]">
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
                            Communities</p><span class="h-px flex-1 bg-[rgba(var(--em-rgb-on-inverse),0.16)]" aria-hidden="true"></span>
                        <p class="m-0 whitespace-nowrap font-body text-[12.5px] text-[rgba(var(--em-rgb-on-inverse),0.55)]">Ten
                            communities across the UAE</p>
                    </div>
                    <div data-testid="site-header-mega-columns" class="flex flex-nowrap gap-[clamp(30px,4vw,84px)]">
                        <div data-testid="site-header-mega-column" class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink"
                            style="--i: 0;">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                Flagship</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/downtown-dubai"><span>Downtown Dubai</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">17 collections</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/dubai-creek-harbour"><span>Dubai Creek
                                        Harbour</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">41
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/dubai-hills-estate"><span>Dubai Hills Estate</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">43 collections</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/emaar-beachfront"><span>Emaar Beachfront</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">11 collections</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/emaar-south"><span>Emaar South</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">30 collections</span></a>
                            </div>
                        </div>
                        <div data-testid="site-header-mega-column" class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink"
                            style="--i: 1;">
                            <p
                                class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                Rising</p>
                            <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/the-heights-country-club-wellness"><span>The Heights
                                        Country Club</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">3
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/the-oasis"><span>The Oasis</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">9 collections</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/the-valley"><span>The Valley</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">24 collections</span></a><a
                                    data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/rashid-yachts-marina"><span>Rashid Yachts &amp;
                                        Marina</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">19
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities/grand-polo-club-and-resort"><span>Grand Polo Club &amp;
                                        Resort</span><span class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">12
                                        collections</span></a><a data-testid="site-header-mega-link"
                                    class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                    href="https://www.emaar.com/en/our-communities"><span>All communities</span><span
                                        class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">Overview</span></a></div>
                        </div>
                        <div data-testid="site-header-mega-feature"
                            class="mIo1JG_item mIo1JG_feature ms-auto w-[min(calc(var(--mega-rem)*22.5),100%)] min-w-[calc(var(--mega-rem)*12.5)] shrink"
                            style="--i: 2;">
                            <div class="relative aspect-[16/10] overflow-hidden bg-[#26241f]"><img alt="The Oasis" loading="lazy"
                                    decoding="async" data-nimg="fill" class="mIo1JG_featureImage object-cover" sizes="360px"
                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=2560&amp;q=75 2560w"
                                    src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/mega_places_oasis_d99e005623.jpeg"
                                    style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></div>
                            <div class="mt-[var(--mega-rem)] flex items-baseline justify-between gap-[calc(var(--mega-rem)*0.875)]">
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
            class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0">
            <div data-testid="about-emaar-layout" data-register="editorial" class="bg-ground">
                <div data-testid="about-emaar-root" class="AEBIJa_ab">
                    <div data-testid="about-emaar-masthead" class="AEBIJa_ab-mast"
                        style="margin-top: calc(var(--em-header-clearance) * -1);">
                        <div class="AEBIJa_ab-wrap">
                            <div class="AEBIJa_ab-mast__crumb">
                                <nav data-testid="about-emaar-breadcrumb" class="AEBIJa_em-crumb" aria-label="Breadcrumb"><a
                                        data-testid="about-emaar-breadcrumb-link" href="{{ route('home') }}">Home</a><span
                                        class="AEBIJa_em-crumb__sep" aria-hidden="true">/</span><span aria-current="page">About
                                        Emaar</span><span class="AEBIJa_em-crumb__sep" aria-hidden="true">/</span><span
                                        aria-current="page">Overview</span></nav>
                            </div>
                            <div class="AEBIJa_ab-mast__grid AEBIJa_ab-mast__grid--solo">
                                <div class="AEBIJa_ab-mast__body">
                                    <h1 data-testid="about-emaar-masthead-title" class="AEBIJa_ab-h1 ab-in-1">About Emaar Properties</h1>
                                    <div data-testid="about-emaar-masthead-intro" class="AEBIJa_ab-mast__cols ab-in-2">
                                        <p data-testid="about-emaar-masthead-lede" class="AEBIJa_ab-lede">With a net asset value of AED 247 Bn
                                            (USD 67.3 Bn)<a data-testid="about-emaar-footnote-link"
                                                href="https://www.emaar.com/en/about-emaar#nav-note" class="AEBIJa_ab-sup">*</a>, Emaar Properties
                                            ranks among the world's most admired and valuable real estate development companies. Emaar, which
                                            has established competencies in real estate, retail and shopping malls, hospitality, and leisure,
                                            shapes new lifestyles through its commitment to design excellence, build quality, and timely
                                            delivery.</p>
                                        <p data-testid="about-emaar-masthead-note" class="AEBIJa_ab-mast__note">*As of September 2026, based
                                            on asset valuations conducted by an independent third-party valuer.</p>
                                    </div>
                                    <div data-testid="about-emaar-masthead-actions" class="AEBIJa_ab-mast__acts ab-in-4"><a
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover"
                                            data-testid="about-emaar-masthead-action"
                                            href="https://www.emaar.com/en/investor-relations">Investor relations</a><a
                                            class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash"
                                            data-testid="about-emaar-masthead-action" href="https://www.emaar.com/en/contact-us">Contact us</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div data-testid="about-emaar-spine" class="AEBIJa_ab-wrap">
                        <div class="AEBIJa_ab-spine AEBIJa_ab-band">
                            <nav data-testid="about-emaar-index" class="AEBIJa_ab-index" data-ab-index="" aria-label="On this page">
                                <div class="AEBIJa_ab-index__list"><a data-testid="about-emaar-index-link" class="AEBIJa_ab-index__link"
                                        href="https://www.emaar.com/en/about-emaar#founder" aria-current="true"><span
                                            class="AEBIJa_ab-index__n">01</span><span class="AEBIJa_ab-index__t">The founder</span></a><a
                                        data-testid="about-emaar-index-link" class="AEBIJa_ab-index__link"
                                        href="https://www.emaar.com/en/about-emaar#record"><span class="AEBIJa_ab-index__n">02</span><span
                                            class="AEBIJa_ab-index__t">Our track record</span></a><a data-testid="about-emaar-index-link"
                                        class="AEBIJa_ab-index__link" href="https://www.emaar.com/en/about-emaar#international"><span
                                            class="AEBIJa_ab-index__n">03</span><span class="AEBIJa_ab-index__t">Where we are</span></a><a
                                        data-testid="about-emaar-index-link" class="AEBIJa_ab-index__link"
                                        href="https://www.emaar.com/en/about-emaar#leadership"><span class="AEBIJa_ab-index__n">04</span><span
                                            class="AEBIJa_ab-index__t">Leadership</span></a><a data-testid="about-emaar-index-link"
                                        class="AEBIJa_ab-index__link" href="https://www.emaar.com/en/about-emaar#awards"><span
                                            class="AEBIJa_ab-index__n">05</span><span class="AEBIJa_ab-index__t">Recognition</span></a><a
                                        data-testid="about-emaar-index-link" class="AEBIJa_ab-index__link"
                                        href="https://www.emaar.com/en/about-emaar#responsibility"><span
                                            class="AEBIJa_ab-index__n">06</span><span class="AEBIJa_ab-index__t">Responsibility</span></a></div>
                            </nav>
                            <div data-testid="about-emaar-spine-body" class="AEBIJa_ab-spine__body">
                                <section data-testid="about-emaar-section" class="AEBIJa_ab-sec AEBIJa_ab-sec--open" id="founder">
                                    <div class="AEBIJa_ab-sec__head is-in is-done" data-em-reveal="">
                                        <p class="AEBIJa_ab-label">01. The founder</p>
                                    </div>
                                    <div data-testid="about-emaar-split" class="AEBIJa_ab-split is-in is-done" data-em-reveal="">
                                        <div class="AEBIJa_ab-split__media">
                                            <div class="AEBIJa_ab-split__shot AEBIJa_ab-split__shot--portrait is-in is-done"
                                                data-em-reveal="media"><img alt="Mohamed Alabbar, Founder of Emaar Properties" width="1600"
                                                    height="2000" decoding="async" data-nimg="1" sizes="(min-width: 900px) 26rem, 100vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FMAA-1600x2000.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FMAA-1600x2000.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FMAA-1600x2000.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FMAA-1600x2000.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FMAA-1600x2000.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FMAA-1600x2000.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FMAA-1600x2000.webp&amp;w=2560&amp;q=75 2560w"
                                                    src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/MAA-1600x2000.jpeg"
                                                    style="color: transparent;"></div>
                                            <p class="AEBIJa_ab-split__cap">Mohamed Alabbar, Founder of Emaar Properties.</p>
                                        </div>
                                        <div class="AEBIJa_ab-split__b">
                                            <figure data-testid="about-emaar-quote" class="AEBIJa_ab-quote">
                                                <blockquote class="AEBIJa_ab-quote__t AEBIJa_ab-quote__t--hang">“We are sharpening our strategy to
                                                    be one of the world's most valuable, most innovative and most admired companies.”</blockquote>
                                                <figcaption class="AEBIJa_ab-quote__by">
                                                    <p class="AEBIJa_ab-quote__n">Mohamed Alabbar</p>
                                                    <p class="AEBIJa_ab-quote__r">Founder, Emaar Properties</p>
                                                </figcaption>
                                            </figure>
                                            <p class="AEBIJa_ab-quote__act"><a
                                                    class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash"
                                                    data-testid="about-emaar-quote-action"
                                                    href="https://www.emaar.com/en/about-emaar/founders-message">Read the Founder's Message</a></p>
                                        </div>
                                    </div>
                                </section>
                                <section data-testid="about-emaar-section" class="AEBIJa_ab-sec" id="record">
                                    <div class="AEBIJa_ab-sec__head is-in is-done" data-em-reveal="">
                                        <p class="AEBIJa_ab-label">02. Our track record</p>
                                        <h2 data-testid="about-emaar-section-heading" class="AEBIJa_ab-h2">Built, delivered, and still
                                            standing.</h2>
                                    </div>
                                    <dl data-testid="about-emaar-ledger" class="AEBIJa_ab-ledger" data-em-stagger="">
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 0;">
                                            <dt class="AEBIJa_ab-ledger__v">130,900<span aria-hidden="true">+</span></dt>
                                            <dd class="AEBIJa_ab-ledger__k">Residential units delivered in Dubai and key international markets
                                                since 2002.<span class="AEBIJa_ab-ledger__src">Emaar Properties corporate disclosure, September
                                                    2026</span></dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 1;">
                                            <dt class="AEBIJa_ab-ledger__v">590 million sq ft</dt>
                                            <dd class="AEBIJa_ab-ledger__k">Of land across the UAE and key international markets.<span
                                                    class="AEBIJa_ab-ledger__src"> Approximate, as disclosed September 2026</span></dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 2;">
                                            <dt class="AEBIJa_ab-ledger__v">1.4 million sq m</dt>
                                            <dd class="AEBIJa_ab-ledger__k">Of assets generating leasing revenue.<span
                                                    class="AEBIJa_ab-ledger__src"> Approximate, as disclosed September 2026 </span></dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 3;">
                                            <dt class="AEBIJa_ab-ledger__v">41</dt>
                                            <dd class="AEBIJa_ab-ledger__k">Hotels and resorts, with more than 10,000 keys across owned and
                                                managed properties.<span class="AEBIJa_ab-ledger__src"> As disclosed September 2026 </span></dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 4;">
                                            <dt class="AEBIJa_ab-ledger__v">21% </dt>
                                            <dd class="AEBIJa_ab-ledger__k">Of Emaar's revenue comes from shopping malls, hospitality, leisure,
                                                entertainment, commercial leasing and international businesses.<span
                                                    class="AEBIJa_ab-ledger__src"> Approximate, as disclosed September 2026</span></dd>
                                        </div>
                                    </dl>
                                    <p class="AEBIJa_ab-fine" id="nav-note" style="margin-top: 22px;">*As of September 2026, based on asset
                                        valuations conducted by an independent third-party valuer.</p>
                                    <div data-testid="about-emaar-split" class="AEBIJa_ab-split AEBIJa_ab-band--sm is-in is-done"
                                        data-em-reveal="" style="padding-bottom: 0px;">
                                        <div class="AEBIJa_ab-split__media">
                                            <div class="AEBIJa_ab-split__shot is-in is-done" data-em-reveal="media"><img
                                                    alt="Landmark destinations" loading="lazy" width="1600" height="1067" decoding="async"
                                                    data-nimg="1" sizes="(min-width: 900px) 50vw, 100vw"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FAbout-Emaar---Landmark-Destinations.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FAbout-Emaar---Landmark-Destinations.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FAbout-Emaar---Landmark-Destinations.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FAbout-Emaar---Landmark-Destinations.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FAbout-Emaar---Landmark-Destinations.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FAbout-Emaar---Landmark-Destinations.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FAbout-Emaar---Landmark-Destinations.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FAbout-Emaar---Landmark-Destinations.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FAbout-Emaar---Landmark-Destinations.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/About-Emaar---Landmark-Destinations.jpeg"
                                                    style="color: transparent;"></div>
                                            <p class="AEBIJa_ab-split__cap">Burj Khalifa, Dubai Mall and Dubai Fountain are among Emaar's
                                                landmark destinations.</p>
                                        </div>
                                        <div class="AEBIJa_ab-split__b">
                                            <h3 class="AEBIJa_ab-h3">Landmark destinations</h3>
                                            <div class="AEBIJa_ab-prose">
                                                <p><strong>Burj Khalifa</strong>, a global icon. <strong>Dubai Mall</strong>, the world's
                                                    most-visited retail and lifestyle destination. <strong>Dubai Fountain</strong>, the world's
                                                    largest performing fountain.</p>
                                            </div>
                                            <p><a class="AEBIJa_em-cta" data-testid="about-emaar-cta"
                                                    href="https://www.emaar.com/en/our-communities"><span class="AEBIJa_em-cta__l">Explore the
                                                        communities</span><span class="AEBIJa_em-cta__a" aria-hidden="true">→</span></a></p>
                                        </div>
                                    </div>
                                </section>
                                <section data-testid="about-emaar-section" class="AEBIJa_ab-sec" id="businesses">
                                    <div class="AEBIJa_ab-sec__head is-in is-done" data-em-reveal="">
                                        <h2 data-testid="about-emaar-section-heading" class="AEBIJa_ab-h2">Our Businesses</h2>
                                    </div>
                                    <div data-testid="about-emaar-rows" class="AEBIJa_ab-rows" data-em-stagger=""><a
                                            class="AEBIJa_ab-row AEBIJa_ab-row--marked AEBIJa_ab-row--shot is-in is-done"
                                            data-testid="about-emaar-row-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/other-emaar-businesses/emaar-hospitality" style="--i: 0;"><span
                                                class="AEBIJa_ab-row__marks"><img alt="" loading="lazy" decoding="async" data-nimg="fill"
                                                    class="AEBIJa_ab-row__shot" sizes="320px"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Hospitality.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/Emaar-Hospitality.jpeg"
                                                    style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></span>
                                            <div>
                                                <div class="AEBIJa_ab-row__meta"><span class="AEBIJa_ab-row__tag">Hospitality</span></div>
                                                <p class="AEBIJa_ab-row__t">Emaar Hospitality</p>
                                            </div><span class="AEBIJa_ab-row__end"><span class="AEBIJa_ab-row__arrow" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                                    </svg></span></span>
                                        </a><a class="AEBIJa_ab-row AEBIJa_ab-row--marked AEBIJa_ab-row--shot is-in is-done"
                                            data-testid="about-emaar-row-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/other-emaar-businesses/emaar-malls" style="--i: 1;"><span
                                                class="AEBIJa_ab-row__marks"><img alt="" loading="lazy" decoding="async" data-nimg="fill"
                                                    class="AEBIJa_ab-row__shot" sizes="320px"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar_Malls_c1cab9fbd2.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/Emaar_Malls_c1cab9fbd2.jpeg"
                                                    style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></span>
                                            <div>
                                                <div class="AEBIJa_ab-row__meta"><span class="AEBIJa_ab-row__tag">Retail</span></div>
                                                <p class="AEBIJa_ab-row__t">Emaar Malls</p>
                                            </div><span class="AEBIJa_ab-row__end"><span class="AEBIJa_ab-row__arrow" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                                    </svg></span></span>
                                        </a><a class="AEBIJa_ab-row AEBIJa_ab-row--marked AEBIJa_ab-row--shot is-in is-done"
                                            data-testid="about-emaar-row-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/other-emaar-businesses/burj-khalifa" style="--i: 2;"><span
                                                class="AEBIJa_ab-row__marks"><img alt="" loading="lazy" decoding="async" data-nimg="fill"
                                                    class="AEBIJa_ab-row__shot" sizes="320px"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FBurj-Khalifa.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/Burj-Khalifa.jpeg"
                                                    style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></span>
                                            <div>
                                                <div class="AEBIJa_ab-row__meta"><span class="AEBIJa_ab-row__tag">Destination</span></div>
                                                <p class="AEBIJa_ab-row__t">Burj Khalifa</p>
                                            </div><span class="AEBIJa_ab-row__end"><span class="AEBIJa_ab-row__arrow" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                                    </svg></span></span>
                                        </a><a class="AEBIJa_ab-row AEBIJa_ab-row--marked AEBIJa_ab-row--shot is-in is-done"
                                            data-testid="about-emaar-row-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/other-emaar-businesses/emaar-entertainment" style="--i: 3;"><span
                                                class="AEBIJa_ab-row__marks"><img alt="" loading="lazy" decoding="async" data-nimg="fill"
                                                    class="AEBIJa_ab-row__shot" sizes="320px"
                                                    srcset="/_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2FEmaar-Entertainment.jpg&amp;w=2560&amp;q=75 2560w"
                                                    src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/Emaar-Entertainment.jpeg"
                                                    style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></span>
                                            <div>
                                                <div class="AEBIJa_ab-row__meta"><span class="AEBIJa_ab-row__tag">Leisure</span></div>
                                                <p class="AEBIJa_ab-row__t">Emaar Entertainment</p>
                                                <p class="AEBIJa_ab-row__d">
                                                </p>
                                            </div><span class="AEBIJa_ab-row__end"><span class="AEBIJa_ab-row__arrow" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                                    </svg></span></span>
                                        </a></div>
                                </section>
                                <section data-testid="about-emaar-section" class="AEBIJa_ab-sec" id="international">
                                    <div class="AEBIJa_ab-sec__head is-in is-done" data-em-reveal="">
                                        <p class="AEBIJa_ab-label">03. Where we are</p>
                                        <h2 data-testid="about-emaar-section-heading" class="AEBIJa_ab-h2">Our International Presence</h2>
                                        <div class="AEBIJa_ab-prose">
                                            <p>Our properties each have their own unique design aesthetic, providing an aspirational lifestyle
                                                within a thriving community, supported by Emaar’s community management team.</p>
                                        </div>
                                    </div>
                                    <div data-testid="about-emaar-rows" class="AEBIJa_ab-rows" data-em-stagger=""><a
                                            href="https://sa.emaar.com/en/" class="AEBIJa_ab-row is-in is-done" target="_blank"
                                            rel="noopener noreferrer" data-testid="about-emaar-row-link" data-em-reveal="" style="--i: 0;">
                                            <div>
                                                <p class="AEBIJa_ab-row__t">Saudi Arabia</p>
                                            </div><span class="AEBIJa_ab-row__end">sa.emaar.com<span class="AEBIJa_ab-vh">(opens in a new
                                                    tab)</span><span class="AEBIJa_ab-row__arrow AEBIJa_ab-row__arrow--ext" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M4 10L10 4M10 4H5M10 4V9" stroke="currentColor" stroke-width="1.4"
                                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg></span></span>
                                        </a><a href="https://in.emaar.com/" class="AEBIJa_ab-row is-in is-done" target="_blank"
                                            rel="noopener noreferrer" data-testid="about-emaar-row-link" data-em-reveal="" style="--i: 1;">
                                            <div>
                                                <p class="AEBIJa_ab-row__t">India</p>
                                            </div><span class="AEBIJa_ab-row__end">in.emaar.com<span class="AEBIJa_ab-vh">(opens in a new
                                                    tab)</span><span class="AEBIJa_ab-row__arrow AEBIJa_ab-row__arrow--ext" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M4 10L10 4M10 4H5M10 4V9" stroke="currentColor" stroke-width="1.4"
                                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg></span></span>
                                        </a><a href="https://pk.emaar.com/" class="AEBIJa_ab-row is-in is-done" target="_blank"
                                            rel="noopener noreferrer" data-testid="about-emaar-row-link" data-em-reveal="" style="--i: 2;">
                                            <div>
                                                <p class="AEBIJa_ab-row__t">Pakistan</p>
                                            </div><span class="AEBIJa_ab-row__end">pk.emaar.com<span class="AEBIJa_ab-vh">(opens in a new
                                                    tab)</span><span class="AEBIJa_ab-row__arrow AEBIJa_ab-row__arrow--ext" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M4 10L10 4M10 4H5M10 4V9" stroke="currentColor" stroke-width="1.4"
                                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg></span></span>
                                        </a><a href="https://www.emaarmisr.com/" class="AEBIJa_ab-row is-in is-done" target="_blank"
                                            rel="noopener noreferrer" data-testid="about-emaar-row-link" data-em-reveal="" style="--i: 3;">
                                            <div>
                                                <p class="AEBIJa_ab-row__t">Egypt</p>
                                            </div><span class="AEBIJa_ab-row__end">emaarmisr.com<span class="AEBIJa_ab-vh">(opens in a new
                                                    tab)</span><span class="AEBIJa_ab-row__arrow AEBIJa_ab-row__arrow--ext" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M4 10L10 4M10 4H5M10 4V9" stroke="currentColor" stroke-width="1.4"
                                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg></span></span>
                                        </a><a href="https://ma.emaar.com/en/" class="AEBIJa_ab-row is-in is-done" target="_blank"
                                            rel="noopener noreferrer" data-testid="about-emaar-row-link" data-em-reveal="" style="--i: 4;">
                                            <div>
                                                <p class="AEBIJa_ab-row__t">Morocco</p>
                                            </div><span class="AEBIJa_ab-row__end">ma.emaar.com<span class="AEBIJa_ab-vh">(opens in a new
                                                    tab)</span><span class="AEBIJa_ab-row__arrow AEBIJa_ab-row__arrow--ext" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M4 10L10 4M10 4H5M10 4V9" stroke="currentColor" stroke-width="1.4"
                                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg></span></span>
                                        </a><a href="https://tr.emaar.com/" class="AEBIJa_ab-row is-in is-done" target="_blank"
                                            rel="noopener noreferrer" data-testid="about-emaar-row-link" data-em-reveal="" style="--i: 5;">
                                            <div>
                                                <p class="AEBIJa_ab-row__t">Turkey</p>
                                            </div><span class="AEBIJa_ab-row__end">tr.emaar.com<span class="AEBIJa_ab-vh">(opens in a new
                                                    tab)</span><span class="AEBIJa_ab-row__arrow AEBIJa_ab-row__arrow--ext" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M4 10L10 4M10 4H5M10 4V9" stroke="currentColor" stroke-width="1.4"
                                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg></span></span>
                                        </a><a href="https://www.beitmisk.com/" class="AEBIJa_ab-row is-in is-done" target="_blank"
                                            rel="noopener noreferrer" data-testid="about-emaar-row-link" data-em-reveal="" style="--i: 6;">
                                            <div>
                                                <p class="AEBIJa_ab-row__t">Lebanon</p>
                                            </div><span class="AEBIJa_ab-row__end">beitmisk.com<span class="AEBIJa_ab-vh">(opens in a new
                                                    tab)</span><span class="AEBIJa_ab-row__arrow AEBIJa_ab-row__arrow--ext" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M4 10L10 4M10 4H5M10 4V9" stroke="currentColor" stroke-width="1.4"
                                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg></span></span>
                                        </a></div>
                                </section>
                                <section data-testid="about-emaar-section" class="AEBIJa_ab-sec" id="leadership">
                                    <div class="AEBIJa_ab-sec__head is-in is-done" data-em-reveal="">
                                        <p class="AEBIJa_ab-label">04. Leadership</p>
                                        <h2 data-testid="about-emaar-section-heading" class="AEBIJa_ab-h2">WHO WE ARE</h2>
                                    </div>
                                    <div data-testid="about-emaar-rows" class="AEBIJa_ab-rows" data-em-stagger=""><a
                                            class="AEBIJa_ab-row is-in is-done" data-testid="about-emaar-row-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/about-emaar/board-of-directors" style="--i: 0;">
                                            <div>
                                                <div class="AEBIJa_ab-row__meta"><span class="AEBIJa_ab-row__tag">Nine directors</span></div>
                                                <p class="AEBIJa_ab-row__t">Emaar Properties Board Of Directors</p>
                                            </div><span class="AEBIJa_ab-row__end"><span class="AEBIJa_ab-row__arrow" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                                    </svg></span></span>
                                        </a><a class="AEBIJa_ab-row is-in is-done" data-testid="about-emaar-row-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/about-emaar/emaar-development-board-of-directors" style="--i: 1;">
                                            <div>
                                                <div class="AEBIJa_ab-row__meta"><span class="AEBIJa_ab-row__tag">Seven directors</span></div>
                                                <p class="AEBIJa_ab-row__t">Emaar Development Board Of Directors</p>
                                            </div><span class="AEBIJa_ab-row__end"><span class="AEBIJa_ab-row__arrow" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                                    </svg></span></span>
                                        </a><a class="AEBIJa_ab-row is-in is-done" data-testid="about-emaar-row-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/about-emaar/principal-officers" style="--i: 2;">
                                            <div>
                                                <div class="AEBIJa_ab-row__meta"><span class="AEBIJa_ab-row__tag">Nine entities</span></div>
                                                <p class="AEBIJa_ab-row__t">Emaar Principal Officers</p>
                                            </div><span class="AEBIJa_ab-row__end"><span class="AEBIJa_ab-row__arrow" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                                    </svg></span></span>
                                        </a><a class="AEBIJa_ab-row is-in is-done" data-testid="about-emaar-row-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/about-emaar/founders-message" style="--i: 3;">
                                            <div>
                                                <div class="AEBIJa_ab-row__meta"><span class="AEBIJa_ab-row__tag">In his own words</span></div>
                                                <p class="AEBIJa_ab-row__t">A Message From Emaar's Founder</p>
                                            </div><span class="AEBIJa_ab-row__end"><span class="AEBIJa_ab-row__arrow" aria-hidden="true"><svg
                                                        viewBox="0 0 14 12" fill="none">
                                                        <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                                    </svg></span></span>
                                        </a></div>
                                </section>
                                <section data-testid="about-emaar-section" class="AEBIJa_ab-sec" id="awards">
                                    <div class="AEBIJa_ab-sec__head is-in is-done" data-em-reveal="">
                                        <p class="AEBIJa_ab-label">05. Recognition</p>
                                        <h2 data-testid="about-emaar-section-heading" class="AEBIJa_ab-h2">FEATURED AWARDS</h2>
                                    </div>
                                    <dl data-testid="about-emaar-ledger" class="AEBIJa_ab-ledger" data-em-stagger="">
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 0;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">
                                                Sustainable Facility Management Organization of the Year</dt>
                                            <dd class="AEBIJa_ab-ledger__k">MENA Green Building Awards</dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 1;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">
                                                Certified Autism Center™ </dt>
                                            <dd class="AEBIJa_ab-ledger__k">Designation from IBCCES</dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 2;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">LEED
                                                Platinum Certification </dt>
                                            <dd class="AEBIJa_ab-ledger__k">Operations and Maintenance: Existing Buildings </dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 3;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">
                                                Developer of the Year </dt>
                                            <dd class="AEBIJa_ab-ledger__k">Arabian Business Achievement Awards</dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 4;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">
                                                KidZania- Best Edutainment Center </dt>
                                            <dd class="AEBIJa_ab-ledger__k">MENALAC</dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 5;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">Reel
                                                Cinemas - Best Cinema Experience</dt>
                                            <dd class="AEBIJa_ab-ledger__k">MENALAC</dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 6;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">
                                                Skyviews Observatory - Most Unique Visitor Attraction</dt>
                                            <dd class="AEBIJa_ab-ledger__k">MENALAC</dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 7;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">
                                                Address Grand Creek Harbour - Highly Commended “FM Mobilisation of the Year"</dt>
                                            <dd class="AEBIJa_ab-ledger__k">Facilities Management Awards, Middle East</dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 8;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">
                                                Dubai Hills Park - Sustainability Prize </dt>
                                            <dd class="AEBIJa_ab-ledger__k">Landscape Middle East Awards in Parks &amp; Recreation</dd>
                                        </div>
                                        <div data-testid="about-emaar-ledger-item" class="AEBIJa_ab-ledger__row is-in is-done"
                                            data-em-reveal="" style="--i: 9;">
                                            <dt class="AEBIJa_ab-ledger__v" style="font-size: clamp(17px, 1.5vw, 21px); line-height: 1.25;">ECM
                                                - Overall Winner Award</dt>
                                            <dd class="AEBIJa_ab-ledger__k">Gulf Real Estate Awards </dd>
                                        </div>
                                    </dl>
                                </section>
                                <section data-testid="about-emaar-section" class="AEBIJa_ab-sec" id="responsibility">
                                    <div class="AEBIJa_ab-sec__head is-in is-done" data-em-reveal="">
                                        <p class="AEBIJa_ab-label">06. Responsibility</p>
                                        <h2 data-testid="about-emaar-section-heading" class="AEBIJa_ab-h2">Governance, sustainability and
                                            Emaar Foundation.</h2>
                                    </div>
                                    <div data-testid="about-emaar-routes" class="AEBIJa_ab-routes" data-em-stagger=""><a
                                            class="AEBIJa_ab-route is-in is-done" data-testid="about-emaar-route-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/investor-relations" style="--i: 0;">
                                            <p class="AEBIJa_ab-route__k">Investor Relations</p>
                                            <p class="AEBIJa_ab-route__v">Emaar is a Public Joint Stock Company listed on the Dubai Financial
                                                Market. View Emaar’s stock market trends and related data.</p>
                                            <p class="AEBIJa_ab-route__m">LEARN MORE →</p>
                                        </a><a class="AEBIJa_ab-route is-in is-done" data-testid="about-emaar-route-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/emaar-sustainability" style="--i: 1;">
                                            <p class="AEBIJa_ab-route__k">Corporate Sustainability</p>
                                            <p class="AEBIJa_ab-route__v">We consider sustainability to be a fundamental aspect of our lives. It
                                                is an investment in the future for both society and ourselves.</p>
                                            <p class="AEBIJa_ab-route__m">LEARN MORE →</p>
                                        </a><a class="AEBIJa_ab-route is-in is-done" data-testid="about-emaar-route-link" data-em-reveal=""
                                            href="https://www.emaar.com/en/about-emaar/emaar-foundation" style="--i: 2;">
                                            <p class="AEBIJa_ab-route__k">Emaar Foundation</p>
                                            <p class="AEBIJa_ab-route__v">The Emaar Foundation, a part of Emaar Properties, focuses on driving
                                                and coordinating the group's corporate social responsibility efforts.
                                            </p>
                                            <p class="AEBIJa_ab-route__m">LEARN MORE →</p>
                                        </a></div>
                                </section>
                            </div>
                        </div>
                    </div>
                    <section data-testid="editorial-continue-band" aria-labelledby="editorial-continue"
                        class="border-t border-border-on-sand bg-ground-secondary pt-[var(--space-band)] pb-[calc(var(--space-band)*1.18)]">
                        <div class="mx-auto w-full max-w-em px-[var(--em-gutter)]">
                            <p id="editorial-continue"
                                class="m-0 font-ui text-[length:var(--text-label-md)] leading-[1.4] font-semibold tracking-[0.24em] uppercase text-ink-eyebrow-neutral">
                                Continue</p>
                            <div data-testid="editorial-continue-list"
                                class="mt-[clamp(26px,3vw,38px)] grid grid-cols-1 gap-0 border-t border-border-rule min-[860px]:grid-cols-2 min-[860px]:gap-x-[clamp(34px,4vw,70px)]">
                                <a class="group grid grid-cols-[1fr_auto] items-center gap-5 border-b border-border-rule py-[clamp(20px,2.2vw,26px)] text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary"
                                    data-testid="editorial-continue-link" href="https://www.emaar.com/en/investor-relations"><span
                                        class="min-w-0"><span class="block font-display text-[clamp(20px,2vw,27px)] leading-[1.2]">Investor
                                            relations</span><span
                                            class="mt-[7px] block max-w-[34em] text-[13.5px] leading-[1.5] text-ink-eyebrow-on-sand">Results,
                                            reports and share information for Emaar Properties PJSC.</span></span><span aria-hidden="true"
                                        class="size-9 grid flex-none place-items-center rounded-circle border border-border-control text-ink-primary transition-[transform,border-color,background-color] duration-mid ease-soft group-hover:border-border-strong group-focus-within:border-border-strong group-hover:translate-x-1 group-focus-within:translate-x-1 rtl:group-hover:-translate-x-1 rtl:group-focus-within:-translate-x-1"><svg
                                            viewBox="0 0 14 12" fill="none" aria-hidden="true" focusable="false"
                                            class="block size-[13px] rtl:-scale-x-100 ">
                                            <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                        </svg></span></a><a
                                    class="group grid grid-cols-[1fr_auto] items-center gap-5 border-b border-border-rule py-[clamp(20px,2.2vw,26px)] text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary"
                                    data-testid="editorial-continue-link" href="https://www.emaar.com/en/emaar-sustainability"><span
                                        class="min-w-0"><span
                                            class="block font-display text-[clamp(20px,2vw,27px)] leading-[1.2]">Sustainability</span><span
                                            class="mt-[7px] block max-w-[34em] text-[13.5px] leading-[1.5] text-ink-eyebrow-on-sand">How Emaar
                                            governs and reports on sustainability across its businesses.</span></span><span aria-hidden="true"
                                        class="size-9 grid flex-none place-items-center rounded-circle border border-border-control text-ink-primary transition-[transform,border-color,background-color] duration-mid ease-soft group-hover:border-border-strong group-focus-within:border-border-strong group-hover:translate-x-1 group-focus-within:translate-x-1 rtl:group-hover:-translate-x-1 rtl:group-focus-within:-translate-x-1"><svg
                                            viewBox="0 0 14 12" fill="none" aria-hidden="true" focusable="false"
                                            class="block size-[13px] rtl:-scale-x-100 ">
                                            <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                        </svg></span></a><a
                                    class="group grid grid-cols-[1fr_auto] items-center gap-5 border-b border-border-rule py-[clamp(20px,2.2vw,26px)] text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary"
                                    data-testid="editorial-continue-link" href="https://www.emaar.com/en/press-release-listing"><span
                                        class="min-w-0"><span class="block font-display text-[clamp(20px,2vw,27px)] leading-[1.2]">Latest
                                            press releases</span><span
                                            class="mt-[7px] block max-w-[34em] text-[13.5px] leading-[1.5] text-ink-eyebrow-on-sand">Corporate
                                            announcements, results and project news.</span></span><span aria-hidden="true"
                                        class="size-9 grid flex-none place-items-center rounded-circle border border-border-control text-ink-primary transition-[transform,border-color,background-color] duration-mid ease-soft group-hover:border-border-strong group-focus-within:border-border-strong group-hover:translate-x-1 group-focus-within:translate-x-1 rtl:group-hover:-translate-x-1 rtl:group-focus-within:-translate-x-1"><svg
                                            viewBox="0 0 14 12" fill="none" aria-hidden="true" focusable="false"
                                            class="block size-[13px] rtl:-scale-x-100 ">
                                            <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                        </svg></span></a><a
                                    class="group grid grid-cols-[1fr_auto] items-center gap-5 border-b border-border-rule py-[clamp(20px,2.2vw,26px)] text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary"
                                    data-testid="editorial-continue-link" href="https://www.emaar.com/en/careers"><span
                                        class="min-w-0"><span
                                            class="block font-display text-[clamp(20px,2vw,27px)] leading-[1.2]">Careers</span><span
                                            class="mt-[7px] block max-w-[34em] text-[13.5px] leading-[1.5] text-ink-eyebrow-on-sand">Be part of
                                            what we build next.</span></span><span aria-hidden="true"
                                        class="size-9 grid flex-none place-items-center rounded-circle border border-border-control text-ink-primary transition-[transform,border-color,background-color] duration-mid ease-soft group-hover:border-border-strong group-focus-within:border-border-strong group-hover:translate-x-1 group-focus-within:translate-x-1 rtl:group-hover:-translate-x-1 rtl:group-focus-within:-translate-x-1"><svg
                                            viewBox="0 0 14 12" fill="none" aria-hidden="true" focusable="false"
                                            class="block size-[13px] rtl:-scale-x-100 ">
                                            <path d="M1 6h11M8 2l4 4-4 4" stroke="currentColor" stroke-width="1.4"></path>
                                        </svg></span></a>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
</section>
@endsection