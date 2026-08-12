<?php

// namespace App\Http\Controllers;

// use App\Models\Attendance;
// use App\Models\AttendanceQrToken;
// use App\Models\Employee;
// use App\Models\WorkLocation;
// use Illuminate\Http\JsonResponse;
// use Illuminate\Http\RedirectResponse;
// use Illuminate\Http\Request;
// use Illuminate\Support\Carbon;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Validation\Rule;
// use Illuminate\View\View;
// use App\Services\AdminNotificationService;

// class AttendanceController extends Controller
// {
//     public function showLogin(Request $request): View|RedirectResponse
//     {
//         return $request->session()->get('employee_authenticated') ? redirect()->route('attendance.dashboard') : view('attendance.login');
//     }

//     public function login(Request $request): RedirectResponse
//     {
//         $data = $request->validate(['login' => ['required', 'string'], 'pin' => ['required', 'string']]);
//         $login = trim($data['login']);
//         $employee = Employee::query()->where('is_active', true)->where(fn ($query) => $query->where('email', $login)->orWhere('username', $login))->first();
//         if (! $employee || ! $employee->pin_hash || ! Hash::check($data['pin'], $employee->pin_hash)) {
//             return back()->withErrors(['login' => 'Email/Username atau PIN salah.'])->onlyInput('login');
//         }
//         $request->session()->regenerate();
//         $request->session()->put('employee_authenticated', true);
//         $request->session()->put('employee_id', $employee->id);

//         return redirect()->route('attendance.dashboard');
//     }

//     public function logout(Request $request): RedirectResponse
//     {
//         $request->session()->forget(['employee_authenticated', 'employee_id']);
//         $request->session()->invalidate();
//         $request->session()->regenerateToken();

//         return redirect()->route('attendance.login')->with('status', 'Berhasil logout.');
//     }

//     public function show(): View
//     {
//         $employee = $this->employee();
//         $todayAttendance = $this->todayAttendance($employee);

//         return view('attendance.dashboard', compact('employee', 'todayAttendance'));
//     }

//     public function office(): View
//     {
//         $employee = $this->employee();
//         $todayAttendance = $this->todayAttendance($employee);

//         return view('attendance.check', compact('employee', 'todayAttendance'));
//     }

//     public function method(): View
//     {
//         return view('attendance.method', ['employee' => $this->employee()]);
//     }

//     public function history(Request $request): View
//     {
//         $employee = $this->employee();
//         $month = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month'] ?? now('Asia/Jakarta')->format('Y-m');
//         $attendances = $employee->attendances()->with('workLocation')->where('attendance_date', 'like', $month.'%')->latest('attendance_date')->get();

//         return view('attendance.history', compact('employee', 'attendances', 'month'));
//     }

//     public function profile(): View
//     {
//         return view('attendance.profile', ['employee' => $this->employee()]);
//     }

//     public function updateProfile(Request $request): RedirectResponse
//     {
//         $employee = $this->employee();

//         if (blank($request->input('password'))) {
//             $request->request->remove('password_confirmation');
//         }

//         $data = $request->validate([
//             'username' => ['nullable', 'string', 'max:50', Rule::unique('employees', 'username')->ignore($employee->id)],
//             'photo' => ['nullable', 'image', 'max:5120'],
//             'current_password' => ['nullable', 'string', 'required_with:password'],
//             'password' => ['nullable', 'string', 'min:4', 'max:100', 'confirmed'],
//         ]);

//         if (filled($data['password'] ?? null)) {
//             if (! $employee->pin_hash || ! Hash::check($data['current_password'] ?? '', $employee->pin_hash)) {
//                 return back()->withErrors(['current_password' => 'Password lama tidak sesuai.'])->withInput();
//             }
//             $data['pin_hash'] = Hash::make($data['password']);
//         }

//         if ($request->hasFile('photo')) {
//             $data['photo_path'] = $request->file('photo')->store('employee-profiles', 'public');
//         }

//         unset($data['photo'], $data['password'], $data['current_password']);
//         $employee->update($data);

//         return back()->with('status', 'Profil berhasil diperbarui.');
//     }

