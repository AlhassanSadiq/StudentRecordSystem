<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Scholarship;
use Illuminate\Support\Facades\Mail;
use App\Mail\ScholarshipNotification;
use Illuminate\Support\Facades\Log;

class ScholarshipDetectorService
{
    public function checkEligibility(Student $student)
    {
        if ($student->cgpa >= 3.0 && !$student->scholarship_eligible) {
            $student->update(['scholarship_eligible' => true]);

            Scholarship::create([
                'student_id' => $student->id,
                'notified_at' => now(),
            ]);

            try {
                Mail::to($student->user->email)
                    ->cc($student->guardian_email)
                    ->send(new ScholarshipNotification($student));
            } catch (\Exception $e) {
                Log::error("Failed to send scholarship email for student {$student->id}: " . $e->getMessage());
            }
        } elseif ($student->cgpa < 3.0 && $student->scholarship_eligible) {
            $student->update(['scholarship_eligible' => false]);
        }
    }
}
