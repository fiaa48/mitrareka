<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('portfolio_projects') || Schema::hasColumn('portfolio_projects', 'image_paths')) return;
        Schema::table('portfolio_projects', fn (Blueprint $table) => $table->json('image_paths')->nullable()->after('image_path'));
        DB::table('portfolio_projects')->whereNotNull('image_path')->orderBy('id')->each(fn ($project) => DB::table('portfolio_projects')->where('id', $project->id)->update(['image_paths' => json_encode([$project->image_path])]));
    }
    public function down(): void
    {
        if (Schema::hasTable('portfolio_projects') && Schema::hasColumn('portfolio_projects', 'image_paths')) Schema::table('portfolio_projects', fn (Blueprint $table) => $table->dropColumn('image_paths'));
    }
};
