<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('admin_profiles')) {
            return;
        }

        Schema::table('admin_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('admin_profiles', 'password_hash')) {
                $table->string('password_hash')->nullable()->after('role');
            }

            if (! Schema::hasColumn('admin_profiles', 'bank_relation')) {
                $table->string('bank_relation')->nullable()->after('tiktok_url');
            }

            if (! Schema::hasColumn('admin_profiles', 'addresses')) {
                $table->json('addresses')->nullable()->after('bank_relation');
            }

            if (! Schema::hasColumn('admin_profiles', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('addresses');
            }
        });

        DB::table('admin_profiles')
            ->whereNull('password_hash')
            ->update([
                'password_hash' => Hash::make(config('admin.password', 'admin123')),
                'is_active' => true,
                'updated_at' => now(),
            ]);

        if (! DB::table('admin_profiles')->whereRaw('LOWER(username) = ?', ['satria'])->exists()) {
            DB::table('admin_profiles')->insert([
                'username' => 'Satria',
                'name' => 'Satria',
                'email' => config('mireka.company.email'),
                'role' => 'Super Admin',
                'password_hash' => Hash::make(config('admin.password', 'admin123')),
                'whatsapp_phone' => config('mireka.company.phone'),
                'instagram_url' => 'https://instagram.com/mitrarekainfrastruktur',
                'tiktok_url' => 'https://tiktok.com/@mitrarekainfrastruktur',
                'bank_relation' => config('mireka.company.bank'),
                'addresses' => json_encode([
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
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('admin_profiles')) {
            return;
        }

        Schema::table('admin_profiles', function (Blueprint $table) {
            foreach (['password_hash', 'bank_relation', 'addresses', 'is_active'] as $column) {
                if (Schema::hasColumn('admin_profiles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
