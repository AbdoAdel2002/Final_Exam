@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="main-content">
    <div class="page-header">
        <h1>Dashboard</h1>
        <p>Welcome back, {{ $user->name }}. Here's what's happening.</p>
    </div>

    @if($user->hasRole('admin'))
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $totalCourses }}</div>
                <div class="stat-label">Total Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $totalSubmissions }}</div>
                <div class="stat-label">Submissions</div>
            </div>
            <div class="stat-card" style="border-color: var(--warning);">
                <div class="stat-value" style="color: var(--warning); background: none; -webkit-text-fill-color: var(--warning);">{{ $pendingReviews }}</div>
                <div class="stat-label">Pending Reviews</div>
            </div>
        </div>
    @endif

    @if($user->hasRole('student'))
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $enrolledCourses->count() }}</div>
                <div class="stat-label">Enrolled Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $mySubmissions->count() }}</div>
                <div class="stat-label">My Submissions</div>
            </div>
            <div class="stat-card" style="border-color: var(--success);">
                <div class="stat-value" style="color: var(--success); background: none; -webkit-text-fill-color: var(--success);">{{ $availableCourses }}</div>
                <div class="stat-label">Available Courses</div>
            </div>
        </div>

        <div class="card-grid">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">My Courses</h2>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline btn-sm">Browse More</a>
                </div>
                @if($enrolledCourses->isEmpty())
                    <div class="empty-state" style="padding: 1rem;">
                        <p>You are not enrolled in any courses yet.</p>
                    </div>
                @else
                    <ul style="list-style: none;">
                        @foreach($enrolledCourses as $course)
                            <li style="padding: 1rem 0; border-bottom: 1px solid var(--border);">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <a href="{{ route('courses.show', $course) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 600;">{{ $course->title }}</a>
                                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">{{ $course->assignments_count }} assignments</div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Submissions</h2>
                    <a href="{{ route('submissions.index') }}" class="btn btn-outline btn-sm">View All</a>
                </div>
                @if($mySubmissions->isEmpty())
                    <div class="empty-state" style="padding: 1rem;">
                        <p>You haven't submitted any assignments yet.</p>
                    </div>
                @else
                    <ul style="list-style: none;">
                        @foreach($mySubmissions->take(5) as $submission)
                            <li style="padding: 1rem 0; border-bottom: 1px solid var(--border);">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <a href="{{ route('submissions.show', $submission) }}" style="color: var(--text-primary); text-decoration: none; font-weight: 500;">
                                            {{ $submission->assignment->title }}
                                        </a>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $submission->assignment->course->title }}</div>
                                    </div>
                                    <div>
                                        @if($submission->grade !== null)
                                            <span class="badge badge-completed">{{ $submission->grade }}/100</span>
                                        @else
                                            <span class="badge badge-pending">Pending</span>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif

    @if($user->hasRole('instructor'))
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $myCourses->count() }}</div>
                <div class="stat-label">My Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $myCourses->sum('enrollments_count') }}</div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $recentSubmissions->count() }}</div>
                <div class="stat-label">Recent Submissions</div>
            </div>
            <div class="stat-card" style="border-color: var(--warning);">
                <div class="stat-value" style="color: var(--warning); background: none; -webkit-text-fill-color: var(--warning);">{{ $pendingReviews }}</div>
                <div class="stat-label">Grade Reviews</div>
            </div>
        </div>
    @endif
</div>
@endsection
