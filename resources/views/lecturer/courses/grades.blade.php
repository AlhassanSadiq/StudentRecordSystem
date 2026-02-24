@extends('layouts.lecturer')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Manage Grades: {{ $course->code }}</h2>
        <h5 class="text-muted mb-0">{{ $course->title }} ({{ $course->credit_units }} Units)</h5>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('lecturer.courses') }}" class="btn btn-secondary mt-2">Back to Courses</a>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        @if($enrollments->count() > 0)
        <form action="{{ route('lecturer.grades.store', $course) }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Reg. No</th>
                            <th>Student Name</th>
                            <th>Level</th>
                            <th style="width: 15%;">Score (0-100)</th>
                            <th>Grade</th>
                            <th>Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($enrollments as $enrollment)
                        @php
                        $grade = $enrollment->grade;
                        @endphp
                        <tr>
                            <td>{{ $enrollment->student->registration_number }}</td>
                            <td>{{ $enrollment->student->full_name }}</td>
                            <td>{{ $enrollment->student->level }}</td>
                            <td>
                                <input type="number"
                                    name="grades[{{ $enrollment->id }}][score]"
                                    class="form-control text-center @error('grades.'.$enrollment->id.'.score') is-invalid @enderror"
                                    min="0" max="100"
                                    value="{{ old('grades.'.$enrollment->id.'.score', $grade ? $grade->score : '') }}">
                            </td>
                            <td><span class="badge {{ $grade ? ($grade->points >= 1.0 ? 'bg-success' : 'bg-danger') : 'bg-secondary' }}">{{ $grade ? $grade->grade : '-' }}</span></td>
                            <td>{{ $grade ? number_format($grade->points, 2) : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary px-4 py-2">Save Grades</button>
            </div>
        </form>
        @else
        <div class="text-center py-5 text-muted">
            <h5>No students are currently enrolled in this course.</h5>
        </div>
        @endif
    </div>
    @endsection