@extends('layouts.frontend')

@section('title', 'Careers')

@section('title', $career->meta_title ?: $career->title)

@section('meta_description', $career->meta_description ?: '')

@section('meta_keywords', $career->tags ?: '')

@section('canonical_url', $career->canonical_url ?: url('/careers'))

@section('content')

    <section class="careers-section">

        <div class="container">

            <h1>{{ $career->title }}</h1>

            @if($career->featured_image)

                <img src="{{ asset('storage/' . $career->featured_image) }}" alt="{{ $career->title }}">

            @endif

            @if($career->category)
                <p>{{ $career->category->name }}</p>
            @endif

            <div class="careers-content">

                {!! nl2br(e($career->content)) !!}

            </div>
            <div class="career-details">

                {{-- Career Title --}}
                <h1>{{ $career->title }}</h1>

                {{-- Location --}}
                @if($career->location)
                    <div class="career-location">
                        <span>📍</span>
                        <span>{{ $career->location }}</span>
                    </div>
                @endif

                {{-- Salary --}}
                @if($career->salary)
                    <div class="career-salary">
                        <span>💰</span>
                        <span>{{ $career->salary }}</span>
                    </div>
                @endif

                {{-- Career Content --}}
                <div class="career-content">
                    {!! $career->content !!}
                </div>

            </div>
        </div>

    </section>

    @if($career->schema_json)

        @push('seo_schema')

            <script type="application/ld+json">
                        {!! $career->schema_json !!}
                    </script>

        @endpush

    @endif

@endsection