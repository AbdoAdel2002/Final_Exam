@extends('layouts.app')

@section('title', 'Submit Assignment')

@section('content')
<div class="main-content">
    <div class="page-header">
        <p style="color: var(--text-muted); margin-bottom: 0.25rem;"><a href="{{ route('courses.assignments.show', [$course, $assignment]) }}" style="color: inherit; text-decoration: none;">&larr; Back to {{ $assignment->title }}</a></p>
        <h1>Submit Assignment</h1>
    </div>

    <div class="card" style="max-width: 800px;">
        <div style="margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
            <h3 style="margin-bottom: 0.5rem;">Instructions:</h3>
            <div style="color: var(--text-secondary); white-space: pre-wrap;">{{ $assignment->description }}</div>
        </div>

        @if($errors->any())
            <div class="validation-errors">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('submissions.store', [$course, $assignment]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="content">Submission Content / Text</label>
                <textarea id="content" name="content" class="form-control" rows="10" required>{{ old('content') }}</textarea>
            </div>

            <div class="form-group">
                <label for="file">Attach File (Optional)</label>
                <input type="file" id="file" name="file" class="form-control" style="background: none; padding-left: 0; border: none;">
                <small style="color: var(--text-muted);">Max size: 10MB</small>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Submit Assignment</button>
                <a href="{{ route('courses.assignments.show', [$course, $assignment]) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
