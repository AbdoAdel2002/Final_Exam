<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Submission;
use App\Models\GradeReview;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show role-based dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $user->load('roles');

        $data = [
            'user' => $user,
        ];

        // Admin dashboard
        if ($user->hasRole('admin')) {
            $data['totalUsers'] = \App\Models\User::count();
            $data['totalCourses'] = Course::count();
            $data['totalSubmissions'] = Submission::count();
            $data['pendingReviews'] = GradeReview::where('status', 'pending')->count();
        }

        // Instructor dashboard
        if ($user->hasRole('instructor')) {
            $data['myCourses'] = Course::where('instructor_id', $user->id)->withCount('enrollments', 'assignments')->get();
            $data['recentSubmissions'] = Submission::whereHas('assignment.course', function ($q) use ($user) {
                $q->where('instructor_id', $user->id);
            })->with('user', 'assignment.course')->latest()->take(10)->get();
            $data['pendingReviews'] = GradeReview::whereHas('submission.assignment.course', function ($q) use ($user) {
                $q->where('instructor_id', $user->id);
            })->where('status', 'pending')->count();
        }

        // Course Admin dashboard
        if ($user->hasRole('course_admin')) {
            $data['allCourses'] = Course::withCount('enrollments', 'assignments')->get();
            $data['pendingReviews'] = GradeReview::where('status', 'pending')->count();
        }

        // Student dashboard
        if ($user->hasRole('student')) {
            $data['enrolledCourses'] = $user->enrolledCourses()->withCount('assignments')->get();
            $data['mySubmissions'] = Submission::where('user_id', $user->id)->with('assignment.course', 'gradeReview')->latest()->get();
            $data['availableCourses'] = Course::where('is_available', true)
                ->whereNotIn('id', $user->enrolledCourses()->pluck('courses.id'))
                ->count();
        }

        return view('dashboard', $data);
    }
}
