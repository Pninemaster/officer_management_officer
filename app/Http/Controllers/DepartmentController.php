<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('officers')
            ->orderBy('dept_id')
            ->get();

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'dept_name' => 'required|string|max:100|unique:departments',
            'manager_id' => 'nullable|integer|min:1',
            'location_id' => 'nullable|integer|min:1',
        ]);

        Department::create($data);

        return redirect()->route('departments.index')->with('success', 'Department added.');
    }

    public function edit(Department $department)
{
    return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'dept_name' => [
                'required', 'string', 'max:100',
                Rule::unique('departments')->ignore($department->dept_id, 'dept_id'),
            ],
            'manager_id' => 'nullable|integer|min:1',
            'location_id' => 'nullable|integer|min:1',
        ]);

        $department->update($data);

        return redirect()->route('departments.index')->with('success', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        if ($department->officers()->exists()) {
            return redirect()->route('departments.index')
                ->with('error', 'Cannot delete ' . $department->dept_name . ' because it still has officers.');
        }

        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Department deleted.');
    }
}