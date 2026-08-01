<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('employee_code');
            $table->string('email')->nullable()->after('name');
            $table->string('nik')->nullable()->after('email');
            $table->string('division')->nullable()->after('position');
            $table->string('phone')->nullable()->after('division');
            $table->string('photo_path')->nullable()->after('phone');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->string('check_in_method')->nullable()->after('check_in_at');
            $table->string('check_out_method')->nullable()->after('check_out_at');
            $table->string('check_in_address')->nullable()->after('check_in_longitude');
            $table->string('check_out_address')->nullable()->after('check_out_longitude');
            $table->string('check_in_selfie_path')->nullable()->after('check_in_address');
            $table->string('check_out_selfie_path')->nullable()->after('check_out_address');
            $table->text('check_in_activity')->nullable()->after('check_in_selfie_path');
            $table->text('check_out_activity')->nullable()->after('check_out_selfie_path');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['check_in_method', 'check_out_method', 'check_in_address', 'check_out_address', 'check_in_selfie_path', 'check_out_selfie_path', 'check_in_activity', 'check_out_activity']);
        });
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'email', 'nik', 'division', 'phone', 'photo_path']);
        });
    }
};
