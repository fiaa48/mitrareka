<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('admin_profiles') || ! Schema::hasColumn('admin_profiles', 'addresses')) {
            return;
        }

        DB::table('admin_profiles')
            ->whereRaw('LOWER(username) = ?', ['satria'])
            ->update([
                'addresses' => json_encode($this->addresses()),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('admin_profiles') || ! Schema::hasColumn('admin_profiles', 'addresses')) {
            return;
        }

        DB::table('admin_profiles')
            ->whereRaw('LOWER(username) = ?', ['satria'])
            ->update([
                'addresses' => json_encode([
                    [
                        'label' => 'Kantor Rancasari Bandung',
                        'address' => config('mireka.company.address'),
                    ],
                ]),
                'updated_at' => now(),
            ]);
    }

    private function addresses(): array
    {
        return [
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
        ];
    }
};
