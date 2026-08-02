@extends('layouts.app')

@section('title', 'Materials - ' . $course->title)

@section('content')
<div class="main-content">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p style="color: var(--text-muted); margin-bottom: 0.25rem;"><a href="{{ route('courses.show', $course) }}" style="color: inherit; text-decoration: none;">&larr; Back to {{ $course->title }}</a></p>
            <h1>Course Materials</h1>
        </div>
        @if(auth()->user()->hasPermission('upload_content') && ($course->instructor_id === auth()->id() || auth()->user()->hasRole('admin') || auth()->user()->hasRole('course_admin')))
            <a href="{{ route('courses.materials.create', $course) }}" class="btn btn-primary">Upload Material</a>
        @endif
    </div>

    @if($materials->isEmpty())
        <div class="card empty-state">
            <div class="icon">📁</div>
            <h3>No materials yet</h3>
            <p>No materials have been uploaded for this course.</p>
        </div>
    @else
        <div class="card-grid">
            @foreach($materials as $material)
                <div class="card">
                    <h2 class="card-title" style="margin-bottom: 0.5rem;">{{ $material->title }}</h2>
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 1rem;">
                        Uploaded by {{ $material->uploader->name }} on {{ $material->created_at->format('M d, Y') }}
                    </div>
                    <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                        {{ $material->description ?: 'No description' }}
                    </p>
                    @if($material->file_path)
                        <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="btn btn-outline" style="width: 100%; justify-content: center;">
                            Download File
                        </a>
                    @else
                        <span style="color: var(--text-muted); font-style: italic;">No file attached</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
