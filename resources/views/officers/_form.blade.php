@foreach (['officer_name' => ['Name', 'text'], 'email' => ['Email', 'email'], 'dob' => ['Date of Birth', 'date'], 'hire_date' => ['Hire Date', 'date'], 'position' => ['Position', 'text']] as $field => [$label, $type])
    @php
        $current = isset($officer) ? $officer->$field : null;
        if ($type === 'date') $current = $current?->format('Y-m-d');
    @endphp
    <div class="mb-3">
        <label for="{{ $field }}" class="form-label">{{ $label }}</label>
        <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}"
               value="{{ old($field, $current) }}"
               class="form-control @error($field) is-invalid @enderror">
        @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
@endforeach

<div class="mb-3">
    <label for="gender" class="form-label">Gender</label>
    <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
        <option value="">Select gender</option>
        @foreach (['Male', 'Female'] as $gender)
            <option value="{{ $gender }}" @selected(old('gender', $officer->gender ?? '') === $gender)>{{ $gender }}</option>
        @endforeach
    </select>
    @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="dept_id" class="form-label">Department</label>
    <select id="dept_id" name="dept_id" class="form-select @error('dept_id') is-invalid @enderror">
        <option value="">Select department</option>
        @foreach ($departments as $department)
            <option value="{{ $department->dept_id }}" @selected(old('dept_id', $officer->dept_id ?? '') == $department->dept_id)>{{ $department->dept_name }}</option>
        @endforeach
    </select>
    @error('dept_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description (optional)</label>
    <textarea id="description" name="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $officer->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>