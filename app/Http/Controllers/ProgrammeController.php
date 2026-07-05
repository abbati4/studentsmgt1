<?php

namespace App\Http\Controllers;

use App\Models\Programme;
use App\Models\Department;
use App\Http\Requests\ProgrammeRequest;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    public function index()
    {
        $programmes = Programme::with('department.faculty')->paginate(15);
        return view('programmes.index', compact('programmes'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->get();
        return view('programmes.create', compact('departments'));
    }

    public function store(ProgrammeRequest $request)
    {
        Programme::create($request->validated());
        return redirect()->route('programmes.index')->with('success', 'Programme created.');
    }

    public function show(Programme $programme)
    {
        $programme->load('department.faculty');
        return view('programmes.show', compact('programme'));
    }

    public function edit(Programme $programme)
    {
        $departments = Department::where('is_active', true)->get();
        return view('programmes.edit', compact('programme', 'departments'));
    }

    public function update(ProgrammeRequest $request, Programme $programme)
    {
        $programme->update($request->validated());
        return redirect()->route('programmes.index')->with('success', 'Programme updated.');
    }

    public function destroy(Programme $programme)
    {
        $programme->delete();
        return redirect()->route('programmes.index')->with('success', 'Programme deleted.');
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        $programmes = Programme::with('department')
                               ->where('name', 'LIKE', "%{$search}%")
                               ->orWhere('code', 'LIKE', "%{$search}%")
                               ->limit(10)
                               ->get();
        return response()->json($programmes);
    }
}