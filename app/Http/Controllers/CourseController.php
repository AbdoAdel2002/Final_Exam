<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * List courses based on role.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin') || $user->hasRole('course_admin')) {
            $courses = Course::with('instructor')->withCount('enrollments', 'assignments')->latest()->get();
        } elseif ($user->hasRole('instructor')) {
            $courses = Course::where('instructor_id', $user->id)
                ->withCount('enrollments', 'assignments')->latest()->get();
        } else {
            // Students see available courses
            $courses = Course::where('is_available', true)->with('instructor')
                ->withCount('assignments')->latest()->get();
        }

        return view('courses.index', compact('courses'));
    }

    /**
     * Show create course form.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store new course.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $course = Course::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'instructor_id' => $request->user()->id,
            'is_available' => $validated['is_available'] ?? true,
        ]);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course created successfully.');
    }

    /**
     * Show course details.
     */
    public function show(Request $request, Course $course)
    {
        $user = $request->user();

        // Students can only see courses they're enrolled in or available courses
        if ($user->hasRole('student') && !$user->isEnrolledIn($course->id) && !$course->is_available) {
            abort(403, 'You do not have access to this course.');
        }

        $course->load('instructor', 'assignments', 'materials.uploader', 'enrollments.user');

        $isEnrolled = $user->isEnrolledIn($course->id);

        return view('courses.show', compact('course', 'isEnrolled'));
    }
}
