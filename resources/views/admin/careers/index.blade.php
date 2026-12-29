
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Careers</h2>

        <a href="{{ route('admin.careers.create') }}"
           class="btn btn-primary">
            + Add New Career
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th width="220">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($careers as $career)
                        <tr>
                            <td>{{ $careers->firstItem() + $loop->index }}</td>

                            <td>
                                @if($career->featured_image)
                                    <img
                                        src="{{ asset('storage/'.$career->featured_image) }}"
                                        width="65"
                                        alt="{{ $career->title }}"
                                    >
                                @else
                                    No image
                                @endif
                            </td>

                            <td>{{ $career->title }}</td>

                            <td>{{ $career->category?->name ?? 'N/A' }}</td>

                            <td>{{ $career->location ?? 'N/A' }}</td>

                            <td>
                                @if($career->is_published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.careers.edit', $career->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.careers.destroy', $career->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this career?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No careers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $careers->links() }}

        </div>
    </div>
</div>
@endsection
