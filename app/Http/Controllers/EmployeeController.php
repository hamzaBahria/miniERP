<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('department')->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees|unique:users',
            'phone' => 'nullable|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'password' => 'required|string|min:6|confirmed',
        ]);

        DB::transaction(function () use ($data) {
            Employee::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'department_id' => $data['department_id'],
            ]);

            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'EMPLOYE',
            ]);
        });

        return redirect()->route('employees.index')
                         ->with('success', 'Employe cree avec succes.');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::all();
        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $linkedUser = User::where('email', $employee->email)->first();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('employees', 'email')->ignore($employee->id),
                Rule::unique('users', 'email')->ignore($linkedUser?->id),
            ],
            'phone' => 'nullable|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'password' => ($linkedUser ? 'nullable' : 'required') . '|string|min:6|confirmed',
        ]);

        DB::transaction(function () use ($data, $employee, $linkedUser) {
            $employee->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'department_id' => $data['department_id'],
            ]);

            if ($linkedUser) {
                $update = [
                    'name' => $data['name'],
                    'email' => $data['email'],
                ];

                if (!empty($data['password'])) {
                    $update['password'] = Hash::make($data['password']);
                }

                $linkedUser->update($update);
            } else {
                User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'role' => 'EMPLOYE',
                ]);
            }
        });

        return redirect()->route('employees.index')
                         ->with('success', 'Employe mis a jour avec succes.');
    }

    public function destroy(Employee $employee)
    {
        DB::transaction(function () use ($employee) {
            User::where('email', $employee->email)->where('role', 'EMPLOYE')->delete();
            $employee->delete();
        });

        return redirect()->route('employees.index')
                         ->with('success', 'Employe supprime avec succes.');
    }
}
