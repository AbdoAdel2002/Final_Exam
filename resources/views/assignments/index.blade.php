@extends('layouts.app')

@section('title', 'Assignments - ' . $course->title)

@section('content')
<div class="main-content">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p style="color: var(--text-muted); margin-bottom: 0.25rem;"><a href="{{ route('courses.show', $course) }}" style="color: inherit; text-decoration: none;">&larr; Back to {{ $course->title }}</a></p>
            <h1>Assignments</h1>
        </div>
        @if(auth()->user()->hasPermission('upload_content') && ($course->instructor_id === auth()->id() || auth()->user()->hasRole('admin') || auth()->user()->hasRole('course_admin')))
            <a href="{{ route('courses.assignments.create', $course) }}" class="btn btn-primary">Add Assignment</a>
        @endif
    </div>

    @if($assignments->isEmpty())
        <div class="card empty-state">
            <div class="icon">📝</div>
            <h3>No assignments yet</h3>
            <p>Check back later for new assignments.</p>
        </div>
    @else
        <div class="card-grid">
            @foreach($assignments as $assignment)
                <div class="card">
                    <h2 class="card-title" style="margin-bottom: 0.5rem;">{{ $assignment->title }}</h2>
                    @if($assignment->due_date)
                        <div style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 1rem;">
                            Due: {{ $assignment->due_date->format('M d, Y h:i A') }}
                        </div>
                    @endif
                    <p style="color: var(--text-secondary); margin-bottom: 1.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $assignment->description ?: 'No description' }}
                    </p>
                    <a href="{{ route('courses.assignments.show', [$course, $assignment]) }}" class="btn btn-outline btn-sm" style="width: 100%; justify-content: center;">View Details</a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
