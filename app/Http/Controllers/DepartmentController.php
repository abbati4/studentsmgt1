<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Faculty;
use App\Http\Requests\DepartmentRequest;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('faculty')->paginate(15);
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $faculties = Faculty::where('is_active', true)->get();
        return view('departments.create', compact('faculties'));
    }

    public function store(DepartmentRequest $request)
    {
        Department::create($request->validated());
        return redirect()->route('departments.index')->with('success', 'Department created.');
    }

    public function show(Department $department)
    {
        $department->load('faculty', 'programmes');
        return view('departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        $faculties = Faculty::where('is_active', true)->get();
        return view('departments.edit', compact('department', 'faculties'));
    }

    public function update(DepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());
        return redirect()->route('departments.index')->with('success', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department deleted.');
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        $departments = Department::with('faculty')
                                 ->where('name', 'LIKE', "%{$search}%")
                                 ->orWhere('code', 'LIKE', "%{$search}%")
                                 ->limit(10)
                                 ->get();
        return response()->json($departments);
    }
}