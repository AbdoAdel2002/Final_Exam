@extends('layouts.app')

@section('title', 'Upload Material')

@section('content')
<div class="main-content">
    <div class="page-header">
        <p style="color: var(--text-muted); margin-bottom: 0.25rem;"><a href="{{ route('courses.show', $course) }}" style="color: inherit; text-decoration: none;">&larr; Back to {{ $course->title }}</a></p>
        <h1>Upload Course Material</h1>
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

        <form action="{{ route('courses.materials.store', $course) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="title">Material Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description (Optional)</label>
                <textarea id="description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label for="file">Attach File</label>
                <input type="file" id="file" name="file" class="form-control" style="background: none; padding-left: 0; border: none;">
                <small style="color: var(--text-muted);">Max size: 10MB</small>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Upload Material</button>
                <a href="{{ route('courses.materials.index', $course) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
