<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('admin_profiles') || ! Schema::hasColumn('admin_profiles', 'role')) {
            return;
        }

        DB::table('admin_profiles')
            ->whereRaw('LOWER(username) = ?', ['satria'])
            ->update([
                'role' => 'Super Admin',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('admin_profiles') || ! Schema::hasColumn('admin_profiles', 'role')) {
            return;
        }

        DB::table('admin_profiles')
            ->whereRaw('LOWER(username) = ?', ['satria'])
            ->update([
                'role' => 'Satria',
                'updated_at' => now(),
            ]);
    }
};
