@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="main-content">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                <h1 style="margin: 0;">{{ $course->title }}</h1>
                @if($course->is_available)
                    <span class="badge badge-available">Available</span>
                @else
                    <span class="badge badge-unavailable">Closed</span>
                @endif
            </div>
            <p>Instructor: {{ $course->instructor->name }}</p>
        </div>
        
        <div>
            @if(auth()->user()->hasRole('student') && $course->is_available)
                @if($isEnrolled)
                    <form action="{{ route('courses.unenroll', $course) }}" method="POST" class="inline-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline" onclick="return confirm('Are you sure you want to unenroll?')">Unenroll</button>
                    </form>
                @else
                    <form action="{{ route('courses.enroll', $course) }}" method="POST" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-primary">Enroll in Course</button>
                    </form>
                @endif
            @endif
        </div>
    </div>

    <div class="card" style="margin-bottom: 2rem;">
        <h2 class="card-title" style="margin-bottom: 1rem;">Course Description</h2>
        <div style="color: var(--text-secondary); white-space: pre-wrap;">{{ $course->description ?: 'No description provided.' }}</div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
        <!-- Assignments Section -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Assignments</h2>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="{{ route('courses.assignments.index', $course) }}" class="btn btn-outline btn-sm">View All</a>
                    @if(auth()->user()->hasPermission('upload_content') && ($course->instructor_id === auth()->id() || auth()->user()->hasRole('admin') || auth()->user()->hasRole('course_admin')))
                        <a href="{{ route('courses.assignments.create', $course) }}" class="btn btn-primary btn-sm">Add Assignment</a>
                    @endif
                </div>
            </div>
            
            @if($course->assignments->isEmpty())
                <div class="empty-state" style="padding: 1rem;">
                    <p>No assignments yet.</p>
                </div>
            @else
                <ul style="list-style: none;">
                    @foreach($course->assignments->take(5) as $assignment)
                        <li style="padding: 1rem 0; border-bottom: 1px solid var(--border);">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <a href="{{ route('courses.assignments.show', [$course, $assignment]) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 500;">
                                        {{ $assignment->title }}
                                    </a>
                                    @if($assignment->due_date)
                                        <div style="font-size: 0.8rem; color: var(--text-muted);">Due: {{ $assignment->due_date->format('M d, Y H:i') }}</div>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Materials Section -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Course Materials</h2>
                <div style="display: flex; gap: 0.5rem;">
                    <a href="{{ route('courses.materials.index', $course) }}" class="btn btn-outline btn-sm">View All</a>
                    @if(auth()->user()->hasPermission('upload_content') && ($course->instructor_id === auth()->id() || auth()->user()->hasRole('admin') || auth()->user()->hasRole('course_admin')))
                        <a href="{{ route('courses.materials.create', $course) }}" class="btn btn-primary btn-sm">Upload Material</a>
                    @endif
                </div>
            </div>
            
            @if($course->materials->isEmpty())
                <div class="empty-state" style="padding: 1rem;">
                    <p>No materials available.</p>
                </div>
            @else
                <ul style="list-style: none;">
                    @foreach($course->materials->take(5) as $material)
                        <li style="padding: 1rem 0; border-bottom: 1px solid var(--border);">
                            <div>
                                <h4 style="margin: 0 0 0.25rem 0;">{{ $material->title }}</h4>
                                <p style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 0.5rem;">{{ $material->description }}</p>
                                @if($material->file_path)
                                    <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="btn btn-outline btn-sm">Download File</a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        
        @if(auth()->user()->hasRole('instructor') && $course->instructor_id === auth()->id())
        <!-- Enrolled Students (Instructor Only) -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Enrolled Students ({{ $course->enrollments->count() }})</h2>
            </div>
            @if($course->enrollments->isEmpty())
                <div class="empty-state" style="padding: 1rem;">
                    <p>No students enrolled yet.</p>
                </div>
            @else
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Enrolled At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($course->enrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->user->name }}</td>
                                    <td>{{ $enrollment->user->email }}</td>
                                    <td>{{ $enrollment->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