//     public function store(Request $request): JsonResponse
//     {
//         $data = $request->validate(['qr_token' => ['required', 'string'], 'action' => ['required', 'in:check_in,check_out'], 'latitude' => ['required', 'numeric', 'between:-90,90'], 'longitude' => ['required', 'numeric', 'between:-180,180'], 'accuracy' => ['nullable', 'numeric', 'min:0'], 'note' => ['nullable', 'string', 'max:500']]);
//         $token = AttendanceQrToken::query()
//             ->where('token', strtoupper(trim($data['qr_token'])))
//             ->where('is_active', true)
//             ->first();
//         if (! $token) {
//             return response()->json(['message' => 'QR absensi tidak valid.'], 422);
//         }
//         $now = now('Asia/Jakarta');
//         if ($message = $this->attendanceWindowMessage($data['action'], $now)) {
//             return response()->json(['message' => $message], 422);
//         }
//         $matchedLocation = WorkLocation::query()->where('is_active', true)->get()
//             ->map(function (WorkLocation $location) use ($data) {
//                 $location->attendance_distance = $this->distanceInMeters((float) $data['latitude'], (float) $data['longitude'], (float) $location->latitude, (float) $location->longitude);
//                 return $location;
//             })
//             ->filter(fn (WorkLocation $location) => $location->attendance_distance <= $location->radius_meters)
//             ->sortBy('attendance_distance')
//             ->first();

//         if (! $matchedLocation) {
//             return response()->json(['message' => 'Lokasi kamu berada di luar area kantor.', 'distance' => null], 422);
//         }

//         return $this->saveAttendance($this->employee(), $data, $now, $matchedLocation, 'office', null, null, null, round($matchedLocation->attendance_distance));
//     }

//     public function fieldStore(Request $request): JsonResponse
//     {
//         $data = $request->validate(['action' => ['required', 'in:check_in,check_out'], 'latitude' => ['required', 'numeric', 'between:-90,90'], 'longitude' => ['required', 'numeric', 'between:-180,180'], 'accuracy' => ['nullable', 'numeric', 'min:0'], 'address' => ['nullable', 'string', 'max:500'], 'activity' => ['required', 'string', 'max:1000'], 'selfie' => ['required', 'image', 'max:5120']]);
//         // Relasi lokasi kantor tetap diperlukan oleh skema database, tetapi titik absensi
//         // lapangan disimpan dari GPS perangkat pada kolom latitude/longitude dan address.
//         $location = WorkLocation::query()->where('is_active', true)->first();
//         if (! $location) {
//             return response()->json(['message' => 'Lokasi kantor belum dikonfigurasi oleh admin.'], 422);
//         }
//         $now = now('Asia/Jakarta');
//         if ($message = $this->attendanceWindowMessage($data['action'], $now)) {
//             return response()->json(['message' => $message], 422);
//         }
//         $path = $request->file('selfie')->store('attendance-selfies', 'public');

//         return $this->saveAttendance($this->employee(), $data, $now, $location, 'field', $path, $data['address'] ?? null, $data['activity'], null);
//     }

//     private function saveAttendance(Employee $employee, array $data, Carbon $now, WorkLocation $location, string $method, ?string $selfie, ?string $address, ?string $activity, ?int $distance): JsonResponse
//     {
//         $attendance = Attendance::query()->firstOrNew(['employee_id' => $employee->id, 'attendance_date' => $now->toDateString()]);
//         if ($data['action'] === 'check_in') {
//             if ($attendance->check_in_at) {
//                 return response()->json(['message' => 'Anda sudah melakukan absen masuk hari ini.'], 422);
//             }
//             $attendance->fill(['work_location_id' => $location->id, 'check_in_at' => $now, 'check_in_method' => $method, 'check_in_latitude' => $data['latitude'], 'check_in_longitude' => $data['longitude'], 'check_in_accuracy' => isset($data['accuracy']) ? (int) $data['accuracy'] : null, 'check_in_address' => $address, 'check_in_selfie_path' => $selfie, 'check_in_activity' => $activity, 'status' => $method === 'office' && $now->format('H:i') > '08:00' ? 'late' : 'present', 'note' => $activity ?? ($data['note'] ?? null)]);
//         } else {
//             if (! $attendance->exists || ! $attendance->check_in_at) {
//                 return response()->json(['message' => 'Kamu perlu absen masuk dulu sebelum pulang.'], 422);
//             }
//             if ($attendance->check_out_at) {
//                 return response()->json(['message' => 'Anda sudah melakukan absen pulang hari ini.'], 422);
//             }
//             $attendance->fill(['work_location_id' => $location->id, 'check_out_at' => $now, 'check_out_method' => $method, 'check_out_latitude' => $data['latitude'], 'check_out_longitude' => $data['longitude'], 'check_out_accuracy' => isset($data['accuracy']) ? (int) $data['accuracy'] : null, 'check_out_address' => $address, 'check_out_selfie_path' => $selfie, 'check_out_activity' => $activity, 'note' => $activity ?? $attendance->note]);
//         }
//         $attendance->save();
//         $actionLabel = $data['action'] === 'check_in' ? 'absen masuk' : 'absen pulang';
//         $locationLabel = $method === 'field' ? ($address ?: 'Lokasi lapangan') : $location->name;
//         AdminNotificationService::notify(['type'=>'attendance','title'=>$employee->name.' berhasil melakukan '.$actionLabel.' pukul '.$now->format('H:i'),'body'=>'Lokasi: '.$locationLabel.($attendance->status === 'late' ? ' — Tercatat terlambat.' : ''),'url'=>'/admin/absensi']);

