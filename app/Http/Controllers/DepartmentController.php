<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('positions')->orderBy('name')->get();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:departments,name',
            'description' => 'nullable|string|max:255',
        ]);

        Department::create($request->only('name', 'description'));

        return redirect()->route('departments.index')->with('success', 'Department created successfully.');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:departments,name,' . $department->id,
            'description' => 'nullable|string|max:255',
        ]);

        $department->update($request->only('name', 'description'));

        return redirect()->route('departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        // Block deletion if positions are still assigned to this department
        if ($department->positions()->exists()) {
            return redirect()->route('departments.index')
                ->withErrors(['delete' => "Cannot delete \"{$department->name}\" — it still has positions assigned. Remove or reassign them first."]);
        }

        // Block deletion if employees are directly linked to this department
        if ($department->employees()->exists()) {
            return redirect()->route('departments.index')
                ->withErrors(['delete' => "Cannot delete \"{$department->name}\" — it still has employees assigned. Remove or reassign them first."]);
        }

        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Department deleted successfully.');
    }
}