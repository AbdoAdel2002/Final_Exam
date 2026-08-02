@extends('layouts.app')

@section('title', 'Add Assignment')

@section('content')
<div class="main-content">
    <div class="page-header">
        <p style="color: var(--text-muted); margin-bottom: 0.25rem;"><a href="{{ route('courses.show', $course) }}" style="color: inherit; text-decoration: none;">&larr; Back to {{ $course->title }}</a></p>
        <h1>Add New Assignment</h1>
    </div>

    <div class="card" style="max-width: 800px;">
        @if($errors->any())
            <div class="validation-errors">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('courses.assignments.store', $course) }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="title">Assignment Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="description">Instructions / Description</label>
                <textarea id="description" name="description" class="form-control" rows="8">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="due_date">Due Date</label>
                <input type="datetime-local" id="due_date" name="due_date" class="form-control" value="{{ old('due_date') }}">
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Create Assignment</button>
                <a href="{{ route('courses.assignments.index', $course) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
