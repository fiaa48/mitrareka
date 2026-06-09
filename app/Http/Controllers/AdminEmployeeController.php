<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminEmployeeController extends Controller
{
    public function index(): View
    {
        $employees = Employee::query()
            ->withCount('attendances')
            ->orderBy('employee_code')
            ->get();

        return view('admin.employees.index', compact('employees'));
    }

    public function create(): View
    {
        return view('admin.employees.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_code' => ['required', 'string', 'max:30', 'unique:employees,employee_code'],
            'name' => ['required', 'string', 'max:120'],
            'position' => ['nullable', 'string', 'max:120'],
            'pin' => ['required', 'string', 'min:4', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Employee::query()->create([
            'employee_code' => strtoupper(trim($data['employee_code'])),
            'name' => $data['name'],
            'position' => $data['position'] ?? null,
            'pin_hash' => Hash::make($data['pin']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect('/admin/karyawan')->with('status', 'Karyawan baru berhasil ditambahkan.');
    }

    public function edit(Employee $employee): View
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $data = $request->validate([
            'employee_code' => ['required', 'string', 'max:30', Rule::unique('employees', 'employee_code')->ignore($employee->id)],
            'name' => ['required', 'string', 'max:120'],
            'position' => ['nullable', 'string', 'max:120'],
            'pin' => ['nullable', 'string', 'min:4', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $employee->fill([
            'employee_code' => strtoupper(trim($data['employee_code'])),
            'name' => $data['name'],
            'position' => $data['position'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        if (! empty($data['pin'])) {
            $employee->pin_hash = Hash::make($data['pin']);
        }

        $employee->save();

        return redirect('/admin/karyawan')->with('status', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->update(['is_active' => false]);

        return redirect('/admin/karyawan')->with('status', 'Karyawan dinonaktifkan.');
    }
}
