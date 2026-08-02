@extends('layouts.app')

@section('title', 'Grade Reviews')

@section('content')
<div class="main-content">
    <div class="page-header">
        <h1>Grade Reviews</h1>
        <p>Manage and track requests for grade reviews.</p>
    </div>

    <div class="card">
        @if($reviews->isEmpty())
            <div class="empty-state">
                <div class="icon">🔍</div>
                <h3>No review requests</h3>
                <p>There are currently no grade review requests.</p>
            </div>
        @else
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Student</th>
                            <th>Requested At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reviews as $review)
                            <tr>
                                <td>
                                    <div style="font-weight: 500;">{{ $review->submission->assignment->title }}</div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $review->submission->assignment->course->title }}</div>
                                </td>
                                <td>{{ $review->user->name }}</td>
                                <td>{{ $review->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    @if($review->status === 'pending')
                                        <span class="badge badge-warning" style="background: var(--warning-bg); color: var(--warning);">Pending</span>
                                    @else
                                        <span class="badge badge-success" style="background: var(--success-bg); color: var(--success);">Completed</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('submissions.show', $review->submission) }}" class="btn btn-outline btn-sm">View Submission</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 1rem;">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
