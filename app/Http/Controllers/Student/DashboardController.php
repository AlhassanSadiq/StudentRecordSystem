<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', auth()->id())->first();

        $enrollments = collect();
        if ($student) {
            $enrollments = Enrollment::with(['course', 'grade'])
                ->where('student_id', $student->id)
                ->orderBy('academic_year', 'desc')
                ->orderBy('semester', 'desc')
                ->get();
        }

        return view('student.dashboard', compact('student', 'enrollments'));
    }
}
