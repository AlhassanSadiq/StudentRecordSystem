@extends('layouts.admin')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Manage Lecturers</h2>
        <p class="text-muted mb-0">View, edit, or remove lecturer records.</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('lecturers.create') }}" class="btn btn-primary">Add New Lecturer</a>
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Assigned Courses</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lecturers as $lecturer)
                    <tr>
                        <td><strong>{{ $lecturer->name }}</strong></td>
                        <td>{{ $lecturer->user->email }}</td>
                        <td>{{ $lecturer->department }}</td>
                        <td><span class="badge bg-secondary">{{ $lecturer->courses()->count() }}</span></td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('lecturers.edit', $lecturer) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                <form action="{{ route('lecturers.destroy', $lecturer) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this lecturer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No lecturers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $lecturers->links() }}
        </div>
    </div>
</div>
@endsection