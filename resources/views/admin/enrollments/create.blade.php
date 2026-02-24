@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">New Enrollment</h2>
        <a href="{{ route('enrollments.index') }}" class="btn btn-secondary mt-2">Back to List</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">

        @if ($errors->has('enrollment_error'))
        <div class="alert alert-danger mb-4">
            {{ $errors->first('enrollment_error') }}
        </div>
        @endif

        <form action="{{ route('enrollments.store') }}" method="POST">
            @csrf

            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="student_id" class="form-label">Select Student</label>
                    <select class="form-select @error('student_id') is-invalid @enderror" id="student_id" name="student_id" required>
                        <option value="" disabled selected>-- Choose Student --</option>
                        @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->full_name }} ({{ $student->registration_number }})
                        </option>
                        @endforeach
                    </select>
                    @error('student_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="course_id" class="form-label">Select Course</label>
                    <select class="form-select @error('course_id') is-invalid @enderror" id="course_id" name="course_id" required>
                        <option value="" disabled selected>-- Choose Course --</option>
                        @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->code }} - {{ $course->title }}
                        </option>
                        @endforeach
                    </select>
                    @error('course_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="semester" class="form-label">Semester</label>
                    <select class="form-select @error('semester') is-invalid @enderror" id="semester" name="semester" required>
                        <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>1st Semester</option>
                        <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>2nd Semester</option>
                    </select>
                    @error('semester')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="academic_year" class="form-label">Academic Year</label>
                    <input type="text" class="form-control @error('academic_year') is-invalid @enderror" id="academic_year" name="academic_year" placeholder="e.g., 2024/2025" value="{{ old('academic_year', date('Y').'/'.(date('Y')+1)) }}" required>
                    @error('academic_year')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary py-2 text-uppercase fw-bold">Assign Course</button>
            </div>
        </form>
    </div>
</div>
@endsection