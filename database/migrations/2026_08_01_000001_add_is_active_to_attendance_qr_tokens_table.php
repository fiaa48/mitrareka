<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('attendance_qr_tokens', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('token');
            $table->index('is_active');
        });

        // Saat fitur ini diterapkan pada data lama, hanya QR terakhir yang
        // tetap dapat digunakan agar aturan satu QR aktif langsung berlaku.
        $latestId = DB::table('attendance_qr_tokens')->orderByDesc('created_at')->value('id');
        DB::table('attendance_qr_tokens')->update(['is_active' => false]);
        if ($latestId) DB::table('attendance_qr_tokens')->where('id', $latestId)->update(['is_active' => true]);
    }

    public function down(): void
    {
        Schema::table('attendance_qr_tokens', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropColumn('is_active');
        });
    }
};
