
@extends('layouts.frontend')

@section('title', $career->meta_title ?? $career->title)

@section('content')

<link rel="stylesheet" href="{{ asset('assets/frontend/css/career-details.css') }}?v={{ time() }}">

<section class="career-details-section">

    <div class="career-details-container">

        {{-- TWO COLUMN LAYOUT --}}
        <div class="career-details-layout">

            {{-- LEFT SIDE: CAREER DETAILS --}}
            <div class="career-details-main">

                <div class="career-details-header">

                    <span class="career-details-label">
                        CAREER OPPORTUNITY
                    </span>

                    <h1 class="career-details-title">
                        {{ $career->title }}
                    </h1>

                    <div class="career-details-location">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>

                        <span>
                            {{ $career->location ?? 'Not specified' }}
                        </span>

                    </div>

                </div>

                <div class="career-description">
                    {!! $career->content !!}
                </div>

            </div>


            {{-- RIGHT SIDE: APPLICATION FORM --}}
            <aside class="career-details-sidebar">

                <div id="pxl-sidebar-area"
                     class="pxl-sidebar-area pxl-sidebar-blog">

                    <div class="pxl-sidebar-sticky">

                        <section class="widget widget_pxl_elementor_box">

                            <div class="form-card">

                                <div class="form-tag">
                                    Career Opportunity
                                </div>

                                <div class="form-title">
                                    Apply Now
                                </div>

                                <div class="form-sub">
                                    We'll contact you soon.
                                </div>

                                <div class="form-line"></div>

                                {{-- Success message --}}
                                @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                {{-- Validation errors --}}
                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST"
                                      action="{{ route('career.apply') }}"
                                      enctype="multipart/form-data">

                                    @csrf

                                    <input type="hidden"
                                           name="career_id"
                                           value="{{ $career->id }}">

                                    <div class="field">
                                        <input type="text"
                                               name="name"
                                               placeholder="Full Name"
                                               value="{{ old('name') }}"
                                               required>
                                    </div>

                                    <div class="field">
                                        <input type="email"
                                               name="email"
                                               placeholder="Email Address"
                                               value="{{ old('email') }}"
                                               required>
                                    </div>

                                    <div class="field">
                                        <input type="tel"
                                               name="phone"
                                               placeholder="Phone Number"
                                               value="{{ old('phone') }}"
                                               required>
                                    </div>

                                    <div class="field">

                                        <label for="cv">
                                            Upload Your CV
                                        </label>

                                        <input type="file"
                                               name="cv"
                                               id="cv"
                                               accept=".pdf,.doc,.docx"
                                               required>

                                        <small>
                                            Allowed formats: PDF, DOC, DOCX.
                                            Maximum 5 MB.
                                        </small>

                                    </div>

                                    <button class="btn" type="submit">
                                        Submit Application
                                    </button>

                                </form>

                            </div>

                        </section>

                    </div>

                </div>

            </aside>

        </div>

    </div>

</section>

@endsection
