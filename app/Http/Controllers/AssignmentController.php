<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * List assignments for a course.
     */
    public function index(Request $request, Course $course)
    {
        $user = $request->user();

        // Students must be enrolled
        if ($user->hasRole('student') && !$user->isEnrolledIn($course->id)) {
            abort(403, 'You must be enrolled in this course to view assignments.');
        }

        // Instructors can only see their own courses
        if ($user->hasRole('instructor') && $course->instructor_id !== $user->id
            && !$user->hasRole('admin') && !$user->hasRole('course_admin')) {
            abort(403, 'You do not have access to this course\'s assignments.');
        }

        $assignments = $course->assignments()->latest()->get();

        return view('assignments.index', compact('course', 'assignments'));
    }

    /**
     * Show create assignment form.
     */
    public function create(Course $course)
    {
        return view('assignments.create', compact('course'));
    }

    /**
     * Store a new assignment.
     */
    public function store(Request $request, Course $course)
    {
        $user = $request->user();

        // Only the course instructor, admin, or course_admin can create assignments
        if ($course->instructor_id !== $user->id
            && !$user->hasRole('admin')
            && !$user->hasRole('course_admin')) {
            abort(403, 'You do not have permission to create assignments for this course.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'due_date' => ['nullable', 'date', 'after:now'],
        ]);

        $assignment = $course->assignments()->create($validated);

        return redirect()->route('courses.assignments.index', $course)
            ->with('success', 'Assignment created successfully.');
    }

    /**
     * Show assignment details.
     */
    public function show(Request $request, Course $course, Assignment $assignment)
    {
        $user = $request->user();

        // Verify assignment belongs to course
        if ($assignment->course_id !== $course->id) {
            abort(404);
        }

        // Students must be enrolled
        if ($user->hasRole('student') && !$user->isEnrolledIn($course->id)) {
            abort(403, 'You must be enrolled in this course to view this assignment.');
        }

        $assignment->load('submissions.user', 'submissions.gradeReview');

        // Students only see their own submission
        $userSubmission = null;
        if ($user->hasRole('student')) {
            $userSubmission = $assignment->submissions()->where('user_id', $user->id)->with('gradeReview')->first();
        }

        return view('assignments.show', compact('course', 'assignment', 'userSubmission'));
    }
}
