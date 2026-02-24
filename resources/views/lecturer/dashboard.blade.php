@extends('layouts.lecturer')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Lecturer Dashboard</h2>
        <p class="text-muted">Welcome back, {{ Auth::user()->name }}!</p>
    </div>
</div>

<div class="row">
    <!-- Stat Cards -->
    <div class="col-lg-6 col-md-6 mb-4">
        <div class="card stat-card bg-gradient-info h-100">
            <div class="card-body">
                <div class="inner">
                    <h3>{{ $totalCourses }}</h3>
                    <p>My Assigned Courses</p>
                </div>
                <div class="icon">
                    <i class="bi bi-book-half"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-md-6 mb-4">
        <div class="card stat-card bg-gradient-success h-100">
            <div class="card-body">
                <div class="inner">
                    <h3>{{ $totalStudents }}</h3>
                    <p>Total Students Enrolled</p>
                </div>
                <div class="icon">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5 text-center">
                <div class="mb-4">
                    <i class="bi bi-journal-check text-primary" style="font-size: 4rem;"></i>
                </div>
                @if($lecturer)
                <h4>Department: {{ $lecturer->department }}</h4>
                <p class="text-muted mb-4">You can manage your courses and assign grades to enrolled students.</p>
                <a href="{{ route('lecturer.courses') }}" class="btn btn-primary px-4 py-2 fw-bold">Manage My Courses</a>
                @else
                <div class="alert alert-warning border-0 shadow-sm">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Your lecturer profile is not completely set up yet. Please contact the administrator.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection