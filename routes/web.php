<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Lecturer\DashboardController as LecturerDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;

use App\Http\Controllers\Admin\StudentController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/' . Auth::user()->role);
    }
    return redirect('/login');
});

Auth::routes();

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('students', \App\Http\Controllers\Admin\StudentController::class);
    Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);
    Route::resource('lecturers', \App\Http\Controllers\Admin\LecturerController::class);
    Route::resource('enrollments', \App\Http\Controllers\Admin\EnrollmentController::class)->except(['show', 'edit', 'update']);
});

Route::middleware(['auth', 'role:lecturer'])->prefix('lecturer')->group(function () {
    Route::get('/', [LecturerDashboardController::class, 'index'])->name('lecturer.dashboard');
    Route::get('/courses', [\App\Http\Controllers\Lecturer\GradeController::class, 'index'])->name('lecturer.courses');
    Route::get('/courses/{course}/grades', [\App\Http\Controllers\Lecturer\GradeController::class, 'show'])->name('lecturer.grades.show');
    Route::post('/courses/{course}/grades', [\App\Http\Controllers\Lecturer\GradeController::class, 'store'])->name('lecturer.grades.store');
});

Route::middleware(['auth', 'role:student'])->prefix('student')->group(function () {
    Route::get('/', [StudentDashboardController::class, 'index'])->name('student.dashboard');
});
