@extends('layouts.app')

@section('title', 'Submissions')

@section('content')
<div class="main-content">
    <div class="page-header">
        <h1>Submissions</h1>
        <p>Manage and track assignment submissions.</p>
    </div>

    <div class="card">
        @if($submissions->isEmpty())
            <div class="empty-state">
                <div class="icon">📤</div>
                <h3>No submissions found</h3>
                <p>You haven't made any submissions yet or there are no submissions to review.</p>
            </div>
        @else
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Course</th>
                            @if(auth()->user()->hasRole('instructor') || auth()->user()->hasRole('admin') || auth()->user()->hasRole('course_admin'))
                                <th>Student</th>
                            @endif
                            <th>Submitted At</th>
                            <th>Grade</th>
                            <th>Review Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $submission)
                            <tr>
                                <td>
                                    {{ $submission->assignment->title }}
                                </td>
                                <td>
                                    {{ $submission->assignment->course->title }}
                                </td>
                                @if(auth()->user()->hasRole('instructor') || auth()->user()->hasRole('admin') || auth()->user()->hasRole('course_admin'))
                                    <td>
                                        {{ $submission->user->name }}
                                    </td>
                                @endif
                                <td>
                                    {{ $submission->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td>
                                    @if($submission->grade !== null)
                                        <span class="grade-badge" style="font-weight: bold; color: var(--accent);">
                                            {{ $submission->grade }}/100
                                        </span>
                                    @else
                                        <span style="color: var(--text-muted); font-style: italic;">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if($submission->gradeReview)
                                        @if($submission->gradeReview->status === 'pending')
                                            <span class="badge badge-warning" style="background: var(--warning-bg); color: var(--warning);">Pending</span>
                                        @else
                                            <span class="badge badge-success" style="background: var(--success-bg); color: var(--success);">Completed</span>
                                        @endif
                                    @else
                                        <span style="color: var(--text-muted);">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                                        <a href="{{ route('submissions.show', $submission) }}" class="btn btn-outline btn-sm">View</a>
                                        @if(auth()->user()->hasRole('student') && $submission->user_id === auth()->id() && !$submission->gradeReview)
                                            <form action="{{ route('grade-reviews.store', $submission) }}" method="POST" class="inline-form">
                                                @csrf
                                                <button type="submit" class="btn btn-warning btn-sm">Request Review</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 1rem;">
                {{ $submissions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
