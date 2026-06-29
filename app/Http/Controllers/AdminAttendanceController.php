<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceQrToken;
use App\Models\Employee;
use App\Models\WorkLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminAttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $selectedDate = Carbon::parse($data['date'] ?? today())->startOfDay();
        $employeesCount = Employee::query()->where('is_active', true)->count();
        $attendances = Attendance::query()
            ->with(['employee', 'workLocation'])
            ->whereDate('attendance_date', $selectedDate)
            ->latest('check_in_at')
            ->get();

        $locations = WorkLocation::query()
            ->where('is_active', true)
            ->with(['qrTokens' => fn ($query) => $query->where('expires_at', '>=', now())->latest()])
            ->get();

        foreach ($locations as $location) {
            if ($location->qrTokens->isEmpty()) {
                $location->qrTokens->push($this->createQrToken($location));
            }
        }

        $stats = [
            'present' => $attendances->whereIn('status', ['present', 'late'])->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'checked_out' => $attendances->whereNotNull('check_out_at')->count(),
            'missing' => max($employeesCount - $attendances->count(), 0),
        ];

        return view('admin.attendance', compact('attendances', 'locations', 'stats', 'employeesCount', 'selectedDate'));
    }

    public function refreshToken(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'work_location_id' => ['required', 'exists:work_locations,id'],
        ]);

        $location = WorkLocation::query()->findOrFail($data['work_location_id']);
        $this->createQrToken($location);

        return redirect('/admin/absensi')->with('status', 'Token QR baru berhasil dibuat.');
    }

    private function createQrToken(WorkLocation $location): AttendanceQrToken
    {
        return AttendanceQrToken::query()->create([
            'work_location_id' => $location->id,
            'token' => 'MR-' . Str::upper(Str::random(10)),
            'expires_at' => Carbon::now()->addHours(12),
        ]);
    }
}
