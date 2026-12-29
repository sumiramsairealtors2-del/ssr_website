
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h2 class="mb-4">Edit Career</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.careers.update', $career->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.careers._form')

        <button type="submit" class="btn btn-primary">
            Update Career
        </button>

        <a href="{{ route('admin.careers.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>
@endsection
