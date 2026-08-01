<?php

namespace Tests\Unit;

use App\Http\Controllers\AdminAttendanceController;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\WorkLocation;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class AttendancePdfTest extends TestCase
{
    public function test_pdf_embeds_the_field_attendance_selfie(): void
    {
        $photo = basename((string) glob(storage_path('app/public/attendance-selfies/*.jpg'))[0]);
        $attendance = new Attendance([
            'attendance_date' => Carbon::parse('2026-08-01'),
            'check_in_at' => Carbon::parse('2026-08-01 08:00:00'),
            'check_out_at' => Carbon::parse('2026-08-01 17:00:00'),
            'check_in_method' => 'field',
            'check_in_address' => 'Karangmulya, Indramayu',
            'check_in_activity' => 'Survey lokasi',
            'check_in_selfie_path' => 'attendance-selfies/'.$photo,
            'status' => 'present',
        ]);
        $attendance->setRelation('employee', new Employee(['name' => 'Bima Nugraha']));
        $attendance->setRelation('workLocation', new WorkLocation(['name' => 'Kantor']));

        $method = new \ReflectionMethod(new AdminAttendanceController, 'simplePdf');
        $pdf = $method->invoke(new AdminAttendanceController, 'Rekap Absensi Agustus 2026', collect([$attendance]));

        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertStringContainsString('/DCTDecode', $pdf);
        $this->assertStringContainsString('Bima Nugraha', $pdf);
    }
}
