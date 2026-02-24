<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Grade;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index()
    {
        $lecturer = Auth::user()->lecturer;
        $courses = Course::where('lecturer_id', $lecturer->id)->withCount('enrollments')->get();
        return view('lecturer.courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        if ($course->lecturer_id !== Auth::user()->lecturer->id) {
            abort(403, 'Unauthorized access to this course.');
        }

        $enrollments = Enrollment::where('course_id', $course->id)->with(['student', 'grade'])->get();
        return view('lecturer.courses.grades', compact('course', 'enrollments'));
    }

    public function store(Request $request, Course $course)
    {
        if ($course->lecturer_id !== Auth::user()->lecturer->id) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*.score' => 'nullable|integer|min:0|max:100',
        ]);

        $studentIds = [];

        foreach ($validated['grades'] as $enrollment_id => $data) {
            $score = $data['score'];

            if ($score !== null) {
                $gradeLetter = 'F';
                $points = 0.00;

                if ($score >= 70) {
                    $gradeLetter = 'A';
                    $points = 5.00;
                } elseif ($score >= 60) {
                    $gradeLetter = 'B';
                    $points = 4.00;
                } elseif ($score >= 50) {
                    $gradeLetter = 'C';
                    $points = 3.00;
                } elseif ($score >= 45) {
                    $gradeLetter = 'D';
                    $points = 2.00;
                } elseif ($score >= 40) {
                    $gradeLetter = 'E';
                    $points = 1.00;
                }

                $grade = Grade::updateOrCreate(
                    ['enrollment_id' => $enrollment_id],
                    ['score' => $score, 'grade' => $gradeLetter, 'points' => $points]
                );

                $studentIds[$grade->enrollment->student_id] = $grade->enrollment->student_id;
            }
        }

        // Trigger GPA recalculation logic
        foreach ($studentIds as $studentId) {
            app(\App\Services\GPACalculatorService::class)->recalculateCGPA(\App\Models\Student::find($studentId));
        }

        return back()->with('success', 'Grades updated successfully.');
    }
}
