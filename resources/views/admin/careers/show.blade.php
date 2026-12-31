@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h2>{{ $career->title }}</h2>

    <p><strong>Slug:</strong> {{ $career->slug }}</p>
    <p><strong>Location:</strong> {{ $career->location }}</p>
    <p><strong>Salary:</strong> {{ $career->salary }}</p>

    <!-- <div class="mb-3">
        {!! nl2br(e($career->content)) !!}
    </div> -->
<div class="mb-3">
    <label for="content" class="form-label">Job Description</label>

    <textarea name="content"
              id="content"
              rows="8"
              class="form-control js-editor @error('content') is-invalid @enderror">{{ old('content', $career->content ?? '') }}</textarea>

    @error('content')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
    <a href="{{ route('admin.careers.edit', $career->id) }}"
       class="btn btn-warning">Edit</a>

    <a href="{{ route('admin.careers.index') }}"
       class="btn btn-secondary">Back</a>

</div>
@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/js/desgin.js') }}?v=1"></script>
@endpush