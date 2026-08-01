<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_locations', function (Blueprint $table) {
            if (! Schema::hasColumn('work_locations', 'province')) $table->string('province', 100)->nullable()->after('address');
            if (! Schema::hasColumn('work_locations', 'city')) $table->string('city', 100)->nullable()->after('province');
        });

        // QR perusahaan tidak lagi bergantung pada satu cabang dan tidak ikut
        // terhapus saat sebuah cabang dihapus.
        Schema::table('attendance_qr_tokens', function (Blueprint $table) {
            $table->dropForeign(['work_location_id']);
            $table->foreignId('work_location_id')->nullable()->change();
            $table->foreign('work_location_id')->references('id')->on('work_locations')->nullOnDelete();
            $table->timestamp('expires_at')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('attendance_qr_tokens', function (Blueprint $table) {
            $table->dropForeign(['work_location_id']);
            $table->foreignId('work_location_id')->nullable(false)->change();
            $table->foreign('work_location_id')->references('id')->on('work_locations')->cascadeOnDelete();
        });
        Schema::table('work_locations', function (Blueprint $table) {
            $table->dropColumn(['province', 'city']);
        });
    }
};
