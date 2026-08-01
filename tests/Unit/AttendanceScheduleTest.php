<?php

namespace Tests\Unit;

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class AttendanceScheduleTest extends TestCase
{
    public function test_attendance_schedule_returns_the_required_messages(): void
    {
        $controller = new AttendanceController;
        $method = new \ReflectionMethod($controller, 'attendanceWindowMessage');

        $this->assertNull($method->invoke($controller, 'check_in', Carbon::parse('2026-08-01 08:00:00', 'Asia/Jakarta')));
        $this->assertSame(
            'Jam absen masuk sudah ditutup. Silakan melakukan absen sesuai jadwal yang telah ditentukan.',
            $method->invoke($controller, 'check_in', Carbon::parse('2026-08-01 13:00:00', 'Asia/Jakarta')),
        );
        $this->assertSame(
            'Jam absen pulang belum dibuka.',
            $method->invoke($controller, 'check_out', Carbon::parse('2026-08-01 15:59:59', 'Asia/Jakarta')),
        );
        $this->assertNull($method->invoke($controller, 'check_out', Carbon::parse('2026-08-01 23:59:59', 'Asia/Jakarta')));
        $this->assertSame(
            'Jam absensi hari ini telah berakhir. Silakan melakukan absensi pada jadwal hari berikutnya.',
            $method->invoke($controller, 'check_out', Carbon::parse('2026-08-02 00:01:00', 'Asia/Jakarta')),
        );
    }
}
