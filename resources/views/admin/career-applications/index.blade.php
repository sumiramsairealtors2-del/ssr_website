
@extends('layouts.admin')

@section('content')

<div class="career-form-page">

    <div class="career-form-header">
        <div>
            <h2>Career Applications</h2>
            <p>View and manage the applications you have received.</p>
        </div>

        <span class="app-count">
            {{ $applications->total() }} Applications
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success career-form-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="career-form-card">

        <div class="career-form-card-header">
            <h5>All Applications</h5>
        </div>

        <div class="app-table-wrapper">

            <table class="app-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Applicant Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Career Page</th>
                        <th>Applied Date</th>
                        <th>CV</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($applications as $application)

                        <tr>
                            <td>{{ $applications->firstItem() + $loop->index }}</td>

                            <td class="app-name">
                                {{ $application->name }}
                            </td>

                            <td>
                                <a href="mailto:{{ $application->email }}">
                                    {{ $application->email }}
                                </a>
                            </td>

                            <td>{{ $application->phone }}</td>

                            <td>
                                <span class="app-badge">
                                    {{ $application->career?->title ?? 'Career' }}
                                </span>
                            </td>

                            <td>
                                {{ $application->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.career-applications.download', $application) }}"
                                   class="app-btn app-btn-download">
                                    Download CV
                                </a>
                            </td>

                            <td>
                                <form action="{{ route('admin.career-applications.destroy', $application) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this application?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="app-btn app-btn-delete">
                                        Delete
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="app-empty">
                                No applications found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($applications->hasPages())

            <div class="app-pagination">
                {{ $applications->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>

</div>

@endsection
