@extends('layouts.frontend')

@section('title', 'our-communities')
@section('content')
    <section class="our-communities">
        <div class="container">
            <main data-testid="site-chrome-main" id="main-content"
                class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0">
                <section class="dc-section ceo-section" aria-labelledby="ceo-title">
                    <div class="dc-rule"></div>

                    <div class="ceo-header">
                        <h2 id="ceo-title">The <em>Visionaries</em><br>Behind the Mission</h2>
                    </div>

                    <div class="ceo-grid">

                        <article class="ceo-card">
                            <div class="ceo-img-wrap">
                                <img src="{{ asset('assets/frontend/images/lokesh.jpeg') }}"
                                    alt="Lokesh Sharma, Founder of Sumiram Sai Realtors" loading="lazy">
                            </div>

                            <div class="ceo-body">
                                <div class="ceo-num">Founder</div>
                                <h3 class="ceo-name">Mr. Lokesh Sharma</h3>
                                <div class="ceo-divider"></div>
                                <p class="ceo-bio">Welcome to the inspiring journey of Mr. Lokesh Sharma, the visionary
                                    founder of Sumiram Sai Realtors (SSR). Born in the culturally rich state of Rajasthan,
                                    Lokesh embarked on his professional odyssey in 2009, venturing into the dynamic world of
                                    real estate.</p>
                            </div>
                        </article>

                        <article class="ceo-card">
                            <div class="ceo-img-wrap">
                                <img src="{{ asset('assets/frontend/images/kripa.webp') }}"
                                    alt="Kripa Joshi, Co-Founder of Sumiram Sai Realtors" loading="lazy">
                            </div>

                            <div class="ceo-body">
                                <div class="ceo-num">Co-Founder</div>
                                <h3 class="ceo-name">Mrs. Kripa Joshi</h3>
                                <div class="ceo-divider"></div>
                                <p class="ceo-bio">Born in the picturesque state of Uttarakhand, Mrs. Kripa Joshi is a
                                    dynamic individual with a passion for excellence. Armed with a Bachelor’s degree in
                                    Computer Applications (BCA), she embarked on her professional journey with a solid
                                    foundation in IT.</p>
                            </div>
                        </article>

                    </div>
                </section>
                @php
                    $directors = [
                        ['sunny.webp', 'Mr. Sunny Sahani', 'Sunny Sahani is dedicated to propelling revenue growth and sales excellence. With a strategic vision and an impassioned commitment to real estate, he leads the Sumiram Sai Realtors sales team to deliver superior property solutions. His commitment is to surpass expectations and set new benchmarks of success in the real estate industry.'],
                        ['suraj.webp', 'Mr. Suraj Pratap Singh', 'Committed to providing exceptional real estate solutions, Suraj Pratap Singh leads a dynamic team in connecting clients with their dream properties. With a proven track record of success, his dedication to excellence guarantees exceptional results in every transaction.'],
                        ['vivek.webp', 'Mr. Vivek Singh', 'Vivek Singh spearheads our sales efforts with strategic expertise and finesse. With a proven track record of driving growth, he leads our team in connecting clients with their ideal properties. Vivek’s unwavering commitment to excellence ensures remarkable results in every transaction.'],
                    ];
                @endphp

                <section class="dc-section dir-section" aria-labelledby="dir-title">
                    <div class="dc-rule"></div>

                    <div class="dir-intro">
                        <h2 id="dir-title">The <em>Director’s</em><br>Corner</h2>
                        <p>Our board represents an extraordinary confluence of expertise spanning finance, technology, law,
                            and culture — collectively shaping the strategic direction of our organisation with foresight
                            and conviction.</p>
                    </div>

                    <div class="dir-grid">
                        @foreach ($directors as [$photo, $name, $bio])
                            <article class="dir-card">
                                <div class="dir-avatar">
                                    <img src="{{ asset('wp-content/uploads/teams/' . $photo) }}"
                                        alt="{{ $name }}, Sumiram Sai Realtors" loading="lazy">
                                </div>
                                <h3 class="dir-name">{{ $name }}</h3>
                                <p class="dir-desc">{{ $bio }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>
            </main>
        </div>
    </section>
@endsection