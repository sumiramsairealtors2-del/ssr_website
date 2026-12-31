
@extends('layouts.admin')

@section('content')



<div class="career-form-page">

    {{-- Page Header --}}
    <div class="career-form-header">

        <div>
            <h2>Add New Career</h2>
            <p>Create and publish a new career opportunity.</p>
        </div>

        <a href="{{ route('admin.careers.index') }}"
           class="career-back-btn">
            &larr; Back to Careers
        </a>

    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger career-form-alert">
            <strong>Please correct the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Career Form Card --}}
    <div class="career-form-card">

        <div class="career-form-card-header">
            <h5>Career Information</h5>
            <p>Fill in the details below to create a new career listing.</p>
        </div>

        <form action="{{ route('admin.careers.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="career-form-body">

                @include('admin.careers._form')

            </div>

            {{-- Form Footer --}}
            <div class="career-form-footer">

                <a href="{{ route('admin.careers.index') }}"
                   class="btn-cancel-career">
                    Cancel
                </a>

                <button type="submit" class="btn-save-career">
                    <span>+</span> Save Career
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/js/desgin.js') }}?v=1"></script>
@endpush