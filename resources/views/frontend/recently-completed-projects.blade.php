@extends('layouts.frontend')

@section('title', 'our-communities')
@section('content')
<section class="our-communities">
    <div class="container">
        <main data-testid="site-chrome-main" id="main-content"
            class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0">
            <div data-testid="recently-completed-projects-page"
                class="bg-ground font-body text-ink-primary -mt-[var(--em-header-clearance)] pt-[var(--em-header-clearance)] text-[15px] leading-[1.5]">
                <nav data-testid="recently-completed-projects-breadcrumb" aria-label="Breadcrumb"
                    class="em-in-1 mx-auto w-full max-w-em px-[var(--em-gutter)]">
                    <ol
                        class="m-0 flex list-none flex-wrap items-center gap-x-2.5 gap-y-1 p-0 font-nav text-label font-semibold uppercase tracking-[0.18em] text-ink-muted">
                        <li class="flex items-center gap-2.5"><svg viewBox="0 0 16 16"
                                class="size-3 flex-none rtl:-scale-x-100" aria-hidden="true" focusable="false" fill="none"
                                stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 3.5 5.5 8l4.5 4.5"></path>
                            </svg><a data-testid="recently-completed-projects-breadcrumb-link"
                                class="inline-flex min-h-[var(--em-control-min)] items-center transition-colors duration-base hover:text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary"
                                href="https://www.emaar.com/">Home</a><span aria-hidden="true"
                                class="text-ink-nontext">/</span></li>
                        <li class="flex items-center gap-2.5"><span aria-current="page" class="text-ink-primary">Recently
                                Completed Projects</span></li>
                    </ol>
                </nav>
                <section data-testid="recently-completed-projects-hero" class="NZZ9rq_hero">
                    <div class="NZZ9rq_media"><img alt="" fetchpriority="high" decoding="async" data-nimg="fill"
                            class="object-cover" sizes="(max-width: 1023px) 250vw, 100vw"
                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=640&amp;q=60 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=750&amp;q=60 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=828&amp;q=60 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=1080&amp;q=60 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=1200&amp;q=60 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=1600&amp;q=60 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=2560&amp;q=60 2560w"
                            src="./Recently Completed Projects _ Emaar Properties_files/236300_featured_Image_Landscape_d501911cd3_prod.avif"
                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                        <div class="NZZ9rq_veil" aria-hidden="true"></div>
                    </div>
                    <div class="NZZ9rq_in">
                        <div class="NZZ9rq_foot">
                            <h1 data-testid="recently-completed-projects-title" class="NZZ9rq_h1 em-in-3">Recently Completed
                                Projects</h1>
                        </div>
                    </div>
                </section>
                <div data-testid="recently-completed-projects-mast" class="mx-auto w-full max-w-em px-[var(--em-gutter)]">
                    <p class="m-0 mt-0 mb-5 flex items-baseline gap-[22px]"><span
                            class="min-w-0 shrink font-nav text-label font-semibold uppercase tracking-[0.26em] text-ink-eyebrow-neutral">Recently
                            completed projects</span><span class="h-px flex-1 bg-border-rule" aria-hidden="true"></span></p>
                    <div
                        class="mt-[clamp(18px,2.6vh,26px)] grid grid-cols-1 items-start gap-[clamp(20px,3vw,56px)] min-[900px]:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)]">
                        <div data-em-reveal="" class="is-in is-done">
                            <div data-testid="recently-completed-projects-lede" class="NZZ9rq_lede " data-ll-lede="">
                                <div data-testid="folding-lede-body" class="NZZ9rq_body" id="_r_d_">
                                    <p>Recently completed projects by Emaar which are ready for handover reflect our
                                        commitment to delivering world-class developments that redefine modern living. From
                                        vibrant waterfront destinations to premium urban communities, each project is
                                        crafted with exceptional design, quality, and attention to detail, offering
                                        residents and investors a seamless blend of lifestyle, connectivity, and long-term
                                        value.</p>
                                </div><button data-testid="folding-lede-toggle" type="button" class="NZZ9rq_more" hidden=""
                                    aria-expanded="false" aria-controls="_r_d_" data-ll-lede-toggle=""><span
                                        class="NZZ9rq_moreL">Read more</span><svg class="NZZ9rq_cav" viewBox="0 0 10 6"
                                        aria-hidden="true">
                                        <path d="M1 1l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.3"></path>
                                    </svg></button>
                            </div>
                        </div>
                        <div>
                            <nav data-testid="recently-completed-projects-rail" aria-label="Delivered projects by area"
                                class="grid gap-0 is-in is-done" data-em-reveal="" data-em-stagger="">
                                <p aria-hidden="true"
                                    class="m-0 hidden grid-cols-[56px_minmax(0,1fr)_minmax(0,1fr)_16px] gap-[14px] border-b border-border-rule pb-2.5 font-nav text-[10px] font-semibold uppercase tracking-[0.2em] text-ink-eyebrow lg:grid"
                                    style="--i: 0;"><span class="col-start-2">Areas</span><span
                                        class="col-start-3 text-end">Properties</span></p><a
                                    data-testid="recently-completed-projects-rail-link"
                                    href="https://www.emaar.com/en/recently-completed-projects#delivered-address-villas-hillcrest"
                                    class="group grid min-h-16 grid-cols-[56px_minmax(0,1fr)_16px] items-center gap-x-[14px] gap-y-0.5 border-b border-border-faint py-3 text-ink-body transition-colors duration-base hover:text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary lg:grid-cols-[56px_minmax(0,1fr)_minmax(0,1fr)_16px]"
                                    style="--i: 1;"><span
                                        class="relative col-start-1 row-span-2 aspect-square self-stretch overflow-hidden rounded-em bg-[var(--em-well)]"><img
                                            alt="" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover transition-transform duration-image ease-[var(--em-ease-image)] group-hover:scale-[1.06] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                            sizes="56px"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Recently Completed Projects _ Emaar Properties_files/236300_featured_Image_Landscape_d501911cd3_prod(1).avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></span><span
                                        class="col-start-2 row-start-1 font-nav text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-eyebrow-neutral lg:row-span-2 lg:row-start-1 lg:self-center lg:text-[10.5px]">Dubai
                                        Hills Estate</span><span
                                        class="col-start-2 row-start-2 text-[16px] leading-[1.3] lg:col-start-3 lg:row-span-2 lg:row-start-1 lg:self-center lg:text-end lg:text-[15px]">Address
                                        Villas Hillcrest</span><span aria-hidden="true"
                                        class="col-start-3 row-span-2 row-start-1 justify-self-end self-center text-ink-muted transition-[transform,color] duration-base ease-[var(--em-ease-soft)] group-hover:translate-x-1 group-hover:text-ink-primary motion-reduce:transition-none motion-reduce:group-hover:translate-x-0 rtl:-scale-x-100 lg:col-start-4"><svg
                                            viewBox="0 0 16 16" class="block size-4" fill="none" stroke="currentColor"
                                            stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 8h10M9 4l4 4-4 4"></path>
                                        </svg></span></a><a data-testid="recently-completed-projects-rail-link"
                                    href="https://www.emaar.com/en/recently-completed-projects#delivered-vida-dubai-mall"
                                    class="group grid min-h-16 grid-cols-[56px_minmax(0,1fr)_16px] items-center gap-x-[14px] gap-y-0.5 border-b border-border-faint py-3 text-ink-body transition-colors duration-base hover:text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary lg:grid-cols-[56px_minmax(0,1fr)_minmax(0,1fr)_16px]"
                                    style="--i: 2;"><span
                                        class="relative col-start-1 row-span-2 aspect-square self-stretch overflow-hidden rounded-em bg-[var(--em-well)]"><img
                                            alt="" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover transition-transform duration-image ease-[var(--em-ease-image)] group-hover:scale-[1.06] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                            sizes="56px"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Recently Completed Projects _ Emaar Properties_files/57356_featured_Image_Landscape_eca8ac2415_prod.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></span><span
                                        class="col-start-2 row-start-1 font-nav text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-eyebrow-neutral lg:row-span-2 lg:row-start-1 lg:self-center lg:text-[10.5px]">Downtown
                                        Dubai</span><span
                                        class="col-start-2 row-start-2 text-[16px] leading-[1.3] lg:col-start-3 lg:row-span-2 lg:row-start-1 lg:self-center lg:text-end lg:text-[15px]">Vida
                                        Residences Dubai Mall</span><span aria-hidden="true"
                                        class="col-start-3 row-span-2 row-start-1 justify-self-end self-center text-ink-muted transition-[transform,color] duration-base ease-[var(--em-ease-soft)] group-hover:translate-x-1 group-hover:text-ink-primary motion-reduce:transition-none motion-reduce:group-hover:translate-x-0 rtl:-scale-x-100 lg:col-start-4"><svg
                                            viewBox="0 0 16 16" class="block size-4" fill="none" stroke="currentColor"
                                            stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 8h10M9 4l4 4-4 4"></path>
                                        </svg></span></a><a data-testid="recently-completed-projects-rail-link"
                                    href="https://www.emaar.com/en/recently-completed-projects#delivered-creek-crescent"
                                    class="group grid min-h-16 grid-cols-[56px_minmax(0,1fr)_16px] items-center gap-x-[14px] gap-y-0.5 border-b border-border-faint py-3 text-ink-body transition-colors duration-base hover:text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary lg:grid-cols-[56px_minmax(0,1fr)_minmax(0,1fr)_16px]"
                                    style="--i: 3;"><span
                                        class="relative col-start-1 row-span-2 aspect-square self-stretch overflow-hidden rounded-em bg-[var(--em-well)]"><img
                                            alt="" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover transition-transform duration-image ease-[var(--em-ease-image)] group-hover:scale-[1.06] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                            sizes="56px"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=2560&amp;q=75 2560w"
                                            src="./Recently Completed Projects _ Emaar Properties_files/197738_featured_Image_Landscape_d65445dc41_prod.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></span><span
                                        class="col-start-2 row-start-1 font-nav text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-eyebrow-neutral lg:row-span-2 lg:row-start-1 lg:self-center lg:text-[10.5px]">Dubai
                                        Creek Harbour</span><span
                                        class="col-start-2 row-start-2 text-[16px] leading-[1.3] lg:col-start-3 lg:row-span-2 lg:row-start-1 lg:self-center lg:text-end lg:text-[15px]">Creek
                                        Crescent</span><span aria-hidden="true"
                                        class="col-start-3 row-span-2 row-start-1 justify-self-end self-center text-ink-muted transition-[transform,color] duration-base ease-[var(--em-ease-soft)] group-hover:translate-x-1 group-hover:text-ink-primary motion-reduce:transition-none motion-reduce:group-hover:translate-x-0 rtl:-scale-x-100 lg:col-start-4"><svg
                                            viewBox="0 0 16 16" class="block size-4" fill="none" stroke="currentColor"
                                            stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 8h10M9 4l4 4-4 4"></path>
                                        </svg></span></a><a data-testid="recently-completed-projects-rail-link"
                                    href="https://www.emaar.com/en/recently-completed-projects#delivered-seagate"
                                    class="group grid min-h-16 grid-cols-[56px_minmax(0,1fr)_16px] items-center gap-x-[14px] gap-y-0.5 border-b border-border-faint py-3 text-ink-body transition-colors duration-base hover:text-ink-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary lg:grid-cols-[56px_minmax(0,1fr)_minmax(0,1fr)_16px]"
                                    style="--i: 4;"><span
                                        class="relative col-start-1 row-span-2 aspect-square self-stretch overflow-hidden rounded-em bg-[var(--em-well)]"><img
                                            alt="" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover transition-transform duration-image ease-[var(--em-ease-image)] group-hover:scale-[1.06] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                            sizes="56px"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=16&amp;q=75 16w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=32&amp;q=75 32w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=48&amp;q=75 48w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=64&amp;q=75 64w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=96&amp;q=75 96w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=128&amp;q=75 128w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=256&amp;q=75 256w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=2560&amp;q=75 2560w"
                                            src="./Recently Completed Projects _ Emaar Properties_files/1670_featured_Image_Landscape_212c60fea9_prod.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"></span><span
                                        class="col-start-2 row-start-1 font-nav text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-eyebrow-neutral lg:row-span-2 lg:row-start-1 lg:self-center lg:text-[10.5px]">Rashid
                                        Yachts &amp; Marina</span><span
                                        class="col-start-2 row-start-2 text-[16px] leading-[1.3] lg:col-start-3 lg:row-span-2 lg:row-start-1 lg:self-center lg:text-end lg:text-[15px]">Seagate</span><span
                                        aria-hidden="true"
                                        class="col-start-3 row-span-2 row-start-1 justify-self-end self-center text-ink-muted transition-[transform,color] duration-base ease-[var(--em-ease-soft)] group-hover:translate-x-1 group-hover:text-ink-primary motion-reduce:transition-none motion-reduce:group-hover:translate-x-0 rtl:-scale-x-100 lg:col-start-4"><svg
                                            viewBox="0 0 16 16" class="block size-4" fill="none" stroke="currentColor"
                                            stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 8h10M9 4l4 4-4 4"></path>
                                        </svg></span></a>
                            </nav>
                        </div>
                    </div>
                </div>
                <div data-testid="recently-completed-projects-list"
                    class="mx-auto mt-[var(--space-band)] w-full max-w-em px-[var(--em-gutter)]">
                    <section data-testid="recently-completed-projects-item" id="delivered-address-villas-hillcrest"
                        aria-labelledby="delivered-address-villas-hillcrest-h"
                        class="scroll-mt-[calc(var(--em-header-clearance)+12px)] [&amp;+&amp;]:mt-[clamp(56px,8vw,110px)]">
                        <div
                            class="grid grid-cols-1 items-center gap-[clamp(22px,3vw,54px)] min-[900px]:grid-cols-[minmax(0,1.25fr)_minmax(0,1fr)]">
                            <div data-em-reveal="media"
                                class="min-[900px]:row-start-1 min-[900px]:col-start-1 is-in is-done"><button
                                    data-testid="recently-completed-projects-film-trigger" type="button"
                                    aria-label="Play the handover film for Address Villas Hillcrest"
                                    class="group block w-full cursor-pointer appearance-none border-0 bg-transparent p-0 text-start focus-visible:outline-none [&amp;:focus-visible&gt;span:first-child]:outline-2 [&amp;:focus-visible&gt;span:first-child]:outline-offset-[3px] [&amp;:focus-visible&gt;span:first-child]:outline-ink-primary"
                                    aria-haspopup="dialog" aria-expanded="false" aria-controls="radix-_r_e_"
                                    data-state="closed" data-slot="dialog-trigger" fdprocessedid="grh9g"><span
                                        class="relative block aspect-landscape w-full overflow-hidden rounded-em bg-[var(--em-well)]"><img
                                            alt="" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover transition-transform duration-image ease-[var(--em-ease-image)] group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                            sizes="(max-width: 899px) 100vw, 55vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F236300_featured_Image_Landscape_d501911cd3_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Recently Completed Projects _ Emaar Properties_files/236300_featured_Image_Landscape_d501911cd3_prod(1).avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"><span
                                            aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background-image: linear-gradient(to top, rgba(8, 8, 8, 0.44) 0%, rgba(8, 8, 8, 0.16) 38%, rgba(8, 8, 8, 0) 62%);"></span><span
                                            aria-hidden="true"
                                            class="absolute left-1/2 top-1/2 grid size-[76px] -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border border-[rgba(var(--em-rgb-on-inverse),.7)] bg-[rgba(var(--em-rgb-night),.70)] text-[var(--p-brand-white)] backdrop-blur-[8px] transition-[transform,background] duration-slow ease-[var(--em-ease-soft)] group-hover:scale-[1.06] group-hover:bg-[rgba(var(--em-rgb-night),.64)] motion-reduce:transition-none motion-reduce:group-hover:scale-100"><svg
                                                viewBox="0 0 16 16" class="block size-5" aria-hidden="true">
                                                <path fill="currentColor" d="M5 2.5 13 8l-8 5.5z"></path>
                                            </svg></span></span></button></div>
                            <div data-em-reveal="" class="min-[900px]:row-start-1 min-[900px]:col-start-2 is-in is-done">
                                <p
                                    class="m-0 inline-flex items-center gap-[9px] font-nav text-[10.5px] font-semibold uppercase tracking-[0.20em] text-ink-eyebrow-neutral">
                                    <span aria-hidden="true" class="h-px w-[18px] flex-none bg-border-rule"></span>Dubai
                                    Hills Estate
                                </p>
                                <h2 id="delivered-address-villas-hillcrest-h"
                                    class="m-0 mt-4 max-w-[20em] font-display text-h2 leading-[1.08] text-ink-primary text-pretty">
                                    Address Villas Hillcrest</h2>
                                <p
                                    class="m-0 mt-4 font-nav text-[10.5px] font-semibold uppercase leading-[1.2] tracking-[0.24em] text-ink-eyebrow-neutral">
                                    Welcome to Address Villas – Hillcrest</p>
                                <div class="mt-4 max-w-container-text">
                                    <p
                                        class="m-0 text-body-lg leading-[var(--p-lh-relaxed)] text-ink-body text-pretty [&amp;+*]:mt-[var(--space-14)]">
                                        A first-of-its-kind development by Address Hotels + Resorts, Address Villas –
                                        Hillcrest is a premium collection of branded five-bedroom luxury homes situated
                                        amidst verdant greenery and a lush landscape, footsteps from Dubai Hills Park.</p>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2.5 pt-1.5"><a
                                        class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash"
                                        href="https://www.emaar.com/en/properties/address-villas-hillcrest?from=completed">Explore
                                        Address Villas Hillcrest</a></div>
                            </div>
                        </div>
                    </section>
                    <section data-testid="recently-completed-projects-item" id="delivered-vida-dubai-mall"
                        aria-labelledby="delivered-vida-dubai-mall-h"
                        class="scroll-mt-[calc(var(--em-header-clearance)+12px)] [&amp;+&amp;]:mt-[clamp(56px,8vw,110px)]">
                        <div
                            class="grid grid-cols-1 items-center gap-[clamp(22px,3vw,54px)] min-[900px]:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)]">
                            <div data-em-reveal="media"
                                class="min-[900px]:row-start-1 min-[900px]:col-start-2 is-in is-done"><button
                                    data-testid="recently-completed-projects-film-trigger" type="button"
                                    aria-label="Play the handover film for Vida Residences Dubai Mall"
                                    class="group block w-full cursor-pointer appearance-none border-0 bg-transparent p-0 text-start focus-visible:outline-none [&amp;:focus-visible&gt;span:first-child]:outline-2 [&amp;:focus-visible&gt;span:first-child]:outline-offset-[3px] [&amp;:focus-visible&gt;span:first-child]:outline-ink-primary"
                                    aria-haspopup="dialog" aria-expanded="false" aria-controls="radix-_r_h_"
                                    data-state="closed" data-slot="dialog-trigger" fdprocessedid="fcq14uy"><span
                                        class="relative block aspect-landscape w-full overflow-hidden rounded-em bg-[var(--em-well)]"><img
                                            alt="" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover transition-transform duration-image ease-[var(--em-ease-image)] group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                            sizes="(max-width: 899px) 100vw, 55vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F57356_featured_Image_Landscape_eca8ac2415_prod.jpg&amp;w=2560&amp;q=75 2560w"
                                            src="./Recently Completed Projects _ Emaar Properties_files/57356_featured_Image_Landscape_eca8ac2415_prod.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"><span
                                            aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background-image: linear-gradient(to top, rgba(8, 8, 8, 0.44) 0%, rgba(8, 8, 8, 0.16) 38%, rgba(8, 8, 8, 0) 62%);"></span><span
                                            aria-hidden="true"
                                            class="absolute left-1/2 top-1/2 grid size-[76px] -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border border-[rgba(var(--em-rgb-on-inverse),.7)] bg-[rgba(var(--em-rgb-night),.70)] text-[var(--p-brand-white)] backdrop-blur-[8px] transition-[transform,background] duration-slow ease-[var(--em-ease-soft)] group-hover:scale-[1.06] group-hover:bg-[rgba(var(--em-rgb-night),.64)] motion-reduce:transition-none motion-reduce:group-hover:scale-100"><svg
                                                viewBox="0 0 16 16" class="block size-5" aria-hidden="true">
                                                <path fill="currentColor" d="M5 2.5 13 8l-8 5.5z"></path>
                                            </svg></span></span></button></div>
                            <div data-em-reveal="" class="min-[900px]:row-start-1 min-[900px]:col-start-1 is-in is-done">
                                <p
                                    class="m-0 inline-flex items-center gap-[9px] font-nav text-[10.5px] font-semibold uppercase tracking-[0.20em] text-ink-eyebrow-neutral">
                                    <span aria-hidden="true" class="h-px w-[18px] flex-none bg-border-rule"></span>Downtown
                                    Dubai
                                </p>
                                <h2 id="delivered-vida-dubai-mall-h"
                                    class="m-0 mt-4 max-w-[20em] font-display text-h2 leading-[1.08] text-ink-primary text-pretty">
                                    Vida Residences Dubai Mall</h2>
                                <p
                                    class="m-0 mt-4 font-nav text-[10.5px] font-semibold uppercase leading-[1.2] tracking-[0.24em] text-ink-eyebrow-neutral">
                                    Welcome to Vida Dubai Mall</p>
                                <div class="mt-4 max-w-container-text">
                                    <p
                                        class="m-0 text-body-lg leading-[var(--p-lh-relaxed)] text-ink-body text-pretty [&amp;+*]:mt-[var(--space-14)]">
                                        An ultra chic development featuring serviced and branded apartments with
                                        uninterrupted views of Burj Khalifa and the Dubai Fountain.</p>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2.5 pt-1.5"><a
                                        class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash"
                                        href="https://www.emaar.com/en/properties/vida-dubai-mall?from=completed">Explore
                                        Vida Residences Dubai Mall</a></div>
                            </div>
                        </div>
                    </section>
                    <section data-testid="recently-completed-projects-item" id="delivered-creek-crescent"
                        aria-labelledby="delivered-creek-crescent-h"
                        class="scroll-mt-[calc(var(--em-header-clearance)+12px)] [&amp;+&amp;]:mt-[clamp(56px,8vw,110px)]">
                        <div
                            class="grid grid-cols-1 items-center gap-[clamp(22px,3vw,54px)] min-[900px]:grid-cols-[minmax(0,1.25fr)_minmax(0,1fr)]">
                            <div data-em-reveal="media"
                                class="min-[900px]:row-start-1 min-[900px]:col-start-1 is-in is-done"><button
                                    data-testid="recently-completed-projects-film-trigger" type="button"
                                    aria-label="Play the handover film for Creek Crescent"
                                    class="group block w-full cursor-pointer appearance-none border-0 bg-transparent p-0 text-start focus-visible:outline-none [&amp;:focus-visible&gt;span:first-child]:outline-2 [&amp;:focus-visible&gt;span:first-child]:outline-offset-[3px] [&amp;:focus-visible&gt;span:first-child]:outline-ink-primary"
                                    aria-haspopup="dialog" aria-expanded="false" aria-controls="radix-_r_k_"
                                    data-state="closed" data-slot="dialog-trigger" fdprocessedid="j5ijy4"><span
                                        class="relative block aspect-landscape w-full overflow-hidden rounded-em bg-[var(--em-well)]"><img
                                            alt="" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover transition-transform duration-image ease-[var(--em-ease-image)] group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                            sizes="(max-width: 899px) 100vw, 55vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F197738_featured_Image_Landscape_d65445dc41_prod.png&amp;w=2560&amp;q=75 2560w"
                                            src="./Recently Completed Projects _ Emaar Properties_files/197738_featured_Image_Landscape_d65445dc41_prod.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"><span
                                            aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background-image: linear-gradient(to top, rgba(8, 8, 8, 0.44) 0%, rgba(8, 8, 8, 0.16) 38%, rgba(8, 8, 8, 0) 62%);"></span><span
                                            aria-hidden="true"
                                            class="absolute left-1/2 top-1/2 grid size-[76px] -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border border-[rgba(var(--em-rgb-on-inverse),.7)] bg-[rgba(var(--em-rgb-night),.70)] text-[var(--p-brand-white)] backdrop-blur-[8px] transition-[transform,background] duration-slow ease-[var(--em-ease-soft)] group-hover:scale-[1.06] group-hover:bg-[rgba(var(--em-rgb-night),.64)] motion-reduce:transition-none motion-reduce:group-hover:scale-100"><svg
                                                viewBox="0 0 16 16" class="block size-5" aria-hidden="true">
                                                <path fill="currentColor" d="M5 2.5 13 8l-8 5.5z"></path>
                                            </svg></span></span></button></div>
                            <div data-em-reveal="" class="min-[900px]:row-start-1 min-[900px]:col-start-2 is-in is-done">
                                <p
                                    class="m-0 inline-flex items-center gap-[9px] font-nav text-[10.5px] font-semibold uppercase tracking-[0.20em] text-ink-eyebrow-neutral">
                                    <span aria-hidden="true" class="h-px w-[18px] flex-none bg-border-rule"></span>Dubai
                                    Creek Harbour
                                </p>
                                <h2 id="delivered-creek-crescent-h"
                                    class="m-0 mt-4 max-w-[20em] font-display text-h2 leading-[1.08] text-ink-primary text-pretty">
                                    Creek Crescent</h2>
                                <p
                                    class="m-0 mt-4 font-nav text-[10.5px] font-semibold uppercase leading-[1.2] tracking-[0.24em] text-ink-eyebrow-neutral">
                                    Welcome to Creek Crescent</p>
                                <div class="mt-4 max-w-container-text">
                                    <p
                                        class="m-0 text-body-lg leading-[var(--p-lh-relaxed)] text-ink-body text-pretty [&amp;+*]:mt-[var(--space-14)]">
                                        Creek Crescent offers the aspirational dream of high-end waterfront living, with the
                                        sophistication of urban cool, astonishing design flair as well as unsurpassed levels
                                        of finish.</p>
                                    <p
                                        class="m-0 text-body-lg leading-[var(--p-lh-relaxed)] text-ink-body text-pretty [&amp;+*]:mt-[var(--space-14)]">
                                        Located north of Dubai Creek Harbour Island, Creek Crescent is the gateway to the
                                        island from a stunning panoramic bridge over the canal.</p>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2.5 pt-1.5"><a
                                        class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash"
                                        href="https://www.emaar.com/en/properties/creek-crescent?from=completed">Explore
                                        Creek Crescent</a></div>
                            </div>
                        </div>
                    </section>
                    <section data-testid="recently-completed-projects-item" id="delivered-seagate"
                        aria-labelledby="delivered-seagate-h"
                        class="scroll-mt-[calc(var(--em-header-clearance)+12px)] [&amp;+&amp;]:mt-[clamp(56px,8vw,110px)]">
                        <div
                            class="grid grid-cols-1 items-center gap-[clamp(22px,3vw,54px)] min-[900px]:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)]">
                            <div data-em-reveal="media"
                                class="min-[900px]:row-start-1 min-[900px]:col-start-2 is-in is-done"><button
                                    data-testid="recently-completed-projects-film-trigger" type="button"
                                    aria-label="Play the handover film for Seagate"
                                    class="group block w-full cursor-pointer appearance-none border-0 bg-transparent p-0 text-start focus-visible:outline-none [&amp;:focus-visible&gt;span:first-child]:outline-2 [&amp;:focus-visible&gt;span:first-child]:outline-offset-[3px] [&amp;:focus-visible&gt;span:first-child]:outline-ink-primary"
                                    aria-haspopup="dialog" aria-expanded="false" aria-controls="radix-_r_n_"
                                    data-state="closed" data-slot="dialog-trigger" fdprocessedid="2v9lr"><span
                                        class="relative block aspect-landscape w-full overflow-hidden rounded-em bg-[var(--em-well)]"><img
                                            alt="" loading="lazy" decoding="async" data-nimg="fill"
                                            class="object-cover transition-transform duration-image ease-[var(--em-ease-image)] group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                            sizes="(max-width: 899px) 100vw, 55vw"
                                            srcset="/_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=384&amp;q=75 384w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=512&amp;q=75 512w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=640&amp;q=75 640w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=750&amp;q=75 750w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=828&amp;q=75 828w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=1080&amp;q=75 1080w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=1200&amp;q=75 1200w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=1600&amp;q=75 1600w, /_next/image?url=%2Fcms-media%2Fuploads%2F1670_featured_Image_Landscape_212c60fea9_prod.jpeg&amp;w=2560&amp;q=75 2560w"
                                            src="./Recently Completed Projects _ Emaar Properties_files/1670_featured_Image_Landscape_212c60fea9_prod.avif"
                                            style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"><span
                                            aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background-image: linear-gradient(to top, rgba(8, 8, 8, 0.44) 0%, rgba(8, 8, 8, 0.16) 38%, rgba(8, 8, 8, 0) 62%);"></span><span
                                            aria-hidden="true"
                                            class="absolute left-1/2 top-1/2 grid size-[76px] -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border border-[rgba(var(--em-rgb-on-inverse),.7)] bg-[rgba(var(--em-rgb-night),.70)] text-[var(--p-brand-white)] backdrop-blur-[8px] transition-[transform,background] duration-slow ease-[var(--em-ease-soft)] group-hover:scale-[1.06] group-hover:bg-[rgba(var(--em-rgb-night),.64)] motion-reduce:transition-none motion-reduce:group-hover:scale-100"><svg
                                                viewBox="0 0 16 16" class="block size-5" aria-hidden="true">
                                                <path fill="currentColor" d="M5 2.5 13 8l-8 5.5z"></path>
                                            </svg></span></span></button></div>
                            <div data-em-reveal="" class="min-[900px]:row-start-1 min-[900px]:col-start-1 is-in is-done">
                                <p
                                    class="m-0 inline-flex items-center gap-[9px] font-nav text-[10.5px] font-semibold uppercase tracking-[0.20em] text-ink-eyebrow-neutral">
                                    <span aria-hidden="true" class="h-px w-[18px] flex-none bg-border-rule"></span>Rashid
                                    Yachts &amp; Marina
                                </p>
                                <h2 id="delivered-seagate-h"
                                    class="m-0 mt-4 max-w-[20em] font-display text-h2 leading-[1.08] text-ink-primary text-pretty">
                                    Seagate</h2>
                                <p
                                    class="m-0 mt-4 font-nav text-[10.5px] font-semibold uppercase leading-[1.2] tracking-[0.24em] text-ink-eyebrow-neutral">
                                    OPULENCE, LIES AHEAD</p>
                                <div class="mt-4 max-w-container-text">
                                    <p
                                        class="m-0 text-body-lg leading-[var(--p-lh-relaxed)] text-ink-body text-pretty [&amp;+*]:mt-[var(--space-14)]">
                                        A four-building complex located along the lushly landscaped promenade, Seagate
                                        offers prime views of the marina and the Downtown skyline. Step outside on the grand
                                        promenade and dip your toes in the 500-metre-long canal pool lined with palm trees
                                        and cabanas.</p>
                                    <p
                                        class="m-0 text-body-lg leading-[var(--p-lh-relaxed)] text-ink-body text-pretty [&amp;+*]:mt-[var(--space-14)]">
                                        Each of Seagate's modern residential units is a masterpiece of detail and design.
                                        Choose between expansive 1, 2, 3 &amp; 4-bedroom floorplans with panoramic windows
                                        offering endless water and outdoor living space views.</p>
                                    <p
                                        class="m-0 text-body-lg leading-[var(--p-lh-relaxed)] text-ink-body text-pretty [&amp;+*]:mt-[var(--space-14)]">
                                        &nbsp;</p>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2.5 pt-1.5"><a
                                        class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash"
                                        href="https://www.emaar.com/en/properties/seagate?from=completed">Explore
                                        Seagate</a></div>
                            </div>
                        </div>
                    </section>
                </div>
                <section data-testid="recently-completed-projects-next" aria-labelledby="completed-next"
                    class="bg-ground-secondary mt-[clamp(60px,7.5vw,104px)] pt-[clamp(56px,7.5vw,96px)] pb-[clamp(60px,8vw,104px)]">
                    <div
                        class="max-w-em mx-auto grid w-full grid-cols-1 items-end gap-[clamp(26px,3vw,44px)] px-[var(--em-gutter)] min-[1080px]:grid-cols-[minmax(0,1fr)_auto] min-[1080px]:gap-x-[clamp(40px,5vw,80px)]">
                        <div data-em-reveal="" class="is-in is-done">
                            <p class="m-0 mt-[clamp(24px,3.5vh,38px)] mb-5 flex items-baseline gap-[22px]"><span
                                    class="font-nav text-label text-ink-eyebrow-neutral min-w-0 shrink font-semibold tracking-[0.26em] uppercase">What
                                    is next</span><span class="bg-border-on-sand h-px flex-1" aria-hidden="true"></span></p>
                            <h2 id="completed-next"
                                class="font-display text-ink-primary m-0 max-w-[15em] text-[clamp(30px,4vw,54px)] leading-[1.06] text-pretty">
                                <span class="block">Projects completed.</span><span class="block">More to come.</span>
                            </h2>
                            <p
                                class="max-w-container-text text-body-lg text-ink-body m-0 mt-4 leading-[var(--p-lh-relaxed)] text-pretty">
                                Each community featured above continues to grow with new launches. Explore the projects
                                available now, or register your interest and we will contact you when the next project in
                                your community is announced.</p>
                        </div>
                        <div data-em-reveal=""
                            class="flex flex-col items-stretch gap-3 min-[560px]:flex-row min-[560px]:flex-wrap min-[560px]:items-center min-[1080px]:flex-nowrap min-[1080px]:justify-end is-in is-done">
                            <a class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-[var(--em-button-padding-x)] tracking-[var(--p-ls-wide)] border-action-primary bg-action-primary text-action-primary-text hover:bg-action-primary-hover py-4! px-[var(--em-button-padding-x-lg)]! text-[length:var(--em-text-caption)]! tracking-[var(--p-ls-wider)]!"
                                href="https://www.emaar.com/en/latest-launches">See the latest launches</a><button
                                data-testid="recently-completed-projects-next-enquire-trigger" type="button"
                                aria-haspopup="dialog"
                                class="inline-flex items-center justify-center gap-[var(--em-button-gap)] min-h-[var(--em-control-min)] box-border rounded-em border py-3 max-w-full shrink-0 text-center whitespace-nowrap max-[900px]:whitespace-normal font-ui text-label font-semibold uppercase transition-colors duration-base focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-primary px-6 tracking-[var(--p-ls-label)] border-action-secondary-border bg-transparent text-ink-primary hover:bg-action-wash py-4! px-[var(--em-button-padding-x-lg)]! text-[length:var(--em-text-caption)]! tracking-[var(--p-ls-wider)]! cursor-pointer"
                                fdprocessedid="0sfvcj">Register for new launches</button>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</section>
@endsection