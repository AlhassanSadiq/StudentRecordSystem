@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Edit Student: {{ $student->full_name }}</h2>
        <a href="{{ route('students.index') }}" class="btn btn-secondary mt-2">Back to List</a>
    </div>
    <h2>Edit Student: {{ $student->full_name }}</h2>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mt-2">Back to List</a>
</div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name', $student->full_name) }}" required>
                    @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="registration_number" class="form-label">Registration Number</label>
                    <input type="text" class="form-control @error('registration_number') is-invalid @enderror" id="registration_number" name="registration_number" value="{{ old('registration_number', $student->registration_number) }}" required>
                    @error('registration_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" class="form-control @error('department') is-invalid @enderror" id="department" name="department" value="{{ old('department', $student->department) }}" required>
                    @error('department') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="level" class="form-label">Level</label>
                    <select class="form-select @error('level') is-invalid @enderror" id="level" name="level" required>
                        <option value="">Select Level</option>
                        <option value="100" {{ old('level', $student->level) == '100' ? 'selected' : '' }}>100</option>
                        <option value="200" {{ old('level', $student->level) == '200' ? 'selected' : '' }}>200</option>
                        <option value="300" {{ old('level', $student->level) == '300' ? 'selected' : '' }}>300</option>
                        <option value="400" {{ old('level', $student->level) == '400' ? 'selected' : '' }}>400</option>
                        <option value="500" {{ old('level', $student->level) == '500' ? 'selected' : '' }}>500</option>
                    </select>
                    @error('level') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="email" class="form-label">Student Email Address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $student->user->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="guardian_name" class="form-label">Guardian Name</label>
                    <input type="text" class="form-control @error('guardian_name') is-invalid @enderror" id="guardian_name" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}" required>
                    @error('guardian_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="guardian_email" class="form-label">Guardian Email Address</label>
                    <input type="email" class="form-control @error('guardian_email') is-invalid @enderror" id="guardian_email" name="guardian_email" value="{{ old('guardian_email', $student->guardian_email) }}" required>
                    @error('guardian_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-4">
            <h5 class="mb-3">Update Authentication (Leave blank to keep unchanged)</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-warning text-white py-2">Update Student Record</button>
            </div>
        </form>
    </div>
</div>
@endsection