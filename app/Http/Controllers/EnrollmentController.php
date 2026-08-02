<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Enroll the current student in a course.
     */
    public function store(Request $request, Course $course)
    {
        $user = $request->user();

        // Must have enroll_course permission (student role)
        if (!$user->hasPermission('enroll_course')) {
            abort(403, 'You do not have permission to enroll in courses.');
        }

        // Course must be available
        if (!$course->is_available) {
            return back()->with('error', 'This course is not available for enrollment.');
        }

        // Prevent duplicate enrollment
        if ($user->isEnrolledIn($course->id)) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ]);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Successfully enrolled in ' . e($course->title) . '.');
    }

    /**
     * Unenroll from a course.
     */
    public function destroy(Request $request, Course $course)
    {
        $user = $request->user();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return back()->with('error', 'You are not enrolled in this course.');
        }

        $enrollment->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Successfully unenrolled from ' . e($course->title) . '.');
    }
}
