<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    /**
     * List submissions (instructors see all, students see own).
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin') || $user->hasRole('course_admin')) {
            $submissions = Submission::with('user', 'assignment.course', 'gradeReview')->latest()->paginate(20);
        } elseif ($user->hasRole('instructor')) {
            $submissions = Submission::whereHas('assignment.course', function ($q) use ($user) {
                $q->where('instructor_id', $user->id);
            })->with('user', 'assignment.course', 'gradeReview')->latest()->paginate(20);
        } else {
            // Students only see their own submissions
            $submissions = Submission::where('user_id', $user->id)
                ->with('assignment.course', 'gradeReview')->latest()->paginate(20);
        }

        return view('submissions.index', compact('submissions'));
    }

    /**
     * Show submission form.
     */
    public function create(Request $request, Course $course, Assignment $assignment)
    {
        $user = $request->user();

        // Must have submit_assignment permission
        if (!$user->hasPermission('submit_assignment')) {
            abort(403, 'You do not have permission to submit assignments.');
        }

        // Verify assignment belongs to course
        if ($assignment->course_id !== $course->id) {
            abort(404);
        }

        // Students must be enrolled in the course to submit
        if ($user->hasRole('student') && !$user->isEnrolledIn($course->id)) {
            abort(403, 'You must be enrolled in this course to submit assignments.');
        }

        return view('submissions.create', compact('course', 'assignment'));
    }

    /**
     * Store a new submission.
     */
    public function store(Request $request, Course $course, Assignment $assignment)
    {
        $user = $request->user();

        // Must have submit_assignment permission
        if (!$user->hasPermission('submit_assignment')) {
            abort(403, 'You do not have permission to submit assignments.');
        }

        // Verify assignment belongs to course
        if ($assignment->course_id !== $course->id) {
            abort(404);
        }

        // Students must be enrolled in the course to submit
        if ($user->hasRole('student') && !$user->isEnrolledIn($course->id)) {
            abort(403, 'You must be enrolled in this course to submit assignments.');
        }

        // Check if student has already submitted
        $existing = $assignment->submissions()->where('user_id', $user->id)->first();
        if ($existing) {
            return redirect()->route('courses.assignments.show', [$course, $assignment])
                ->with('error', 'You have already submitted this assignment.');
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:10000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,txt', 'max:10240'], // 10MB limit
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions', 'public');
        }

        $submission = $assignment->submissions()->create([
            'user_id' => $user->id,
            'content' => $validated['content'],
            'file_path' => $filePath,
        ]);

        return redirect()->route('courses.assignments.show', [$course, $assignment])
            ->with('success', 'Assignment submitted successfully.');
    }

    /**
     * Show submission details.
     */
    public function show(Request $request, Submission $submission)
    {
        $user = $request->user();

        // Students can only see their own submissions
        if ($user->hasRole('student') && $submission->user_id !== $user->id) {
            abort(403, 'You can only view your own submissions.');
        }

        // Instructors can only see submissions for their courses
        if ($user->hasRole('instructor')
            && !$user->hasRole('admin')
            && !$user->hasRole('course_admin')) {
            $course = $submission->assignment->course;
            if ($course->instructor_id !== $user->id) {
                abort(403, 'You do not have access to this submission.');
            }
        }

        $submission->load('user', 'assignment.course', 'gradeReview');

        return view('submissions.show', compact('submission'));
    }

    /**
     * Grade a submission (instructor only).
     */
    public function grade(Request $request, Submission $submission)
    {
        $user = $request->user();
        $course = $submission->assignment->course;

        // Only instructor of the course, admin, or course_admin can grade
        if ($course->instructor_id !== $user->id
            && !$user->hasRole('admin')
            && !$user->hasRole('course_admin')) {
            abort(403, 'You do not have permission to grade this submission.');
        }

        $validated = $request->validate([
            'grade' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $submission->update(['grade' => $validated['grade']]);

        if ($submission->gradeReview && $submission->gradeReview->status === 'pending') {
            $submission->gradeReview->update(['status' => 'completed']);
        }

        return redirect()->route('submissions.show', $submission)
            ->with('success', 'Grade saved successfully.');
    }
}
