<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('inventory_items') || Schema::hasColumn('inventory_items', 'image_paths')) {
            return;
        }

        Schema::table('inventory_items', function (Blueprint $table) {
            $table->json('image_paths')->nullable();
        });

        DB::table('inventory_items')
            ->whereNotNull('image_path')
            ->orderBy('id')
            ->each(function ($item) {
                DB::table('inventory_items')
                    ->where('id', $item->id)
                    ->update(['image_paths' => json_encode([$item->image_path])]);
            });
    }

    public function down(): void
    {
        if (! Schema::hasTable('inventory_items') || ! Schema::hasColumn('inventory_items', 'image_paths')) {
            return;
        }

        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropColumn('image_paths');
        });
    }
};
