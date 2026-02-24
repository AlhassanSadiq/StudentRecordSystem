<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $lecturerUser = \App\Models\User::factory()->create([
            'name' => 'Mal. JUMARE',
            'email' => 'lecturer@example.com',
            'role' => 'lecturer',
        ]);

        $lecturer = \App\Models\Lecturer::create([
            'user_id' => $lecturerUser->id,
            'name' => $lecturerUser->name,
            'department' => 'Computer Science',
        ]);

        $course = \App\Models\Course::create([
            'code' => 'CSC101',
            'title' => 'Introduction to Programming',
            'credit_units' => 3,
            'lecturer_id' => $lecturer->id,
        ]);

        \App\Models\Course::create([
            'code' => 'CSC201',
            'title' => 'Computer Science',
            'credit_units' => 3,
            'lecturer_id' => $lecturer->id,
        ]);

        \App\Models\Course::create([
            'code' => 'IFT201',
            'title' => 'Information Technologies',
            'credit_units' => 3,
            'lecturer_id' => $lecturer->id,
        ]);

        \App\Models\Course::create([
            'code' => 'CYB201',
            'title' => 'Cyber Security',
            'credit_units' => 3,
            'lecturer_id' => $lecturer->id,
        ]);

        $studentUser = \App\Models\User::factory()->create([
            'name' => 'Jane Doe',
            'email' => 'student@example.com',
            'role' => 'student',
        ]);

        $student = \App\Models\Student::create([
            'user_id' => $studentUser->id,
            'full_name' => $studentUser->name,
            'registration_number' => 'REG2026/001',
            'department' => 'Computer Science',
            'level' => '100',
            'guardian_email' => 'guardian@example.com',
        ]);

        \App\Models\Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'semester' => '1',
            'academic_year' => '2025/2026',
        ]);
    }
}