//         return response()->json(['message' => $data['action'] === 'check_in' ? 'Absen masuk berhasil disimpan.' : 'Absen pulang berhasil disimpan.', 'status' => $attendance->status, 'checked_out' => (bool) $attendance->check_out_at, 'time' => $now->format('H:i'), 'distance' => $distance, 'method' => $method]);
//     }

//     private function employee(): Employee
//     {
//         return Employee::query()->where('is_active', true)->findOrFail(session('employee_id'));
//     }

//     private function todayAttendance(Employee $employee): ?Attendance
//     {
//         return Attendance::query()->with('workLocation')->where('employee_id', $employee->id)->whereDate('attendance_date', now('Asia/Jakarta')->toDateString())->first();
//     }

//     private function attendanceWindowMessage(string $action, Carbon $now): ?string
//     {
//         $time = $now->format('H:i:s');

//         // Pukul 00.00 memulai hari kalender berikutnya; absensi hari sebelumnya
//         // tidak boleh lagi dibuat melalui jalur kantor maupun lapangan.
//         if ($time < '08:00:00') {
//             return 'Jam absensi hari ini telah berakhir. Silakan melakukan absensi pada jadwal hari berikutnya.';
//         }

//         if ($action === 'check_in') {
//             return $time <= '12:30:59'
//                 ? null
//                 : 'Jam absen masuk sudah ditutup. Silakan melakukan absen sesuai jadwal yang telah ditentukan.';
//         }

//         return $time >= '16:00:00' && $time <= '23:59:59'
//             ? null
//             : 'Jam absen pulang belum dibuka.';
//     }

//     private function distanceInMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
//     {
//         $earthRadius = 6371000;
//         $latFrom = deg2rad($lat1);
//         $latTo = deg2rad($lat2);
//         $latDelta = deg2rad($lat2 - $lat1);
//         $lonDelta = deg2rad($lon2 - $lon1);

