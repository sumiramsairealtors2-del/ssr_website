@extends('layouts.admin')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/careers.css') }}">

<div class="career-page">

    <div class="career-header d-flex justify-content-between align-items-center">

        <div>
            <h2>Manage Careers</h2>
            <p class="mb-0">Manage your career opportunities and job listings.</p>
        </div>

        <a href="{{ route('admin.careers.create') }}" class="btn-add-career">
            + Add New Career
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="career-card">

        <div class="career-card-header">
            <h5>All Career Listings</h5>
        </div>

        <div class="table-responsive">

            <table class="table career-table table-bordered">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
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
                                        class="career-image"
                                        alt="{{ $career->title }}">
                                @else
                                    No image
                                @endif
                            </td>

                            <td>{{ $career->title }}</td>

                            <td>{{ $career->category?->name ?? 'N/A' }}</td>

                            <td>{{ $career->location ?? 'N/A' }}</td>

                            <td>
                                @if($career->is_published)
                                    <span class="status-published">Published</span>
                                @else
                                    <span class="status-draft">Draft</span>
                                @endif
                            </td>

                            <td>
                                <div class="career-actions">

                                    <a href="{{ route('admin.careers.edit', $career->id) }}"
                                       class="btn btn-sm btn-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.careers.destroy', $career->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this career?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-delete">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No careers found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="career-pagination">
            {{ $careers->links() }}
        </div>

    </div>

</div>

@endsection
@push('scripts')
    <script src="{{ asset('assets/admin/js/desgin.js') }}?v=1"></script>
@endpush