<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $eligibleStudents = Student::where('scholarship_eligible', true)->count();

        $gpaData = [
            '4.5 - 5.0 (First Class)' => Student::whereBetween('cgpa', [4.5, 5.0])->count(),
            '3.5 - 4.49 (Second Upper)' => Student::whereBetween('cgpa', [3.5, 4.49])->count(),
            '2.5 - 3.49 (Second Lower)' => Student::whereBetween('cgpa', [2.5, 3.49])->count(),
            '1.5 - 2.49 (Third Class)' => Student::whereBetween('cgpa', [1.5, 2.49])->count(),
            '0.0 - 1.49 (Fail)' => Student::whereBetween('cgpa', [0.0, 1.49])->count(),
        ];

        return view('admin.dashboard', compact('totalStudents', 'totalCourses', 'eligibleStudents', 'gpaData'));
    }
}
