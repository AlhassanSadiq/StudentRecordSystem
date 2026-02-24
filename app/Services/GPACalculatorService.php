<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Enrollment;

class GPACalculatorService
{
    public function recalculateCGPA(Student $student)
    {
        $enrollments = Enrollment::where('student_id', $student->id)
            ->whereHas('grade')
            ->with(['course', 'grade'])
            ->get();

        if ($enrollments->isEmpty()) {
            return;
        }

        $totalCreditUnits = 0;
        $totalQualityPoints = 0;

        foreach ($enrollments as $enrollment) {
            $cu = $enrollment->course->credit_units;
            $pt = $enrollment->grade->points;

            $totalCreditUnits += $cu;
            $totalQualityPoints += ($cu * $pt);
        }

        $cgpa = $totalCreditUnits > 0 ? ($totalQualityPoints / $totalCreditUnits) : 0.00;

        $student->update(['cgpa' => round($cgpa, 2)]);

        app(ScholarshipDetectorService::class)->checkEligibility($student);
    }
}
