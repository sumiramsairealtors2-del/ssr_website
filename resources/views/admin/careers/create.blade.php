
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h2 class="mb-4">Add New Career</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach 
            </ul>
        </div>
    @endif 

    <form action="{{ route('admin.careers.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.careers._form')

        <button type="submit" class="btn btn-primary">
            Save Career
        </button>

        <a href="{{ route('admin.careers.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>
    </form>
</div>
@endsection
