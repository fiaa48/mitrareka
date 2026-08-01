<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('objectives')->nullable();
            $table->json('benefits')->nullable();
            $table->json('applications')->nullable();
            $table->json('deliverables')->nullable();
            $table->json('image_paths')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        $items = DB::table('service_offerings')
            ->where('type', 'non_construction')
            ->where(function ($query) {
                $query->where('title', 'like', '%Jasa Survey%')
                    ->orWhere('title', 'like', '%Jasa Survei%');
            })
            ->value('items');

        foreach (collect(json_decode($items ?: '[]', true))->values() as $index => $title) {
            $slug = \Illuminate\Support\Str::slug($title) ?: 'jasa-survei-' . ($index + 1);
            DB::table('survey_services')->updateOrInsert(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'description' => 'Informasi layanan ' . $title . ' dikelola melalui panel admin.',
                    'objectives' => json_encode([]),
                    'benefits' => json_encode([]),
                    'applications' => json_encode([]),
                    'deliverables' => json_encode([]),
                    'sort_order' => $index,
                    'is_published' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_services');
    }
};