//         return 2 * $earthRadius * asin(sqrt(sin($latDelta / 2) ** 2 + cos($latFrom) * cos($latTo) * sin($lonDelta / 2) ** 2));
//     }
// }

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceQrToken;
use App\Models\Employee;
use App\Models\WorkLocation;
use App\Services\AdminNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        return $request->session()->get('employee_authenticated')
            ? redirect()->route('attendance.dashboard')
            : view('attendance.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string'],
            'pin' => ['required', 'string'],
        ]);

        $login = trim($data['login']);

        $employee = Employee::query()
            ->where('is_active', true)
            ->where(function ($query) use ($login) {
                $query->where('email', $login)
                    ->orWhere('username', $login);
            })
            ->first();

        if (
            ! $employee ||
            ! $employee->pin_hash ||
            ! Hash::check($data['pin'], $employee->pin_hash)
        ) {
            return back()
                ->withErrors([
                    'login' => 'Email/Username atau PIN salah.',
                ])
                ->onlyInput('login');
        }

        $request->session()->regenerate();

        $request->session()->put([
            'employee_authenticated' => true,
            'employee_id' => $employee->id,
        ]);

        return redirect()->route('attendance.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget([
            'employee_authenticated',
            'employee_id',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('attendance.login')
            ->with('status', 'Berhasil logout.');
    }

    public function show(): View
    {
        $employee = $this->employee();
        $todayAttendance = $this->todayAttendance($employee);

        return view(
            'attendance.dashboard',
            compact('employee', 'todayAttendance')
        );
    }

    public function office(): View
    {
        $employee = $this->employee();
        $todayAttendance = $this->todayAttendance($employee);

        return view(
            'attendance.check',
            compact('employee', 'todayAttendance')
        );
    }

    public function method(): View
    {
        return view('attendance.method', [
            'employee' => $this->employee(),
        ]);
    }

    public function history(Request $request): View
    {
        $employee = $this->employee();

        $month = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ])['month'] ?? now('Asia/Jakarta')->format('Y-m');

        $attendances = $employee
            ->attendances()
            ->with('workLocation')
            ->where('attendance_date', 'like', $month . '%')
            ->latest('attendance_date')
            ->get();

        return view(
            'attendance.history',
            compact('employee', 'attendances', 'month')
        );
    }

    public function profile(): View
    {
        return view('attendance.profile', [
            'employee' => $this->employee(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $employee = $this->employee();

        if (blank($request->input('password'))) {
            $request->request->remove('password_confirmation');
        }

        $data = $request->validate([
            'username' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'username')
                    ->ignore($employee->id),
            ],

            'photo' => [
                'nullable',
                'image',
                'max:5120',
            ],

            'current_password' => [
                'nullable',
                'string',
                'required_with:password',
            ],

            'password' => [
                'nullable',
                'string',
                'min:4',
                'max:100',
                'confirmed',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Ganti password
        |--------------------------------------------------------------------------
        */

        if (filled($data['password'] ?? null)) {

            if (
                ! $employee->pin_hash ||
                ! Hash::check(
                    $data['current_password'] ?? '',
                    $employee->pin_hash
                )
            ) {
                return back()
                    ->withErrors([
                        'current_password' =>
                            'Password lama tidak sesuai.',
                    ])
                    ->withInput();
            }

            $data['pin_hash'] = Hash::make($data['password']);
        }

        /*
        |--------------------------------------------------------------------------
        | Upload foto
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request
                ->file('photo')
                ->store('employee-profiles', 'public');
        }

        unset(
            $data['photo'],
            $data['password'],
            $data['current_password']
        );

        $employee->update($data);

        return back()->with(
            'status',
            'Profil berhasil diperbarui.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ABSEN KANTOR
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'qr_token' => [
                'required',
                'string',
            ],

            'action' => [
                'required',
                'in:check_in,check_out',
            ],

            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'accuracy' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'note' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | CEK QR
        |--------------------------------------------------------------------------
        */

        $token = AttendanceQrToken::query()
            ->where(
                'token',
                strtoupper(trim($data['qr_token']))
            )
            ->where('is_active', true)
            ->first();

        if (! $token) {
            return response()->json([
                'message' =>
                    'QR absensi tidak valid atau sudah tidak aktif.',
            ], 422);
        }

        $now = now('Asia/Jakarta');

        /*
        |--------------------------------------------------------------------------
        | CEK JAM ABSENSI
        |--------------------------------------------------------------------------
        */

        if (
            $message = $this->attendanceWindowMessage(
                $data['action'],
                $now
            )
        ) {
            return response()->json([
                'message' => $message,
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | CEK LOKASI KANTOR
        |--------------------------------------------------------------------------
        */

        $matchedLocation = WorkLocation::query()
            ->where('is_active', true)
            ->get()
            ->map(function (WorkLocation $location) use ($data) {

                $location->attendance_distance =
                    $this->distanceInMeters(
                        (float) $data['latitude'],
                        (float) $data['longitude'],
                        (float) $location->latitude,
                        (float) $location->longitude
                    );

                return $location;
            })
            ->filter(
                fn (WorkLocation $location) =>
                    $location->attendance_distance <=
                    $location->radius_meters
            )
            ->sortBy('attendance_distance')
            ->first();

        if (! $matchedLocation) {
            return response()->json([
                'message' =>
                    'Lokasi kamu berada di luar area kantor.',
                'distance' => null,
            ], 422);
        }

        return $this->saveAttendance(
            $this->employee(),
            $data,
            $now,
            $matchedLocation,
            'office',
            null,
            null,
            null,
            round($matchedLocation->attendance_distance)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ABSEN LAPANGAN
    |--------------------------------------------------------------------------
    */

    public function fieldStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'action' => [
                'required',
                'in:check_in,check_out',
            ],

            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'accuracy' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'address' => [
                'nullable',
                'string',
                'max:500',
            ],

            'activity' => [
                'required',
                'string',
                'max:1000',
            ],

            'selfie' => [
                'required',
                'image',
                'max:5120',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | LOKASI KANTOR UNTUK RELASI DATABASE
        |--------------------------------------------------------------------------
        */

        $location = WorkLocation::query()
            ->where('is_active', true)
            ->first();

        if (! $location) {
            return response()->json([
                'message' =>
                    'Lokasi kantor belum dikonfigurasi oleh admin.',
            ], 422);
        }

        $now = now('Asia/Jakarta');

        /*
        |--------------------------------------------------------------------------
        | CEK JAM ABSENSI
        |--------------------------------------------------------------------------
        */

        if (
            $message = $this->attendanceWindowMessage(
                $data['action'],
                $now
            )
        ) {
            return response()->json([
                'message' => $message,
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | UPLOAD SELFIE
        |--------------------------------------------------------------------------
        */

        $path = $request
            ->file('selfie')
            ->store('attendance-selfies', 'public');

        return $this->saveAttendance(
            $this->employee(),
            $data,
            $now,
            $location,
            'field',
            $path,
            $data['address'] ?? null,
            $data['activity'],
            null
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN ABSENSI
    |--------------------------------------------------------------------------
    */

    private function saveAttendance(
        Employee $employee,
        array $data,
        Carbon $now,
        WorkLocation $location,
        string $method,
        ?string $selfie,
        ?string $address,
        ?string $activity,
        ?int $distance
    ): JsonResponse {

        $attendance = Attendance::query()->firstOrNew([
            'employee_id' => $employee->id,
            'attendance_date' => $now->toDateString(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | ABSEN MASUK
        |--------------------------------------------------------------------------
        |
        | 08:00:00 - 12:00:00 = HADIR
        | 12:00:01 - 12:30:59 = TERLAMBAT
        |
        */

        if ($data['action'] === 'check_in') {

            if ($attendance->check_in_at) {
                return response()->json([
                    'message' =>
                        'Anda sudah melakukan absen masuk hari ini.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | PENENTUAN STATUS
            |--------------------------------------------------------------------------
            */

            $time = $now->format('H:i:s');

            if ($time <= '12:00:00') {
                $status = 'present';
            } else {
                $status = 'late';
            }

            $attendance->fill([
                'work_location_id' => $location->id,

                'check_in_at' => $now,

                'check_in_method' => $method,

                'check_in_latitude' =>
                    $data['latitude'],

                'check_in_longitude' =>
                    $data['longitude'],

                'check_in_accuracy' =>
                    isset($data['accuracy'])
                        ? (int) $data['accuracy']
                        : null,

                'check_in_address' =>
                    $address,

                'check_in_selfie_path' =>
                    $selfie,

                'check_in_activity' =>
                    $activity,

                'status' =>
                    $status,

                'note' =>
                    $activity ??
                    ($data['note'] ?? null),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ABSEN PULANG
        |--------------------------------------------------------------------------
        |
        | 17:00:00 - 23:59:59 = BOLEH
        |
        | Status HADIR / TERLAMBAT tidak diubah.
        |
        */

        else {

            if (
                ! $attendance->exists ||
                ! $attendance->check_in_at
            ) {
                return response()->json([
                    'message' =>
                        'Kamu perlu absen masuk dulu sebelum melakukan absen pulang.',
                ], 422);
            }

            if ($attendance->check_out_at) {
                return response()->json([
                    'message' =>
                        'Anda sudah melakukan absen pulang hari ini.',
                ], 422);
            }

            $attendance->fill([
                'work_location_id' =>
                    $location->id,

                'check_out_at' =>
                    $now,

                'check_out_method' =>
                    $method,

                'check_out_latitude' =>
                    $data['latitude'],

                'check_out_longitude' =>
                    $data['longitude'],

                'check_out_accuracy' =>
                    isset($data['accuracy'])
                        ? (int) $data['accuracy']
                        : null,

                'check_out_address' =>
                    $address,

                'check_out_selfie_path' =>
                    $selfie,

                'check_out_activity' =>
                    $activity,

                'note' =>
                    $activity ??
                    $attendance->note,
            ]);
        }

        $attendance->save();

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI ADMIN
        |--------------------------------------------------------------------------
        */

        $actionLabel =
            $data['action'] === 'check_in'
                ? 'absen masuk'
                : 'absen pulang';

        $locationLabel =
            $method === 'field'
                ? ($address ?: 'Lokasi lapangan')
                : $location->name;

        $notificationBody =
            'Lokasi: ' .
            $locationLabel;

        if ($attendance->status === 'late') {
            $notificationBody .=
                ' — Tercatat terlambat.';
        }

        AdminNotificationService::notify([
            'type' => 'attendance',

            'title' =>
                $employee->name .
                ' berhasil melakukan ' .
                $actionLabel .
                ' pukul ' .
                $now->format('H:i'),

            'body' =>
                $notificationBody,

            'url' =>
                '/admin/absensi',
        ]);

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'message' =>
                $data['action'] === 'check_in'
                    ? 'Absen masuk berhasil disimpan.'
                    : 'Absen pulang berhasil disimpan.',

            'status' =>
                $attendance->status,

            'checked_out' =>
                (bool) $attendance->check_out_at,

            'time' =>
                $now->format('H:i'),

            'distance' =>
                $distance,

            'method' =>
                $method,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DATA KARYAWAN LOGIN
    |--------------------------------------------------------------------------
    */

    private function employee(): Employee
    {
        return Employee::query()
            ->where('is_active', true)
            ->findOrFail(
                session('employee_id')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | ABSENSI HARI INI
    |--------------------------------------------------------------------------
    */

    private function todayAttendance(
        Employee $employee
    ): ?Attendance {

        return Attendance::query()
            ->with('workLocation')
            ->where(
                'employee_id',
                $employee->id
            )
            ->whereDate(
                'attendance_date',
                now('Asia/Jakarta')->toDateString()
            )
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | ATURAN JAM ABSENSI
    |--------------------------------------------------------------------------
    |
    | ABSEN MASUK
    | 08:00 - 12:30
    |
    | 08:00 - 12:00      = HADIR
    | 12:00:01 - 12:30   = TERLAMBAT
    |
    | ABSEN PULANG
    | 17:00 - 23:59
    |
    */

    private function attendanceWindowMessage(
        string $action,
        Carbon $now
    ): ?string {

        $time = $now->format('H:i:s');

        /*
        |--------------------------------------------------------------------------
        | ABSEN MASUK
        |--------------------------------------------------------------------------
        */

        if ($action === 'check_in') {

            // Sebelum 08:00
            if ($time < '08:00:00') {
                return 'Jam absen masuk belum dibuka. Absen masuk dimulai pukul 08.00.';
            }

            // 08:00 sampai 12:30 masih diperbolehkan
            if ($time <= '12:30:59') {
                return null;
            }

            // Setelah 12:30
            return 'Jam absen masuk sudah ditutup. Absen masuk hanya dapat dilakukan pukul 08.00 - 12.30.';
        }

        /*
        |--------------------------------------------------------------------------
        | ABSEN PULANG
        |--------------------------------------------------------------------------
        */

        if ($action === 'check_out') {

            // Sebelum 17:00
            if ($time < '17:00:00') {
                return 'Jam absen pulang belum dibuka. Absen pulang dimulai pukul 17.00.';
            }

            // 17:00 sampai 23:59
            if ($time <= '23:59:59') {
                return null;
            }

            // Setelah 23:59
            return 'Jam absen pulang sudah ditutup. Silakan melakukan absensi pada jadwal berikutnya.';
        }

        return 'Jenis absensi tidak valid.';
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG JARAK GPS
    |--------------------------------------------------------------------------
    */

    private function distanceInMeters(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {

        $earthRadius = 6371000;

        $latFrom = deg2rad($lat1);
        $latTo = deg2rad($lat2);

        $latDelta =
            deg2rad($lat2 - $lat1);

        $lonDelta =
            deg2rad($lon2 - $lon1);

        return 2 *
            $earthRadius *
            asin(
                sqrt(
                    sin($latDelta / 2) ** 2 +
                    cos($latFrom) *
                    cos($latTo) *
                    sin($lonDelta / 2) ** 2
                )
            );
    }
}