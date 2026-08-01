<?php

namespace App\Http\Controllers;

use App\Models\WorkLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminWorkLocationController extends Controller
{
    public function index(): View
    {
        return view('admin.work-locations', ['locations' => WorkLocation::query()->latest()->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        WorkLocation::query()->create($this->validated($request));
        return back()->with('status', 'Lokasi kantor berhasil ditambahkan.');
    }

    public function update(Request $request, WorkLocation $workLocation): RedirectResponse
    {
        $workLocation->update($this->validated($request));
        return back()->with('status', 'Lokasi kantor berhasil diperbarui.');
    }

    public function destroy(WorkLocation $workLocation): RedirectResponse
    {
        if ($workLocation->attendances()->exists()) {
            return back()->withErrors(['location' => 'Lokasi ini sudah memiliki riwayat absensi dan tidak dapat dihapus. Nonaktifkan saja bila tidak digunakan.']);
        }
        $workLocation->delete();
        return back()->with('status', 'Lokasi kantor berhasil dihapus.');
    }

    public function toggle(WorkLocation $workLocation): RedirectResponse
    {
        $workLocation->update(['is_active' => ! $workLocation->is_active]);
        return back()->with('status', 'Status lokasi kantor berhasil diperbarui.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:10', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active', true)];
    }
}
