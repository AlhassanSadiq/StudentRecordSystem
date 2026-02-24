@extends('layouts.admin')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Manage Enrollments</h2>
        <p class="text-muted mb-0">View, assign, or remove student course enrollments.</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">New Enrollment</a>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Student Name (Reg No)</th>
                        <th>Course (Code)</th>
                        <th>Semester</th>
                        <th>Academic Year</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                    <tr>
                        <td><strong>{{ $enrollment->student->full_name }}</strong> <br><small class="text-muted">{{ $enrollment->student->registration_number }}</small></td>
                        <td>{{ $enrollment->course->title }} <br><small class="text-muted">{{ $enrollment->course->code }}</small></td>
                        <td>{{ $enrollment->semester }}</td>
                        <td>{{ $enrollment->academic_year }}</td>
                        <td>
                            <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING: Removing this enrollment will also permanently delete any grades associated with it. Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No course enrollments found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $enrollments->links() }}
        </div>
    </div>
</div>
@endsection