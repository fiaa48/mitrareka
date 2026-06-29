<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TITLE = 'Jasa Survey';

    private const ITEMS = [
        'Survei LHR',
        'Survei Tophografi',
        'Survei Bathimetri',
        'Survei Soil Investigation (Boring, sondir, DCP)',
        'Survei Mangrove',
        'Survei Lingkungan',
        'Survei Data Pasang Surut',
        'Survei Toponimi',
        'Sub Bottom Profiller',
        'Georadar',
        'Geolistrik',
        'Pengujian Sample Air',
        'Pengujian Sedimen',
        'Pengujian Kualitas Udara (ambyent)',
        'Survei Lidar',
        'Survei Drone, Maping dan Videograph',
        'Hammer Test',
        'UPV Ultrasonic Puls Velocity',
        'UPV Crack Test',
        'Scanning Rebar',
        'HPT (Half Cell Potensial Test)',
        'Core Drill Test',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('service_offerings')) {
            return;
        }

        $now = now();
        $summary = implode(', ', self::ITEMS);

        DB::table('service_offerings')->updateOrInsert(
            [
                'type' => 'non_construction',
                'title' => self::TITLE,
            ],
            [
                'code' => null,
                'summary' => $summary,
                'items' => json_encode(self::ITEMS),
                'legacy_image' => 'planning.jpg',
                'is_published' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        DB::table('service_offerings')
            ->where('type', 'non_construction')
            ->where('title', 'Survey & Pemetaan')
            ->update([
                'is_published' => false,
                'updated_at' => $now,
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('service_offerings')) {
            return;
        }

        DB::table('service_offerings')
            ->where('type', 'non_construction')
            ->where('title', 'Survey & Pemetaan')
            ->update([
                'is_published' => true,
                'updated_at' => now(),
            ]);
    }
};
