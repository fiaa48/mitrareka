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
    $sortBy = request('sort_by', 'created_at');
    $sortDir = request('sort_dir', 'desc');
    $allowedSorts = ['employee_code', 'name', 'created_at'];
    if (!in_array($sortBy, $allowedSorts)) {
        $sortBy = 'created_at';
    }
    if (!in_array($sortDir, ['asc', 'desc'])) {
        $sortDir = 'desc';
    }

    $employees = Employee::query()
        ->withCount('attendances')
        ->when(request('search'), function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        })
        ->when(request('status') === 'active', fn ($query) => $query->where('is_active', true))
        ->when(request('status') === 'inactive', fn ($query) => $query->where('is_active', false))
        ->orderBy($sortBy, $sortDir)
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
            'username' => ['nullable', 'string', 'max:120', 'unique:employees,username'],
            'name' => ['required', 'string', 'max:120'],
            'gender' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'email' => ['nullable', 'email', 'max:120'],
            'nik' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', 'string', 'max:120'],
            'division' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'pin' => ['required', 'string', 'min:4', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Employee::create([
            'employee_code' => strtoupper(trim($data['employee_code'])),
            'username'      => $data['username'] ?? null,
            'name'          => $data['name'],
            'gender'        => $data['gender'] ?? null,
            'email'         => $data['email'] ?? null,
            'nik'           => $data['nik'] ?? null,
            'position'      => $data['position'] ?? null,
            'division'      => $data['division'] ?? null,
            'phone'         => $data['phone'] ?? null,
            'address'       => $data['address'] ?? null,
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
            'username' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('employees', 'username')->ignore($employee->id),
            ],
            'name' => ['required', 'string', 'max:120'],
            'gender' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'email' => ['nullable', 'email', 'max:120'],
            'nik' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', 'string', 'max:120'],
            'division' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'pin' => ['nullable', 'string', 'min:4', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $employee->employee_code = strtoupper(trim($data['employee_code']));
        $employee->username = $data['username'] ?? null;
        $employee->name = $data['name'];
        $employee->gender = $data['gender'] ?? null;
        $employee->email = $data['email'] ?? null;
        $employee->nik = $data['nik'] ?? null;
        $employee->position = $data['position'] ?? null;
        $employee->division = $data['division'] ?? null;
        $employee->phone = $data['phone'] ?? null;
        $employee->address = $data['address'] ?? null;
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
