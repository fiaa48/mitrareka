<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_profiles', function (Blueprint $table) {
            $table->boolean('is_super_admin')->default(false)->after('role');
        });

        // Jadikan admin dengan username 'satria' sebagai super admin pertama
        DB::table('admin_profiles')
            ->whereRaw('LOWER(username) = ?', ['satria'])
            ->orWhereRaw('LOWER(name) = ?', ['satria'])
            ->update(['is_super_admin' => true]);
    }

    public function down(): void
    {
        Schema::table('admin_profiles', function (Blueprint $table) {
            $table->dropColumn('is_super_admin');
        });
    }
};
