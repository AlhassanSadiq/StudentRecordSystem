<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $lecturer = \App\Models\Lecturer::where('user_id', auth()->id())->first();

        $totalCourses = 0;
        $totalStudents = 0;

        if ($lecturer) {
            $totalCourses = \App\Models\Course::where('lecturer_id', $lecturer->id)->count();

            // Count unique students enrolled in courses assigned to this lecturer
            $totalStudents = \App\Models\Enrollment::whereIn('course_id', function ($query) use ($lecturer) {
                $query->select('id')->from('courses')->where('lecturer_id', $lecturer->id);
            })->distinct('student_id')->count('student_id');
        }

        return view('lecturer.dashboard', compact('totalCourses', 'totalStudents', 'lecturer'));
    }
}
