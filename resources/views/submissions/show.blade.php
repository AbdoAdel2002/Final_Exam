@extends('layouts.app')

@section('title', 'Submission - ' . $submission->assignment->title)

@section('content')
<div class="main-content">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <p style="color: var(--text-muted); margin-bottom: 0.25rem;">
                <a href="{{ route('courses.assignments.show', [$submission->assignment->course, $submission->assignment]) }}" style="color: inherit; text-decoration: none;">&larr; Back to {{ $submission->assignment->title }}</a>
            </p>
            <h1>Submission by {{ $submission->user->name }}</h1>
            <p>Submitted on: {{ $submission->created_at->format('M d, Y h:i A') }}</p>
        </div>
        
        <div>
            @if(auth()->user()->hasRole('student') && $submission->user_id === auth()->id())
                @if(!$submission->gradeReview)
                    <form action="{{ route('grade-reviews.store', $submission) }}" method="POST" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-warning">Request Grade Review</button>
                    </form>
                @else
                    <span class="badge {{ $submission->gradeReview->status === 'completed' ? 'badge-completed' : 'badge-pending' }}" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                        Review Status: {{ ucfirst($submission->gradeReview->status) }}
                    </span>
                @endif
            @endif
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <!-- Submission Content -->
        <div class="card">
            <h2 class="card-title" style="margin-bottom: 1rem;">Submission Details</h2>
            <div style="background: var(--bg-primary); padding: 1.5rem; border-radius: var(--radius-sm); border: 1px solid var(--border); min-height: 200px;">
                <div style="white-space: pre-wrap;">{{ $submission->content }}</div>
            </div>

            @if($submission->file_path)
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <h3 style="margin-bottom: 0.5rem; font-size: 1rem;">Attached File</h3>
                    <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="btn btn-outline btn-sm">Download Attachment</a>
                </div>
            @endif
        </div>

        <!-- Grading Section -->
        <div class="card" style="align-self: flex-start;">
            <h2 class="card-title" style="margin-bottom: 1rem;">Grading</h2>
            
            @if(auth()->user()->hasRole('instructor') || auth()->user()->hasRole('admin') || auth()->user()->hasRole('course_admin'))
                <form action="{{ route('submissions.grade', $submission) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="grade">Grade (0-100)</label>
                        <input type="number" id="grade" name="grade" class="form-control" min="0" max="100" value="{{ old('grade', $submission->grade) }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Save Grade</button>
                </form>

                @if($submission->gradeReview && $submission->gradeReview->status === 'pending')
                    <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                        <div class="alert alert-warning" style="margin-bottom: 1rem;">
                            <strong>Review Requested</strong>
                        </div>
                        @if($submission->gradeReview->reason)
                            <div style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 1rem; padding: 0.75rem; background: var(--bg-primary); border-radius: var(--radius-sm);">
                                "{{ $submission->gradeReview->reason }}"
                            </div>
                        @endif
                        <form action="{{ route('grade-reviews.complete', $submission->gradeReview) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm" style="width: 100%; justify-content: center;">Mark Review Completed</button>
                        </form>
                    </div>
                @endif
            @else
                <div style="text-align: center; padding: 2rem 0;">
                    @if($submission->grade !== null)
                        <div style="font-size: 3rem; font-weight: 700; color: var(--accent);">
                            {{ $submission->grade }}<span style="font-size: 1.5rem; color: var(--text-muted);">/100</span>
                        </div>
                    @else
                        <div style="color: var(--text-muted); font-style: italic;">
                            Not yet graded
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
