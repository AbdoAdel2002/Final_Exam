@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="main-content">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Courses</h1>
            <p>Explore and manage available courses.</p>
        </div>
        @if(auth()->user()->hasPermission('upload_content'))
            <a href="{{ route('courses.create') }}" class="btn btn-primary">Create Course</a>
        @endif
    </div>

    @if($courses->isEmpty())
        <div class="card empty-state">
            <div class="icon">📚</div>
            <h3>No courses available</h3>
            <p>Check back later for new course offerings.</p>
        </div>
    @else
        <div class="card-grid">
            @foreach($courses as $course)
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">{{ $course->title }}</h2>
                        @if($course->is_available)
                            <span class="badge badge-available">Available</span>
                        @else
                            <span class="badge badge-unavailable">Closed</span>
                        @endif
                    </div>
                    <p style="color: var(--text-secondary); margin-bottom: 1.5rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $course->description ?: 'No description provided.' }}
                    </p>
                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border); padding-top: 1rem;">
                        <div style="font-size: 0.875rem; color: var(--text-muted);">
                            👨‍🏫 {{ $course->instructor->name }}<br>
                            📝 {{ $course->assignments_count }} Assignments
                        </div>
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-outline btn-sm">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
