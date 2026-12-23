@extends('layouts.app')

@section('title', 'Departments')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Departments</h1>
        <a href="{{ route('departments.create') }}" class="btn btn-primary">Add Department</a>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Department Name</th>
                        <th>Manager ID</th>
                        <th>Location ID</th>
                        <th>Officers</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td>{{ $department->dept_id }}</td>
                            <td>{{ $department->dept_name }}</td>
                            <td>{{ $department->manager_id ?? '-' }}</td>
                            <td>{{ $department->location_id ?? '-' }}</td>
                            <td>{{ $department->officers_count }}</td>
                            <td>
                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('departments.destroy', $department) }}" class="d-inline"
                                    onsubmit="return confirm('Delete this department?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No departments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection