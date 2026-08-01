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
        ->when(request('search'), function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        })
        ->when(request('status') === 'active', fn ($query) => $query->where('is_active', true))
        ->when(request('status') === 'inactive', fn ($query) => $query->where('is_active', false))
        ->latest()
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
            'email' => ['nullable', 'email', 'max:120'],
            'nik' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', 'string', 'max:120'],
            'division' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'pin' => ['required', 'string', 'min:4', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Employee::create([
            'employee_code' => strtoupper(trim($data['employee_code'])),
            'name'          => $data['name'],
            'email'         => $data['email'] ?? null,
            'nik'           => $data['nik'] ?? null,
            'position'      => $data['position'] ?? null,
            'division'      => $data['division'] ?? null,
            'phone'         => $data['phone'] ?? null,
            'pin_hash'      => Hash::make($data['pin']),
            'is_active'     => $request->boolean('is_active', true),
        ]);

        return redirect('/admin/karyawan')
            ->with('status', 'Karyawan baru berhasil ditambahkan.');
    }

    public function edit(Employee $employee): View
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $data = $request->validate([
            'employee_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('employees', 'employee_code')->ignore($employee->id),
            ],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:120'],
            'nik' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', 'string', 'max:120'],
            'division' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'pin' => ['nullable', 'string', 'min:4', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $employee->employee_code = strtoupper(trim($data['employee_code']));
        $employee->name = $data['name'];
        $employee->email = $data['email'] ?? null;
        $employee->nik = $data['nik'] ?? null;
        $employee->position = $data['position'] ?? null;
        $employee->division = $data['division'] ?? null;
        $employee->phone = $data['phone'] ?? null;
        $employee->is_active = $request->boolean('is_active');

        if (!empty($data['pin'])) {
            $employee->pin_hash = Hash::make($data['pin']);
        }

        $employee->save();

        return redirect('/admin/karyawan')
            ->with('status', 'Data karyawan berhasil diperbarui.');
    }

    // ==========================
    // AKTIFKAN KARYAWAN
    // ==========================
    public function activate(Employee $employee): RedirectResponse
    {
        $employee->update([
            'is_active' => true,
        ]);

        return redirect('/admin/karyawan')
            ->with('status', 'Karyawan berhasil diaktifkan.');
    }

    // ==========================
    // NONAKTIFKAN KARYAWAN
    // ==========================
    public function deactivate(Employee $employee): RedirectResponse
    {
        $employee->update([
            'is_active' => false,
        ]);

        return redirect('/admin/karyawan')
            ->with('status', 'Karyawan berhasil dinonaktifkan.');
    }

    // ==========================
    // HAPUS KARYAWAN
    // ==========================
    public function destroy(Employee $employee): RedirectResponse
    {
        // Hapus data absensi jika ada
        if (method_exists($employee, 'attendances')) {
            $employee->attendances()->delete();
        }

        // Hapus data karyawan
        $employee->delete();

        return redirect('/admin/karyawan')
            ->with('status', 'Karyawan berhasil dihapus.');
    }
}
