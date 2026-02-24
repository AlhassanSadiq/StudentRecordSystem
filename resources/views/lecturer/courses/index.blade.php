@extends('layouts.lecturer')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">My Assigned Courses</h2>
        <p class="text-muted">Select a course to input grades.</p>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    @forelse ($courses as $course)
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100 border-top border-warning border-4">
            <div class="card-body">
                <h5 class="card-title">{{ $course->code }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">{{ $course->title }}</h6>
                <p class="card-text mt-3">
                    <strong>Credit Units:</strong> {{ $course->credit_units }}<br>
                    <strong>Total Enrolled Students:</strong> <span class="badge bg-secondary">{{ $course->enrollments_count }}</span>
                </p>
            </div>
            <div class="card-footer bg-transparent border-top-0 d-grid">
                <a href="{{ route('lecturer.grades.show', $course) }}" class="btn btn-outline-primary">Manage Grades</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <h4>No courses assigned yet.</h4>
        <p>Please contact the administrator to assign courses to you.</p>
    </div>
    @endforelse
    @endsection