<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('service_offerings') || Schema::hasColumn('service_offerings', 'image_paths')) {
            return;
        }

        Schema::table('service_offerings', function (Blueprint $table) {
            $table->json('image_paths')->nullable()->after('image_path');
        });

        DB::table('service_offerings')
            ->whereNotNull('image_path')
            ->orderBy('id')
            ->each(function ($service) {
                DB::table('service_offerings')
                    ->where('id', $service->id)
                    ->update(['image_paths' => json_encode([$service->image_path])]);
            });
    }

    public function down(): void
    {
        if (! Schema::hasTable('service_offerings') || ! Schema::hasColumn('service_offerings', 'image_paths')) {
            return;
        }

        Schema::table('service_offerings', function (Blueprint $table) {
            $table->dropColumn('image_paths');
        });
    }
};
