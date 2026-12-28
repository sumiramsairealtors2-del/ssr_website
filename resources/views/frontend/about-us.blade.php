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
                            <p
                                class="m-0 whitespace-nowrap font-body text-[12.5px] text-[rgba(var(--em-rgb-on-inverse),0.55)]">
                                14 newly
                                launched · 63 with units available</p>
                        </div>
                        <div data-testid="site-header-mega-columns" class="flex flex-nowrap gap-[clamp(30px,4vw,84px)]">
                            <div data-testid="site-header-mega-column"
                                class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i: 0;">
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
                                        href="https://www.emaar.com/en/latest-launches"><span>All latest
                                            launches</span><span
                                            class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">68
                                            releases</span></a></div>
                            </div>
                            <div data-testid="site-header-mega-column"
                                class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i: 1;">
                                <p
                                    class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                    Most availability</p>
                                <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                        data-testid="site-header-mega-link"
                                        class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                        href="https://www.emaar.com/en/properties/terra-woods-at-expo-living"><span>Terra
                                            Woods at Expo Living
                                            by Emaar</span><span
                                            class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">31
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
                                class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i: 2;">
                                <p
                                    class="font-nav font-semibold uppercase mt-0 mb-[calc(var(--mega-rem)*1.25)] text-[9.5px] tracking-[0.26em] text-ink-eyebrow-neutral-on-inverse">
                                    By community</p>
                                <div class="flex flex-col items-start gap-[calc(var(--mega-rem)*0.9375)]"><a
                                        data-testid="site-header-mega-link"
                                        class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                        href="https://www.emaar.com/en/our-communities/dubai-creek-harbour"><span>Dubai
                                            Creek
                                            Harbour</span><span
                                            class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">18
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
                                        href="https://www.emaar.com/en/our-communities/rashid-yachts-marina"><span>Rashid
                                            Yachts &amp;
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
                                style="--i: 3;">
                                <div class="relative aspect-[16/10] overflow-hidden bg-[#26241f]"><img alt="Valia"
                                        loading="lazy" decoding="async" data-nimg="fill"
                                        class="mIo1JG_featureImage object-cover" sizes="360px"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_launches_valia_54abb0670e.webp&amp;w=2560&amp;q=75 2560w"
                                        src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/mega_launches_valia_54abb0670e.avif"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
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
                <div data-testid="site-header-mega-panel" role="region" aria-label="Communities"
                    data-mega-panel="communities" hidden=""
                    class="mIo1JG_panel pointer-events-auto absolute start-0 end-0 top-[var(--em-header-height)] border-b border-[rgba(var(--em-rgb-sand),0.18)] bg-[rgba(16,15,13,0.93)] text-ink-on-inverse shadow-modal backdrop-blur-[28px] backdrop-saturate-[1.25]">
                    <div
                        class="mx-auto max-w-[calc(var(--mega-rem)*93.75)] px-[clamp(20px,4vw,64px)] pt-[clamp(34px,3.6vw,50px)] pb-[clamp(40px,4.2vw,58px)]">
                        <div class="mb-[clamp(24px,2.6vw,34px)] flex items-baseline gap-[calc(var(--mega-rem)*1.25)]">
                            <p
                                class="font-nav font-semibold uppercase m-0 whitespace-nowrap text-[10px] tracking-[0.3em] text-ink-eyebrow-neutral-on-inverse">
                                Communities</p><span class="h-px flex-1 bg-[rgba(var(--em-rgb-on-inverse),0.16)]"
                                aria-hidden="true"></span>
                            <p
                                class="m-0 whitespace-nowrap font-body text-[12.5px] text-[rgba(var(--em-rgb-on-inverse),0.55)]">
                                Ten
                                communities across the UAE</p>
                        </div>
                        <div data-testid="site-header-mega-columns" class="flex flex-nowrap gap-[clamp(30px,4vw,84px)]">
                            <div data-testid="site-header-mega-column"
                                class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i: 0;">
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
                                        href="https://www.emaar.com/en/our-communities/dubai-creek-harbour"><span>Dubai
                                            Creek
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
                                class="mIo1JG_item min-w-[calc(var(--mega-rem)*11.25)] shrink" style="--i: 1;">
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
                                        href="https://www.emaar.com/en/our-communities/the-oasis"><span>The
                                            Oasis</span><span
                                            class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">9
                                            collections</span></a><a data-testid="site-header-mega-link"
                                        class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                        href="https://www.emaar.com/en/our-communities/the-valley"><span>The
                                            Valley</span><span
                                            class="whitespace-nowrap text-[11px] text-[rgba(var(--em-rgb-sand),0.5)]">24
                                            collections</span></a><a data-testid="site-header-mega-link"
                                        class="mIo1JG_megaLink flex flex-col items-start gap-[calc(var(--mega-rem)*0.25)] p-0 bg-transparent font-body text-[15.5px] leading-[1.2] text-ink-on-inverse text-start no-underline cursor-pointer"
                                        href="https://www.emaar.com/en/our-communities/rashid-yachts-marina"><span>Rashid
                                            Yachts &amp;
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
                                style="--i: 2;">
                                <div class="relative aspect-[16/10] overflow-hidden bg-[#26241f]"><img alt="The Oasis"
                                        loading="lazy" decoding="async" data-nimg="fill"
                                        class="mIo1JG_featureImage object-cover" sizes="360px"
                                        srcset="/_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2Fmega_places_oasis_d99e005623.webp&amp;w=2560&amp;q=75 2560w"
                                        src="./About Us _ Award Winning Property Developer _ Emaar Properties_files/mega_places_oasis_d99e005623.jpeg"
                                        style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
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
                class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0">
                <div data-testid="about-emaar-layout" data-register="editorial" class="bg-ground">
                    <div data-testid="about-emaar-root" class="AEBIJa_ab">
                        <div data-testid="about-emaar-masthead" class="AEBIJa_ab-mast"
                            style="margin-top: calc(var(--em-header-clearance) * -1);">
                            <div class="AEBIJa_ab-wrap">
                                <div class="AEBIJa_ab-mast__crumb">
                                    <nav data-testid="about-emaar-breadcrumb" class="AEBIJa_em-crumb"
                                        aria-label="Breadcrumb"><a data-testid="about-emaar-breadcrumb-link"
                                            href="{{ route('home') }}">Home</a><span class="AEBIJa_em-crumb__sep"
                                            aria-hidden="true">/</span><span aria-current="page">About
                                            Sumiramsairealtors</span><span class="AEBIJa_em-crumb__sep"
                                            aria-hidden="true">/</span><span aria-current="page">Overview</span></nav>
                                </div>
                                <div class="AEBIJa_ab-mast__grid AEBIJa_ab-mast__grid--solo">
                                    <div class="AEBIJa_ab-mast__body">
                                        <h1 data-testid="about-emaar-masthead-title" class="AEBIJa_ab-h1 ab-in-1">About
                                            Sumiram Sai Realtors(SSR)</h1>
                                        <div data-testid="about-emaar-masthead-intro" class="AEBIJa_ab-mast__cols ab-in-2">
                                            <p data-testid="about-emaar-masthead-lede" class="AEBIJa_ab-lede">With over 16+
                                                years of hands-on experience, Founder Mr Lokesh Sharma established a real
                                                estate company in Noida that investors can trust and start their investment
                                                journey seamlessly with an informed decision.Our work is rooted in three
                                                things: honest advice, deep local knowledge, and a genuine interest in your
                                                goals.

                                                Whether you are buying your first home, looking for a commercial space, or
                                                planning a long-term investment, we are here to guide you every step of the
                                                way.</p>
                                            <p data-testid="about-emaar-masthead-note" class="AEBIJa_ab-mast__note">From our
                                                modest inception in 2021 to the resplendent present, we've ascended to
                                                remarkable heights, clinching the esteemed Estate Avenue Award for our
                                                unparalleled excellence in Dealer and Consulting practices. With unwavering
                                                partnerships forged with premier developers in Noida and Delhi, specializing
                                                in unrivaled commercial ventures and opulent residences, our triumph lies in
                                                nurturing enduring connections.</p>
                                        </div>
                                        <div data-testid="about-emaar-masthead-actions"
                                            class="AEBIJa_ab-mast__acts ab-in-4"><a
                                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover"
                                                data-testid="about-emaar-masthead-action" style="color:white;"
                                                href="{{ route('projects') }}">Investor relations</a><a
                                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash"
                                                data-testid="about-emaar-masthead-action"
                                                href="{{ route('contact-us') }}">Contact us</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div data-testid="about-emaar-spine" class="AEBIJa_ab-wrap">
                            <div class="AEBIJa_ab-spine AEBIJa_ab-band">
                                <nav data-testid="about-emaar-index" class="AEBIJa_ab-index" data-ab-index=""
                                    aria-label="On this page">
                                    <div class="AEBIJa_ab-index__list"><a data-testid="about-emaar-index-link"
                                            class="AEBIJa_ab-index__link" href="http://127.0.0.1:8000/about-us#founder"
                                            aria-current="true"><span class="AEBIJa_ab-index__n">01</span><span
                                                class="AEBIJa_ab-index__t">The founder</span></a><a
                                            data-testid="about-emaar-index-link" class="AEBIJa_ab-index__link"
                                            href="http://127.0.0.1:8000/about-us#record"><span
                                                class="AEBIJa_ab-index__n">02</span><span class="AEBIJa_ab-index__t">Our
                                                track record</span></a><a data-testid="about-emaar-index-link"
                                            class="AEBIJa_ab-index__link"
                                            href="http://127.0.0.1:8000/about-us#international"></a></div>
                                </nav>
                                <div data-testid="about-emaar-spine-body" class="AEBIJa_ab-spine__body">
                                    <section data-testid="about-emaar-section" class="AEBIJa_ab-sec AEBIJa_ab-sec--open"
                                        id="founder">
                                        <div class="AEBIJa_ab-sec__head is-in is-done" data-em-reveal="">
                                            <p class="AEBIJa_ab-label">01. The founder</p>
                                        </div>

                                        <div class="AEBIJa_ab-founders">

                                            <!-- FOUNDER 1 -->
                                            <div class="AEBIJa_ab-founder">
                                                <div class="AEBIJa_ab-founder__image">
                                                    <img src="{{ asset('assets/frontend/images/lokesh.jpeg') }}"
                                                        alt="Founder">
                                                </div>

                                                <div class="AEBIJa_ab-founder__content">
                                                    <h3>Lokesh Sharma</h3>
                                                    <p class="designation">Founder, Sumiramsairealtors</p>

                                                    <p>
                                                        Welcome to the inspiring journey of Mr. Lokesh Sharma, the visionary
                                                        founder of Sumiram Sai Realtors (SSR). Born in the culturally rich
                                                        state of Rajasthan, Lokesh embarked on his professional odyssey in
                                                        2009, venturing into the dynamic world of real estate.
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- FOUNDER 2 -->
                                            <div class="AEBIJa_ab-founder">
                                                <div class="AEBIJa_ab-founder__image">
                                                    <img src="{{ asset('assets/frontend/images/kripa.webp') }}"
                                                        alt="Co-Founder">
                                                </div>

                                                <div class="AEBIJa_ab-founder__content">
                                                    <h3>Mrs. Kripa Joshi</h3>
                                                    <p class="designation">Co-Founder Sumiramsairealtors</p>

                                                    <p>
                                                        Born in the picturesque state of Uttarakhand, Mrs. Kripa Joshi is a
                                                        dynamic individual with a passion for excellence. Armed with a
                                                        Bachelor s degree in Computer Applications (BCA), she embarked on
                                                        her professional journey with a solid foundation in IT.
                                                    </p>
                                                </div>
                                            </div>

                                        </div>

                                    </section>
                                    <section data-testid="about-emaar-section" class="AEBIJa_ab-sec" id="record">
                                        <div class="AEBIJa_ab-sec__head is-in is-done" data-em-reveal="">
                                            <p class="AEBIJa_ab-label">02. Our track record</p>
                                            <h2 data-testid="about-emaar-section-heading" class="AEBIJa_ab-h2">Built,
                                                delivered, and still
                                                standing.</h2>
                                        </div>
                                        <dl data-testid="about-emaar-ledger" class="AEBIJa_ab-ledger" data-em-stagger="">
                                            <div data-testid="about-emaar-ledger-item"
                                                class="AEBIJa_ab-ledger__row is-in is-done" data-em-reveal=""
                                                style="--i: 0;">
                                                <dt class="AEBIJa_ab-ledger__v">98
                                                    <span aria-hidden="true">%</span>
                                                </dt>
                                                <dd class="AEBIJa_ab-ledger__k"><b>Client Satisfaction Rate,</b> <span
                                                        class="AEBIJa_ab-ledger__src"></span>We maintain this by ensuring
                                                    transparency and professional conduct in every aspect.</span></dd>
                                            </div>
                                            <div data-testid="about-emaar-ledger-item"
                                                class="AEBIJa_ab-ledger__row is-in is-done" data-em-reveal=""
                                                style="--i: 1;">
                                                <dt class="AEBIJa_ab-ledger__v">360 Degree</dt>
                                                <dd class="AEBIJa_ab-ledger__k"><b>Real Estate Solutions,</b><span
                                                        class="AEBIJa_ab-ledger__src">Simplifying property journeys with
                                                        expert guidance and trusted investments.</span></dd>
                                            </div>
                                            <div data-testid="about-emaar-ledger-item"
                                                class="AEBIJa_ab-ledger__row is-in is-done" data-em-reveal=""
                                                style="--i: 2;">
                                                <dt class="AEBIJa_ab-ledger__v">15 +</dt>
                                                <dd class="AEBIJa_ab-ledger__k"><b>Completed Projects,</b><span
                                                        class="AEBIJa_ab-ledger__src"> We maintain this by ensuring
                                                        transparency and professional conduct in every aspect. </span></dd>
                                            </div>


                                        </dl>
                                        <!-- <p class="AEBIJa_ab-fine" id="nav-note" style="margin-top: 22px;">*As of September 2026, based on asset
                                                            valuations conducted by an independent third-party valuer.</p> -->
                                        <div data-testid="about-emaar-split"
                                            class="AEBIJa_ab-split AEBIJa_ab-band--sm is-in is-done" data-em-reveal=""
                                            style="padding-bottom: 0px;">
                                            <div class="AEBIJa_ab-split__media">
                                                <div class="AEBIJa_ab-split__shot is-in is-done" data-em-reveal="media"><img
                                                        src="{{ asset('assets/frontend/images/stamp.png') }}" alt="stamp"
                                                        loading="lazy" width="1600" height="1067" decoding="async"
                                                        style="color: transparent;"></div>
                                                <p class="AEBIJa_ab-split__cap">Years Experience in Real Esatate Of Trusted
                                                    Real Estate Expertise</p>
                                            </div>
                                            <div class="AEBIJa_ab-split__b">
                                                <h3 class="AEBIJa_ab-h3">Our Mission</h3>
                                                <div class="AEBIJa_ab-prose">
                                                    <p><strong>Our Mission</strong> is to simplify real estate<strong>
                                                            journeys by providing expert guidance,</strong>
                                                        transparent services, and secure opportunities that create lasting
                                                        value.</p>
                                                </div>

                                            </div>
                                        </div>
                                    </section>


                                </div>
                            </div>
                        </div>
                        @php
                            $points = [
                                'Strong Community Focus' => 'We handpick properties inside integrated townships and thriving commercial hubs across Noida NCR, Dholera SIR, and Jim Corbett. Every project is vetted for social infrastructure and highway connectivity so your investment grows in a future-ready neighborhood.',
                                'Transparent Processes' => 'From site visit to registry, we ensure complete legal and financial clarity with zero hidden charges. Every property undergoes strict RERA verification, title checks, and upfront statutory cost breakdowns for 100% peace of mind.',
                                'Lasting Value' => 'We look past short-term market hype to identify assets backed by strong infrastructure catalysts and high rental yield potential. By evaluating circle rates and builder track records, we help you secure properties built for steady appreciation.',
                                'Personalized Guidance' => 'Instead of pushing generic inventory, a dedicated advisor shortlists options tailored to your exact budget and investment goals. We support you end-to-end—from Noida commercial spaces to Dholera and Jim Corbett plots—through negotiation, financing, and possession.',
                            ];
                        @endphp

                        <section class="wsr" aria-labelledby="wsr-title">
                            <div class="wsr-wrap">

                                <header class="wsr-head">
                                    <div>
                                        <p class="wsr-kicker">Why Choose Sumiram Sai Realtors</p>
                                        <h2 id="wsr-title">We Are RERA-Verified Property Advisors in Noida</h2>
                                    </div>
                                    <div>
                                        <p>We combine tailored strategies, deep expertise, and trusted partnerships to
                                            deliver lasting results, ensuring every client feels confident, supported, and
                                            valued throughout the journey.</p>
                                        <a class="wsr-btn" href="{{ url('/projects') }}">Explore More →</a>
                                    </div>
                                </header>

                                <div class="wsr-body">
                                    <img class="wsr-photo" src="{{ asset('assets/frontend/images/ab19.webp') }}"
                                        alt="Sumiram Sai Realtors" loading="lazy">

                                    <div>
                                        @foreach ($points as $title => $text)
                                            <details name="wsr" @if ($loop->first) open @endif>
                                                <summary>{{ $loop->iteration }}. {{ $title }}</summary>
                                                <p>{{ $text }}</p>
                                            </details>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                        </section>
                        @php
                            // [photo, saal, heading, description] — photos public/image/milestones/ mein rakhein
                            $milestones = [
                                ['0.webp', '2021', 'Foundation', 'Established Sumiram Sai Realtors with a vision to redefine real estate through trust, innovation, and long-term value creation.'],
                                ['1.webp', '2023', 'First Milestone Projects', '50 Million+ Sq. Ft. Sold & Counting! Massive Milestone in The Future of Real Estate'],
                                ['3.webp', '2024', 'Expanding Horizons', 'Entered new markets and diversified into large-scale urban developments, setting new standards in property investment.'],
                                ['2.webp', '2025', 'Beyond the Boundaries', 'Honored on the international stage, we continue to craft a legacy where excellence knows no boundaries.'],
                                ['2026.webp', '2026', 'The Next Chapter', 'In 2026, we aim to serve more buyers and investors with the same focus on trust, verification and long-term value.'],
                                ['sv12.webp', 'Upcoming', 'Grow Up', 'Continuing strong growth momentum in the digital transformation period to catch up with potential markets'],
                            ];
                        @endphp

                        <section class="mls" aria-labelledby="mls-title">
                            <p class="mls-kicker">Our Journeys</p>
                            <h2 id="mls-title">16+ Years of Trust, Expertise & Real Estate Excellence</h2>

                            <div class="mls-track" tabindex="0">
                                @foreach ($milestones as [$photo, $year, $title, $text])
                                    <article class="mls-card">
                                        <img src="{{ asset('assets/frontend/images/' . $photo) }}" alt="{{ $title }}"
                                            width="190" height="190" loading="lazy">

                                        <p class="mls-year">{{ $year }}</p>
                                        <h3>{{ $title }}</h3>
                                        <p>{{ $text }}</p>
                                    </article>
                                @endforeach
                            </div>

                            <div class="mls-nav">
                                <button type="button" data-dir="-1" aria-label="Previous milestone">←</button>
                                <button type="button" data-dir="1" aria-label="Next milestone">→</button>
                            </div>
                        </section>
                        @php
                            $logos = ['1.png', '2.png', '3.png', '4.png', '5.png'];
                        @endphp

                        <section class="brd" aria-labelledby="brd-title">
                            <div class="brd-wrap">
                                <p class="brd-title" id="brd-title">
                                    We’re Proud To Partner<br>With Best-In-Class Clients
                                </p>

                                <div class="brd-view">
                                    <div class="brd-track">

                                        @foreach ([false, true] as $copy)
                                            <div class="brd-group" @if ($copy) aria-hidden="true" @endif>

                                                @foreach ([...$logos, ...$logos] as $logo)
                                                    <div class="brd-card">
                                                        <img src="{{ asset('assets/frontend/images/' . $logo) }}"
                                                            alt="{{ $copy ? '' : 'Brand partner logo' }}" loading="lazy">
                                                    </div>
                                                @endforeach

                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </section>
@endsection