<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseMaterialController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GradeReviewController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes ─────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ─── Authenticated Routes ─────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ─── Courses ──────────────────────────────────────────
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

    // Create courses (instructor, course_admin, admin)
    Route::middleware('permission:upload_content')->group(function () {
        Route::get('/courses-create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    });

    // ─── Enrollment (students) ────────────────────────────
    Route::middleware('permission:enroll_course')->group(function () {
        Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('courses.enroll');
        Route::delete('/courses/{course}/unenroll', [EnrollmentController::class, 'destroy'])->name('courses.unenroll');
    });

    // ─── Assignments ──────────────────────────────────────
    Route::get('/courses/{course}/assignments', [AssignmentController::class, 'index'])->name('courses.assignments.index');
    Route::get('/courses/{course}/assignments/{assignment}', [AssignmentController::class, 'show'])->name('courses.assignments.show');

    // Create assignments (instructor, course_admin, admin)
    Route::middleware('permission:upload_content')->group(function () {
        Route::get('/courses/{course}/assignments-create', [AssignmentController::class, 'create'])->name('courses.assignments.create');
        Route::post('/courses/{course}/assignments', [AssignmentController::class, 'store'])->name('courses.assignments.store');
    });

    // ─── Submissions ──────────────────────────────────────
    Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [SubmissionController::class, 'show'])->name('submissions.show');

    // Submit assignment (students)
    Route::middleware('permission:submit_assignment')->group(function () {
        Route::get('/courses/{course}/assignments/{assignment}/submit', [SubmissionController::class, 'create'])->name('submissions.create');
        Route::post('/courses/{course}/assignments/{assignment}/submit', [SubmissionController::class, 'store'])->name('submissions.store');
    });

    // Grade submission (instructor/admin/course_admin)
    Route::middleware('role:instructor,admin,course_admin')->group(function () {
        Route::post('/submissions/{submission}/grade', [SubmissionController::class, 'grade'])->name('submissions.grade');
    });

    // ─── Grade Reviews ────────────────────────────────────
    Route::get('/grade-reviews', [GradeReviewController::class, 'index'])->name('grade-reviews.index');
    Route::post('/submissions/{submission}/review', [GradeReviewController::class, 'store'])->name('grade-reviews.store');

    // Complete review (instructor/admin)
    Route::middleware('role:instructor,admin')->group(function () {
        Route::patch('/grade-reviews/{gradeReview}/complete', [GradeReviewController::class, 'complete'])->name('grade-reviews.complete');
    });

    // ─── Course Materials ─────────────────────────────────
    Route::get('/courses/{course}/materials', [CourseMaterialController::class, 'index'])->name('courses.materials.index');

    Route::middleware('permission:upload_content')->group(function () {
        Route::get('/courses/{course}/materials-create', [CourseMaterialController::class, 'create'])->name('courses.materials.create');
        Route::post('/courses/{course}/materials', [CourseMaterialController::class, 'store'])->name('courses.materials.store');
    });

    // ─── Admin Panel ──────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
        Route::post('/users/{user}/assign-role', [AdminController::class, 'assignRole'])->name('admin.assign-role');
        Route::delete('/users/{user}/remove-role', [AdminController::class, 'removeRole'])->name('admin.remove-role');
        Route::get('/security-check', [AdminController::class, 'securityCheck'])->name('admin.security-check');
    });
});
