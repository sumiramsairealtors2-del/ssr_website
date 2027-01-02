@extends('layouts.frontend')

@section('title', 'Career Opportunities | Sumiram Sai Realtors')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/frontend/css/careers.css') }}">

<section class="career-section">

    <div class="career-container">

        <div class="career-heading">
            <span>JOIN OUR TEAM</span>
            <h1>Explore Career Opportunities</h1>
            <p>
                Build your career with Sumiram Sai Realtors.
                Explore exciting opportunities and become part of our growing team.
            </p>
        </div>

       <div class="career-grid">

    @forelse($careers as $career)

        <div class="career-card">

            <div class="career-card-top">
                <span>
                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                </span>

                <span class="career-icon">↗</span>
            </div>

            <h2>{{ $career->title }}</h2>

            <p>
                {{ $career->category?->name ?? 'Career Opportunity' }}
            </p>

            @if($career->location)
                <p>{{ $career->location }}</p>
            @endif

            <a href="{{ url('/contact') }}" class="career-btn">
                Apply Now →
            </a>

        </div>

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