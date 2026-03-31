@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Student Profile</h2>
    </div>
    <h2>Student Profile</h2>
</div>
<div class="col-md-4 text-end">
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning text-white ms-2">Edit Details</a>
</div>
</div>

<div class="row">
    <!-- Student Information Card -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Basic Details</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4 mt-3">
                    <div class="bg-light rounded-circle border d-inline-block p-4">
                        <i class="fs-1 text-secondary">🧑‍🎓</i>
                    </div>
                    <h4 class="mt-3">{{ $student->full_name }}</h4>
                    <p class="text-muted">{{ $student->registration_number }}</p>
                </div>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Department</strong></span>
                        <span>{{ $student->department }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Level</strong></span>
                        <span>{{ $student->level }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Student Email</strong></span>
                        <span>{{ $student->user->email }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Guardian Name</strong></span>
                        <span>{{ $student->guardian_name }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><strong>Guardian Email</strong></span>
                        <span>{{ $student->guardian_email }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Academic Performance Card -->
    <div class="col-md-8 mb-4">
        <div class="card shadow-sm mb-4 h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Academic Performance</h5>
            </div>
            <div class="card-body">
                <div class="row text-center mt-3">
                    <div class="col-md-6 mb-3 border-end">
                        <h6 class="text-muted text-uppercase">Cumulative GPA</h6>
                        <h1 class="display-4 fw-bold {{ $student->cgpa >= 3.0 ? 'text-success' : 'text-primary' }}">{{ number_format($student->cgpa, 2) }} / 5.00</h1>
                    </div>
                    <div class="col-md-6 mb-3 d-flex flex-column justify-content-center align-items-center">
                        <h6 class="text-muted text-uppercase">Scholarship Status</h6>
                        @if ($student->scholarship_eligible)
                        <div class="badge bg-success p-3 fs-5 rounded-pill mt-2">
                            Eligible <i class="ms-1">🎓</i>
                        </div>
                        @else
                        <div class="badge bg-secondary p-3 fs-5 rounded-pill mt-2">
                            Not Eligible
                        </div>
                        @endif
                    </div>
                </div>

                <hr>

                <h5 class="mt-4 mb-3">Course Enrollments</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Course Code</th>
                                <th>Title</th>
                                <th>Semester</th>
                                <th>Year</th>
                                <th>Units</th>
                                <th>Score</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($student->enrollments as $enrollment)
                            <tr>
                                <td>{{ $enrollment->course->code }}</td>
                                <td>{{ $enrollment->course->title }}</td>
                                <td>{{ $enrollment->semester }}</td>
                                <td>{{ $enrollment->academic_year }}</td>
                                <td>{{ $enrollment->course->credit_units }}</td>
                                <td>{{ $enrollment->grade ? $enrollment->grade->score : 'N/A' }}</td>
                                <td><strong>{{ $enrollment->grade ? $enrollment->grade->grade : 'N/A' }}</strong></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No courses enrolled yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection