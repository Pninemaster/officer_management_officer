@extends('layouts.app')

@section('title', 'Officers')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Officers</h1>
        <a href="{{ route('officers.create') }}" class="btn btn-primary">Add Officer</a>
    </div>

    <form method="GET" action="{{ route('officers.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="search" value="{{ $search }}" class="form-control"
                placeholder="Search by officer name">
        </div>
        <div class="col-md-3">
            <select name="dept_id" class="form-select">
                <option value="">All departments</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->dept_id }}" @selected($deptId == $department->dept_id)>{{ $department->dept_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="gender" class="form-select">
                <option value="">All genders</option>
                @foreach (['Male', 'Female'] as $option)
                    <option value="{{ $option }}" @selected($gender === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="position" class="form-select">
                <option value="">All positions</option>
                @foreach ($positions as $option)
                    <option value="{{ $option }}" @selected($position === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('officers.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>Date of Birth</th>
                        <th>Hire Date</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($officers as $officer)
                        <tr>
                            <td>{{ $officer->officer_id }}</td>
                            <td>{{ $officer->officer_name }}</td>
                            <td>{{ $officer->email }}</td>
                            <td>{{ $officer->gender }}</td>
                            <td>{{ $officer->dob->format('d M Y') }}</td>
                            <td>{{ $officer->hire_date->format('d M Y') }}</td>
                            <td>{{ $officer->position }}</td>
                            <td>{{ $officer->department->dept_name }}</td>
                            <td>
                                <a href="{{ route('officers.edit', $officer) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('officers.destroy', $officer) }}" class="d-inline"
                                    onsubmit="return confirm('Delete this officer?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No officers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">
        {{ $officers->links() }}
    </div>
@endsection