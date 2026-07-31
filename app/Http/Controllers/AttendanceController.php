<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceQrToken;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('employee_authenticated')) {
            return redirect('/absensi');
        }

        return view('attendance.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'employee_code' => ['required', 'string'],
            'pin' => ['required', 'string'],
        ]);

        $employee = Employee::query()
            ->where('employee_code', strtoupper(trim($credentials['employee_code'])))
            ->where('is_active', true)
            ->first();

        if (! $employee || ! $employee->pin_hash || ! Hash::check($credentials['pin'], $employee->pin_hash)) {
            return back()
                ->withErrors(['employee_code' => 'Kode karyawan atau PIN salah.'])
                ->onlyInput('employee_code');
        }

        $request->session()->regenerate();
        $request->session()->put('employee_authenticated', true);
        $request->session()->put('employee_id', $employee->id);

        return redirect()->intended('/absensi')->with('status', 'Berhasil login karyawan.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['employee_authenticated', 'employee_id']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/absensi/login')->with('status', 'Berhasil logout.');
    }

    public function show(): View
    {
        $employee = Employee::query()->findOrFail(session('employee_id'));
        $todayAttendance = Attendance::query()
            ->with('workLocation')
            ->where('employee_id', $employee->id)
            ->whereDate('attendance_date', today())
            ->first();

        return view('attendance.check', compact('employee', 'todayAttendance'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'qr_token' => ['required', 'string'],
            'action' => ['required', 'in:check_in,check_out'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['nullable', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $token = AttendanceQrToken::query()
            ->with('workLocation')
            ->where('token', strtoupper(trim($data['qr_token'])))
            ->where('expires_at', '>=', now())
            ->first();

        if (! $token || ! $token->workLocation || ! $token->workLocation->is_active) {
            return response()->json([
                'message' => 'Token QR tidak valid atau sudah kedaluwarsa.',
            ], 422);
        }

        $location = $token->workLocation;
        $distance = $this->distanceInMeters(
            (float) $data['latitude'],
            (float) $data['longitude'],
            (float) $location->latitude,
            (float) $location->longitude,
        );

        if ($distance > $location->radius_meters) {
            return response()->json([
                'message' => 'Lokasi kamu di luar radius ' . $location->radius_meters . ' meter dari ' . $location->name . '.',
                'distance' => round($distance),
            ], 422);
        }

        $employee = Employee::query()
            ->where('is_active', true)
            ->findOrFail($request->session()->get('employee_id'));
        $now = now();
        $attendance = Attendance::query()->firstOrNew([
            'employee_id' => $employee->id,
            'attendance_date' => today()->toDateString(),
        ]);

        if ($data['action'] === 'check_in') {
            if ($attendance->check_in_at) {
                return response()->json([
                    'message' => 'Kamu sudah check-in hari ini.',
                ], 422);
            }

            $attendance->fill([
                'work_location_id' => $location->id,
                'check_in_at' => $now,
                'check_in_latitude' => $data['latitude'],
                'check_in_longitude' => $data['longitude'],
                'check_in_accuracy' => isset($data['accuracy']) ? (int) $data['accuracy'] : null,
                'status' => $this->isLate($now, $location->start_time, $location->grace_minutes) ? 'late' : 'present',
                'note' => $data['note'] ?? null,
            ]);
        }

        if ($data['action'] === 'check_out') {
            if (! $attendance->exists || ! $attendance->check_in_at) {
                return response()->json([
                    'message' => 'Kamu perlu check-in dulu sebelum check-out.',
                ], 422);
            }

            if ($attendance->check_out_at) {
                return response()->json([
                    'message' => 'Kamu sudah check-out hari ini.',
                ], 422);
            }

            $attendance->fill([
                'work_location_id' => $location->id,
                'check_out_at' => $now,
                'check_out_latitude' => $data['latitude'],
                'check_out_longitude' => $data['longitude'],
                'check_out_accuracy' => isset($data['accuracy']) ? (int) $data['accuracy'] : null,
                'note' => $data['note'] ?? $attendance->note,
            ]);
        }

        $attendance->save();

        return response()->json([
            'message' => $data['action'] === 'check_in' ? 'Check-in berhasil disimpan.' : 'Check-out berhasil disimpan.',
            'status' => $attendance->status,
            'checked_out' => (bool) $attendance->check_out_at,
            'time' => $now->format('H:i'),
            'distance' => round($distance),
        ]);
    }

    private function isLate(Carbon $now, string $startTime, int $graceMinutes): bool
    {
        $deadline = Carbon::parse(today()->toDateString() . ' ' . $startTime)->addMinutes($graceMinutes);

        return $now->greaterThan($deadline);
    }

    private function distanceInMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000;
        $latFrom = deg2rad($lat1);
        $latTo = deg2rad($lat2);
        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $angle = 2 * asin(sqrt(
            sin($latDelta / 2) ** 2 +
            cos($latFrom) * cos($latTo) * sin($lonDelta / 2) ** 2
        ));

        return $angle * $earthRadius;
    }
}
