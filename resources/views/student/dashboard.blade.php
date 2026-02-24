@extends('layouts.student')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Student Dashboard</h2>
        <p class="text-muted">Welcome back, {{ Auth::user()->name }}!</p>
    </div>
</div>

@if($student)
<div class="row">
    <!-- Stat Cards -->
    <div class="col-lg-6 col-md-6 mb-4">
        <div class="card stat-card bg-gradient-info h-100">
            <div class="card-body">
                <div class="inner">
                    <h3>{{ number_format($student->cgpa, 2) }}</h3>
                    <p>Current CGPA</p>
                </div>
                <div class="icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-md-6 mb-4">
        <div class="card stat-card {{ $student->scholarship_eligible ? 'bg-gradient-success' : 'bg-gradient-warning' }} h-100">
            <div class="card-body">
                <div class="inner">
                    <h3>{{ $student->scholarship_eligible ? 'Eligible' : 'Not Eligible' }}</h3>
                    <p>Scholarship Status</p>
                </div>
                <div class="icon">
                    <i class="bi bi-award-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-transparent border-bottom px-4 py-3">
                <h5 class="mb-0 fw-bold">My Courses & Grades</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Course Info</th>
                                <th>Credit Units</th>
                                <th>Term</th>
                                <th>Score</th>
                                <th>Grade</th>
                                <th class="pe-4">Points</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enrollments as $enrollment)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $enrollment->course->title }}</div>
                                    <div class="text-muted small">{{ $enrollment->course->code }}</div>
                                </td>
                                <td>{{ $enrollment->course->credit_units }}</td>
                                <td>
                                    <div class="text-dark">{{ $enrollment->academic_year }}</div>
                                    <div class="text-muted small">Semester {{ $enrollment->semester }}</div>
                                </td>
                                <td>
                                    @if($enrollment->grade)
                                    <span class="badge bg-light text-dark border">{{ $enrollment->grade->score }}</span>
                                    @else
                                    <span class="badge bg-light text-muted border border-dashed">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($enrollment->grade)
                                    <span class="badge {{ $enrollment->grade->points >= 1.0 ? 'bg-success' : 'bg-danger' }}">{{ $enrollment->grade->grade }}</span>
                                    @else
                                    <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>
                                <td class="pe-4 fw-bold">
                                    @if($enrollment->grade)
                                    {{ number_format($enrollment->grade->points, 2) }}
                                    @else
                                    -
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-x fs-1 d-block mb-3 opacity-50"></i>
                                    <h5>No Enrolled Courses Found</h5>
                                    <p>You have not been enrolled in any courses yet.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="alert alert-warning border-0 shadow-sm p-4">
    <h4 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i> Profile Incomplete</h4>
    <p>Your student profile has not been completely set up by an administrator yet.</p>
    <hr>
    <p class="mb-0">Please contact the registry to associate your account with a valid student record.</p>
</div>
@endif
@endsection