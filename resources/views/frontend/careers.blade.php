
@extends('layouts.frontend')

@section('title', 'Career Opportunities | Sumiram Sai Realtors')

@section('content')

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

            @php
                $positions = [
                    [
                        'title' => 'Team Leader',
                        'subtitle' => 'Real Estate Sales & Business Development',
                        'number' => '01',
                        'location' => 'G-192 Sector 63 Noida Uttar Pradesh 201301',
                    ],
                    [
                        'title' => 'Assistant Manager',
                        'subtitle' => 'Real Estate Sales & Client Advisory',
                        'number' => '02',
                        'location' => 'G-192 Sector 63 Noida Uttar Pradesh 201301',
                    ],
                    [
                        'title' => 'Senior Real Estate Sales Executive',
                        'subtitle' => 'Commercial & Residential',
                        'number' => '03',
                        'location' => 'G-192 Sector 63 Noida Uttar Pradesh 201301',
                    ],
                    [
                        'title' => 'Real Estate Sales Executive',
                        'subtitle' => 'Commercial & Residential Properties',
                        'number' => '04',
                        'location' => 'G-192 Sector 63 Noida Uttar Pradesh 201301',
                    ],
                    [
                        'title' => 'Telecaller',
                        'subtitle' => 'Real Estate Lead Generation & Client Follow-Up',
                        'number' => '05',
                        'location' => 'G-192 Sector 63 Noida Uttar Pradesh 201301',
                    ],
                ];
            @endphp

            @foreach($positions as $position)

                <div class="career-card">

                    <div class="career-card-top">
                        <span>{{ $position['number'] }}</span>
                        <span class="career-icon">↗</span>
                    </div>

                    <h2>{{ $position['title'] }}</h2>

                    <p>{{ $position['subtitle'] }}</p>

                    <p>{{ $position['location'] }}</p>

                    <a href="{{ url('/contact') }}" class="career-btn">
                        Apply Now <span>→</span>
                    </a>

                </div> 

            @endforeach

        </div>

    </div>

</section>

@endsection