<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->json('legal_documents')->nullable()->after('team_image_paths');
            $table->json('sbu_documents')->nullable()->after('legal_documents');
            $table->json('non_construction_legalities')->nullable()->after('sbu_documents');
        });
    }
    public function down(): void { Schema::table('company_profiles', fn (Blueprint $table) => $table->dropColumn(['legal_documents','sbu_documents','non_construction_legalities'])); }
};
