
@extends('layouts.frontend')

@section('title', 'Career Opportunities | Sumiram Sai Realtors')

@section('content')

<section class="career-section">

    <div class="careers-wrap">

        <div class="career-heading">
            <span>JOIN OUR TEAM</span>
            <h1>Explore Career Opportunities</h1>
            <p>
                Build your career with Sumiram Sai Realtors.
                Explore exciting opportunities and become part of our growing team.
            </p>
        </div>

        <div class="job-grid">

            @forelse($careers as $career)

                <a class="job-card"
                   href="{{ url('/career/'.$career->slug) }}">

                    <h2 class="job-title">
                        {{ $career->title }}
                    </h2>

                    <div class="job-meta">

                        @if($career->location)
                            <div class="job-meta-row">
                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>

                                {{ $career->location }}
                            </div>
                        @endif

                    </div>

                    <div class="job-footer">

                        <span class="job-type">
                            {{ $career->type ?? 'Full-time' }}
                        </span>

                        <span class="job-link">
                            Apply Now

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2.5">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </span>

                    </div>

                </a>

            @empty

                <div class="career-empty">
                    <h3>No Current Openings</h3>
                    <p>Please check again soon.</p>
                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection
