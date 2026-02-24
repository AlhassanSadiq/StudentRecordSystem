@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Edit Course: {{ $course->code }}</h2>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary mt-2">Back to List</a>
    </div>
    <h2>Edit Course: {{ $course->code }}</h2>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary mt-2">Back to List</a>
</div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="code" class="form-label">Course Code</label>
                    <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $course->code) }}" required>
                    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="credit_units" class="form-label">Credit Units</label>
                    <input type="number" min="1" max="10" class="form-control @error('credit_units') is-invalid @enderror" id="credit_units" name="credit_units" value="{{ old('credit_units', $course->credit_units) }}" required>
                    @error('credit_units') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Course Title</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $course->title) }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="lecturer_id" class="form-label">Assign Lecturer</label>
                <select class="form-select @error('lecturer_id') is-invalid @enderror" id="lecturer_id" name="lecturer_id">
                    <option value="">Unassigned</option>
                    @foreach($lecturers as $lecturer)
                    <option value="{{ $lecturer->id }}" {{ old('lecturer_id', $course->lecturer_id) == $lecturer->id ? 'selected' : '' }}>
                        {{ $lecturer->name }} ({{ $lecturer->department }})
                    </option>
                    @endforeach
                </select>
                @error('lecturer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-warning text-white py-2">Update Course</button>
            </div>
        </form>
    </div>
</div>
@endsection