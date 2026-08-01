<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('portfolio_projects') && ! Schema::hasColumn('portfolio_projects', 'cover_image_path')) {
            Schema::table('portfolio_projects', fn (Blueprint $table) => $table->string('cover_image_path')->nullable()->after('image_paths'));
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('portfolio_projects') && Schema::hasColumn('portfolio_projects', 'cover_image_path')) {
            Schema::table('portfolio_projects', fn (Blueprint $table) => $table->dropColumn('cover_image_path'));
        }
    }
};
