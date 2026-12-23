@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h1 class="h4 mb-0">Edit Department</h1></div>
            <div class="card-body">
                <form method="POST" action="{{ route('departments.update', $department) }}">
                    @csrf
                    @method('PUT')

                    @foreach (['dept_name' => ['Department Name', 'text'], 'manager_id' => ['Manager ID (optional)', 'number'], 'location_id' => ['Location ID (optional)', 'number']] as $field => [$label, $type])
                        <div class="mb-3">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}"
                                   value="{{ old($field, $department->$field) }}"
                                   class="form-control @error($field) is-invalid @enderror">
                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('departments.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection