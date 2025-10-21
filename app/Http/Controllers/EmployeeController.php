<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index() {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function create() {
        return view('employees.create');
    }

    public function store(Request $request) {
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
        ]);
        Employee::create($request->all());
        return redirect()->route('employees.index')->with('success', 'Employee toegevoegd!');
    }

    public function show(Employee $employee) {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee) {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee) {
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
        ]);
        $employee->update($request->all());
        return redirect()->route('employees.show', $employee)->with('success', 'Employee bijgewerkt!');
    }

    public function destroy(Employee $employee) {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee verwijderd!');
    }
}
