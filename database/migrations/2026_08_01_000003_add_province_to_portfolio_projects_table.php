<?php

use App\Models\PortfolioProject;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('portfolio_projects')) {
            return;
        }

        if (! Schema::hasColumn('portfolio_projects', 'province')) {
            Schema::table('portfolio_projects', function (Blueprint $table) {
                $table->string('province', 100)->nullable()->after('location');
            });
        }

        // Preserve filters for existing projects whose province was embedded in location.
        foreach (collect(PortfolioProject::INDONESIAN_PROVINCES)->sortByDesc(fn (string $province) => mb_strlen($province)) as $province) {
            DB::table('portfolio_projects')
                ->whereNull('province')
                ->whereRaw('LOWER(location) LIKE ?', ['%' . mb_strtolower($province) . '%'])
                ->update(['province' => $province]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('portfolio_projects') && Schema::hasColumn('portfolio_projects', 'province')) {
            Schema::table('portfolio_projects', fn (Blueprint $table) => $table->dropColumn('province'));
        }
    }
};
