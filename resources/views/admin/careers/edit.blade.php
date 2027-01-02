@extends('layouts.admin')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/career-form.css') }}">

<div class="career-form-page">

    <div class="career-form-header">

        <div>
            <h2>Edit Career</h2>
            <p>Update the details of this career opportunity.</p>
        </div>

        <a href="{{ route('admin.careers.index') }}" class="career-back-btn">
            &larr; Back to Careers
        </a>

    </div>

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

    <div class="career-form-card">

        <div class="career-form-card-header">
            <h5>Career Information</h5>
            <p>Change the details below and save your updates.</p>
        </div>

        <form action="{{ route('admin.careers.update', $career->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="career-form-body">

                @include('admin.careers._form')

            </div>

            <div class="career-form-footer">

                <a href="{{ route('admin.careers.index') }}"
                   class="btn-cancel-career">
                    Cancel
                </a>

                <button type="submit" class="btn-save-career">
                    Update Career
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')

    <script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js"></script>


    <script src="{{ asset('assets/admin/js/desgin.js') }}?v=1"></script>

@endpush