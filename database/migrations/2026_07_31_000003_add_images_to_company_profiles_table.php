<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->string('hero_image_path')->nullable()->after('organization');
            $table->json('team_image_paths')->nullable()->after('hero_image_path');
        });
    }

    public function down(): void {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn(['hero_image_path', 'team_image_paths']);
        });
    }
};
