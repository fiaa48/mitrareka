<?php

namespace Database\Seeders;

use App\Models\AttendanceQrToken;
use App\Models\AdminProfile;
use App\Models\Employee;
use App\Models\User;
use App\Models\WorkLocation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@mitrareka.test',
        ], [
            'name' => 'Admin Mitra Reka',
            'password' => Hash::make('password'),
        ]);

        $satria = AdminProfile::query()->firstOrNew(['username' => 'Satria']);
        $satria->fill([
            'name' => 'Satria',
            'email' => config('mireka.company.email'),
            'role' => 'Super Admin',
            'whatsapp_phone' => config('mireka.company.phone'),
            'instagram_url' => 'https://instagram.com/mitrarekainfrastruktur',
            'tiktok_url' => 'https://tiktok.com/@mitrarekainfrastruktur',
            'bank_relation' => config('mireka.company.bank'),
            'addresses' => [
                [
                    'label' => 'Kantor Rancasari Bandung',
                    'address' => config('mireka.company.address'),
                ],
                [
                    'label' => 'Kantor Gedebage Bandung',
                    'address' => 'Jl. Tulip VII No. 8, Rancabolang, Kec. Gedebage, Kota Bandung, Jawa Barat 40295',
                ],
                [
                    'label' => 'Kantor Batam',
                    'address' => 'Perumahan Golden Land, Blok D No. 53, RT. 2 / RW. 13, Taman Baloi, Kota Batam, Kepulauan Riau 29411',
                ],
            ],
            'is_active' => true,
        ]);
        if (! $satria->password_hash) {
            $satria->setPassword(config('admin.password', 'admin123'));
        }
        $satria->save();

        foreach ([
            ['employee_code' => 'MR-001', 'name' => 'Andi Pratama', 'position' => 'Operasional'],
            ['employee_code' => 'MR-002', 'name' => 'Sari Lestari', 'position' => 'Finance'],
            ['employee_code' => 'MR-003', 'name' => 'Bima Nugraha', 'position' => 'Teknis'],
            ['employee_code' => 'MR-004', 'name' => 'Dewi Kartika', 'position' => 'Admin'],
        ] as $employee) {
            Employee::query()->updateOrCreate([
                'employee_code' => $employee['employee_code'],
            ], $employee + [
                'pin_hash' => Hash::make('123456'),
                'is_active' => true,
            ]);
        }

        $location = WorkLocation::query()->updateOrCreate([
            'name' => 'Kantor Gedebage',
        ], [
            'address' => 'Jl. Tulip VII No.8, Rancabolang, Kec. Gedebage, Kota Bandung, Jawa Barat 40295',
            'latitude' => -6.9598000,
            'longitude' => 107.6932000,
            'radius_meters' => 150,
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'grace_minutes' => 15,
            'is_active' => true,
        ]);

        AttendanceQrToken::query()->firstOrCreate([
            'work_location_id' => $location->id,
        ], [
            'token' => 'MR-' . Str::upper(Str::random(10)),
            'expires_at' => now()->addHours(12),
        ]);

        $this->call(InventorySeeder::class);
    }
}
