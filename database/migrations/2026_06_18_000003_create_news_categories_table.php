<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        $categories = [
            ['Insight', 'Artikel dan publikasi umum perusahaan.'],
            ['Survey', 'Berita terkait survey, pemetaan, dan data lapangan.'],
            ['Legalitas', 'Informasi administratif, tender, dan kredensial.'],
            ['Konstruksi', 'Topik konstruksi dan rekayasa infrastruktur.'],
            ['Transportasi', 'Topik jalan, jembatan, mobilitas, dan transportasi.'],
        ];

        DB::table('news_categories')->insert(array_map(fn ($category) => [
            'name' => $category[0],
            'slug' => Str::slug($category[0]),
            'description' => $category[1],
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ], $categories));
    }

    public function down(): void
    {
        Schema::dropIfExists('news_categories');
    }
};
