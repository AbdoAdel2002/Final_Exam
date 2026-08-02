<?php

namespace App\Http\Controllers;

use App\Models\GradeReview;
use App\Models\Submission;
use Illuminate\Http\Request;

class GradeReviewController extends Controller
{
    /**
     * List grade review requests.
     * Instructors/course_admins see reviews for their courses.
     * Students see only their own.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin') || $user->hasRole('course_admin')) {
            $reviews = GradeReview::with('submission.assignment.course', 'submission.user', 'user')
                ->latest()->paginate(20);
        } elseif ($user->hasRole('instructor')) {
            $reviews = GradeReview::whereHas('submission.assignment.course', function ($q) use ($user) {
                $q->where('instructor_id', $user->id);
            })->with('submission.assignment.course', 'submission.user', 'user')
                ->latest()->paginate(20);
        } else {
            // Students see their own review requests
            $reviews = GradeReview::where('user_id', $user->id)
                ->with('submission.assignment.course')
                ->latest()->paginate(20);
        }

        return view('grade-reviews.index', compact('reviews'));
    }

    /**
     * Request a grade review (student only).
     */
    public function store(Request $request, Submission $submission)
    {
        $user = $request->user();

        // Must be the student who submitted
        if ($submission->user_id !== $user->id) {
            abort(403, 'You can only request a review for your own submissions.');
        }

        // Must be a student
        if (!$user->hasRole('student')) {
            abort(403, 'Only students can request grade reviews.');
        }

        // Check if review already exists
        if ($submission->gradeReview) {
            return back()->with('error', 'A grade review request already exists for this submission.');
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        GradeReview::create([
            'submission_id' => $submission->id,
            'user_id' => $user->id,
            'reason' => $validated['reason'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Grade review request submitted successfully.');
    }

    /**
     * Mark a grade review as completed (instructor only).
     */
    public function complete(Request $request, GradeReview $gradeReview)
    {
        $user = $request->user();
        $course = $gradeReview->submission->assignment->course;

        // Only the course instructor can complete reviews
        if ($course->instructor_id !== $user->id
            && !$user->hasRole('admin')) {
            abort(403, 'Only the course instructor can complete grade reviews.');
        }

        $gradeReview->update(['status' => 'completed']);

        return back()->with('success', 'Grade review marked as completed.');
    }
}
