<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_offerings', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('code', 40)->nullable();
            $table->string('title');
            $table->text('summary');
            $table->json('items')->nullable();
            $table->string('image_path')->nullable();
            $table->string('legacy_image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        $now = now();
        $rows = [];

        foreach (config('mireka.construction_services', []) as $index => $service) {
            $rows[] = [
                'type' => 'construction',
                'code' => $service['code'] ?? null,
                'title' => $service['title'],
                'summary' => $service['summary'],
                'items' => json_encode($service['items'] ?? []),
                'legacy_image' => $service['image'] ?? null,
                'sort_order' => $index,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (config('mireka.non_construction_services', []) as $index => $service) {
            $rows[] = [
                'type' => 'non_construction',
                'code' => null,
                'title' => $service['title'],
                'summary' => implode(', ', $service['items'] ?? []),
                'items' => json_encode($service['items'] ?? []),
                'legacy_image' => null,
                'sort_order' => $index,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows !== []) {
            DB::table('service_offerings')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_offerings');
    }
};
