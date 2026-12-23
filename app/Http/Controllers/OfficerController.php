<?php

namespace App\Http\Controllers;

use App\Models\Officer;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OfficerController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $deptId = $request->query('dept_id');
        $gender = $request->query('gender');
        $position = $request->query('position');

        $officers = Officer::with('department')
            ->when($search !== '', fn ($q) => $q->where('officer_name', 'like', '%' . $search . '%'))
            ->when($deptId, fn ($q) => $q->where('dept_id', $deptId))
            ->when($gender, fn ($q) => $q->where('gender', $gender))
            ->when($position, fn ($q) => $q->where('position', $position))
            ->orderBy('officer_id')
            ->paginate(9)
            ->withQueryString();

        $departments = Department::orderBy('dept_name')->get();
        $positions = Officer::distinct()->orderBy('position')->pluck('position');

        return view('officers.index', compact(
            'officers', 'departments', 'positions', 'search', 'deptId', 'gender', 'position'
        ));
    }

    public function create()
    {
        $departments = Department::orderBy('dept_name')->get();

        return view('officers.create', compact('departments'));
    }

    public function store(Request $request)
    {
        Officer::create($request->validate($this->rules()));

        return redirect()->route('officers.index')->with('success', 'Officer added.');
    }

    public function edit(Officer $officer)
    {
        $departments = Department::orderBy('dept_name')->get();

        return view('officers.edit', compact('officer', 'departments'));
    }

    public function update(Request $request, Officer $officer)
    {
        $officer->update($request->validate($this->rules($officer)));

        return redirect()->route('officers.index')->with('success', 'Officer updated.');
    }

    public function destroy(Officer $officer)
    {
        $officer->delete();

        return redirect()->route('officers.index')->with('success', 'Officer deleted.');
    }

    private function rules(?Officer $officer = null): array
    {
        return [
            'officer_name' => 'required|string|max:100',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('officers')->ignore($officer?->officer_id, 'officer_id'),
            ],
            'gender' => 'required|in:Male,Female',
            'dob' => 'required|date|before:today',
            'hire_date' => 'required|date|after:dob|before_or_equal:today',
            'position' => 'required|string|max:100',
            'dept_id' => 'required|exists:departments,dept_id',
            'description' => 'nullable|string|max:1000',
        ];
    }
}