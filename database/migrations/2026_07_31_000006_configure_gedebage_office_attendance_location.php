<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $now = now();
        DB::table('work_locations')->updateOrInsert(
            ['name' => 'Kantor Gedebage'],
            [
                'address' => 'Jl. Tulip VII No. 8, Rancabolang, Kec. Gedebage, Kota Bandung, Jawa Barat 40295',
                'latitude' => -6.9598000,
                'longitude' => 107.6932000,
                'radius_meters' => 100,
                'start_time' => '08:00:00',
                'end_time' => '23:59:00',
                'grace_minutes' => 0,
                'is_active' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ],
        );

        $locationId = DB::table('work_locations')->where('name', 'Kantor Gedebage')->value('id');
        DB::table('attendance_qr_tokens')->where('work_location_id', $locationId)->update(['expires_at' => now()->addYears(10), 'updated_at' => $now]);
    }

    public function down(): void {}
};
