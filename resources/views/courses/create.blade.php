@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
<div class="main-content">
    <div class="page-header">
        <h1>Create New Course</h1>
        <p>Set up a new course to start teaching.</p>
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

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="title">Course Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="description">Course Description</label>
                <textarea id="description" name="description" class="form-control" rows="5">{{ old('description') }}</textarea>
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="hidden" name="is_available" value="0">
                <input type="checkbox" id="is_available" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }}>
                <label for="is_available" style="margin: 0; color: var(--text-primary);">Make course available to students immediately</label>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Create Course</button>
                <a href="{{ route('courses.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
