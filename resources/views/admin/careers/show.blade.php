@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h2>{{ $career->title }}</h2>

    <p><strong>Slug:</strong> {{ $career->slug }}</p>
    <p><strong>Location:</strong> {{ $career->location }}</p>
    <p><strong>Salary:</strong> {{ $career->salary }}</p>

    <div class="mb-3">
        {!! nl2br(e($career->content)) !!}
    </div>

    <a href="{{ route('admin.careers.edit', $career->id) }}"
       class="btn btn-warning">Edit</a>

    <a href="{{ route('admin.careers.index') }}"
       class="btn btn-secondary">Back</a>

</div>
@endsection