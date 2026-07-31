<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('admin_profiles')) {
            return;
        }

        Schema::table('admin_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('admin_profiles', 'username')) {
                $table->string('username')->nullable()->after('id');
            }

            if (! Schema::hasColumn('admin_profiles', 'whatsapp_phone')) {
                $table->string('whatsapp_phone')->nullable()->after('photo_path');
            }

            if (! Schema::hasColumn('admin_profiles', 'instagram_url')) {
                $table->string('instagram_url')->nullable()->after('whatsapp_phone');
            }

            if (! Schema::hasColumn('admin_profiles', 'tiktok_url')) {
                $table->string('tiktok_url')->nullable()->after('instagram_url');
            }
        });

        $defaults = [
            'username' => config('admin.username', 'admin'),
            'whatsapp_phone' => config('mireka.company.phone', '+62 821 1555 2333'),
            'instagram_url' => 'https://instagram.com/mitrarekainfrastruktur',
            'tiktok_url' => 'https://tiktok.com/@mitrarekainfrastruktur',
        ];

        $profile = DB::table('admin_profiles')->orderBy('id')->first();

        if (! $profile) {
            DB::table('admin_profiles')->insert([
                'name' => 'Admin Mitra Reka',
                'email' => 'admin@mitrareka.test',
                'role' => 'Super Admin',
                ...$defaults,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return;
        }

        $updates = collect($defaults)
            ->filter(fn ($value, string $key) => blank($profile->{$key} ?? null))
            ->all();

        if ($updates) {
            DB::table('admin_profiles')
                ->where('id', $profile->id)
                ->update($updates + ['updated_at' => now()]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('admin_profiles')) {
            return;
        }

        Schema::table('admin_profiles', function (Blueprint $table) {
            foreach (['username', 'whatsapp_phone', 'instagram_url', 'tiktok_url'] as $column) {
                if (Schema::hasColumn('admin_profiles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
