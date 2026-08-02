<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseMaterial;
use Illuminate\Http\Request;

class CourseMaterialController extends Controller
{
    /**
     * List materials for a course.
     */
    public function index(Request $request, Course $course)
    {
        $user = $request->user();

        // Students must be enrolled
        if ($user->hasRole('student') && !$user->isEnrolledIn($course->id)) {
            abort(403, 'You must be enrolled in this course to view materials.');
        }

        $materials = $course->materials()->with('uploader')->latest()->get();

        return view('materials.index', compact('course', 'materials'));
    }

    /**
     * Show upload form.
     */
    public function create(Course $course)
    {
        return view('materials.create', compact('course'));
    }

    /**
     * Upload course material (upload_content permission required).
     */
    public function store(Request $request, Course $course)
    {
        $user = $request->user();

        // Must have upload_content permission
        if (!$user->hasPermission('upload_content')) {
            abort(403, 'You do not have permission to upload content.');
        }

        // Instructors can only upload to their own courses
        if ($user->hasRole('instructor') && $course->instructor_id !== $user->id
            && !$user->hasRole('admin') && !$user->hasRole('course_admin')) {
            abort(403, 'You can only upload materials to your own courses.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'file', 'max:10240'], // Max 10MB
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('materials', 'public');
        }

        CourseMaterial::create([
            'course_id' => $course->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'uploaded_by' => $user->id,
        ]);

        return redirect()->route('courses.materials.index', $course)
            ->with('success', 'Course material uploaded successfully.');
    }
}
