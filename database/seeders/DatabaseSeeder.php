<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
        $courseAdminRole = Role::create(['name' => 'course_admin', 'display_name' => 'Course Admin']);
        $instructorRole = Role::create(['name' => 'instructor', 'display_name' => 'Instructor']);
        $studentRole = Role::create(['name' => 'student', 'display_name' => 'Student']);

        $uploadContent = Permission::create(['name' => 'upload_content', 'display_name' => 'Upload Content']);
        $enrollCourse = Permission::create(['name' => 'enroll_course', 'display_name' => 'Enroll in Course']);
        $submitAssignment = Permission::create(['name' => 'submit_assignment', 'display_name' => 'Submit Assignment']);

        $adminRole->permissions()->attach([$uploadContent->id, $enrollCourse->id, $submitAssignment->id]);
        $courseAdminRole->permissions()->attach([$uploadContent->id]);
        $instructorRole->permissions()->attach([$uploadContent->id]);
        $studentRole->permissions()->attach([$enrollCourse->id, $submitAssignment->id]);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@secure-study.com',
            'password' => 'SecurePass123!',
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        $instructor = User::create([
            'name' => 'Dr. Smith',
            'email' => 'instructor@secure-study.com',
            'password' => 'SecurePass123!',
            'email_verified_at' => now(),
        ]);
        $instructor->assignRole('instructor');

        $student = User::create([
            'name' => 'John Doe',
            'email' => 'student@secure-study.com',
            'password' => 'SecurePass123!',
            'email_verified_at' => now(),
        ]);
        $student->assignRole('student');

        $courseAdmin = User::create([
            'name' => 'Course Manager',
            'email' => 'manager@secure-study.com',
            'password' => 'SecurePass123!',
            'email_verified_at' => now(),
        ]);
        $courseAdmin->assignRole('course_admin');

        // Seeding Courses
        $course1 = \App\Models\Course::create([
            'title' => 'Introduction to Cybersecurity',
            'description' => 'Learn the fundamentals of cybersecurity, encryption, and web security.',
            'instructor_id' => $instructor->id,
            'is_available' => true,
        ]);

        $course2 = \App\Models\Course::create([
            'title' => 'Secure Web Development',
            'description' => 'Build secure websites and learn how to defend against SQLi, XSS, and broken authentication.',
            'instructor_id' => $instructor->id,
            'is_available' => true,
        ]);

        // Seeding Assignments for Course 1
        $assignment1 = \App\Models\Assignment::create([
            'course_id' => $course1->id,
            'title' => 'Assignment 1: OpenSSL Certificates Setup',
            'description' => 'Implement OpenSSL certificate authority and server certificate for secure study domain.',
            'due_date' => now()->addDays(7),
        ]);

        $assignment2 = \App\Models\Assignment::create([
            'course_id' => $course1->id,
            'title' => 'Assignment 2: SQL Injection Defense',
            'description' => 'Analyze vulnerable code snippets and rewrite them using prepared statements.',
            'due_date' => now()->addDays(14),
        ]);

        // Enroll Student (John Doe) in both courses
        \App\Models\Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course1->id,
        ]);

        \App\Models\Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course2->id,
        ]);

        // Seed Submissions for John Doe
        $submission1 = \App\Models\Submission::create([
            'assignment_id' => $assignment1->id,
            'user_id' => $student->id,
            'content' => 'Here is my project submission for the OpenSSL configuration. The certificates are created successfully under certificates/ folder. Subject CN is www.secure-study.com and CA is Education Root.',
            'grade' => 95,
        ]);

        $submission2 = \App\Models\Submission::create([
            'assignment_id' => $assignment2->id,
            'user_id' => $student->id,
            'content' => 'I have reviewed all the code snippets. We must replace DB::raw() with bindings to prevent SQL Injection.',
            'grade' => null, // pending grade
        ]);

        // Seed Grade Review for Submission 1
        \App\Models\GradeReview::create([
            'submission_id' => $submission1->id,
            'user_id' => $student->id,
            'reason' => 'I believe I deserved 100/100 as I completed the bonus task successfully.',
            'status' => 'pending',
        ]);
    }
}
