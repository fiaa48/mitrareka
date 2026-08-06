<?php

namespace Tests\Unit;

use App\Http\Controllers\AdminAttendanceController;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\WorkLocation;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AttendancePdfTest extends TestCase
{
    public function test_pdf_embeds_the_field_attendance_selfie(): void
    {
        $directory = storage_path('app/public/attendance-selfies');
        if (! is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $photo = 'test-selfie.jpg';
        file_put_contents($directory.'/'.$photo, base64_decode(
            '/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAX/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAH/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAEFAqf/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAEDAQE/ASP/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oACAECAQE/ASP/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAY/Al//xAAUEAEAAAAAAAAAAAAAAAAAAAAA/9oACAEBAAE/IV//2gAMAwEAAgADAAAAEP/EFBQRAQAAAAAAAAAAAAAAAAAAABD/2gAIAQMBAT8QH//EFBQRAQAAAAAAAAAAAAAAAAAAABD/2gAIAQIBAT8QH//EFBABAQAAAAAAAAAAAAAAAAAAABD/2gAIAQEAAT8QH//Z'
        ));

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
