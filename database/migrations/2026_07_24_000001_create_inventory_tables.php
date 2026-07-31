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
        if (! Schema::hasTable('inventory_categories')) {
            Schema::create('inventory_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('slug')->unique();
                $table->string('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('inventory_items')) {
            Schema::create('inventory_items', function (Blueprint $table) {
                $table->id();
                $table->string('inventory_code')->unique();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('category')->index();
                $table->unsignedInteger('quantity')->default(1);
                $table->string('condition')->default('Baik');
                $table->string('location')->nullable();
                $table->date('procurement_date')->nullable();
                $table->string('status')->default('tersedia')->index();
                $table->string('image_path')->nullable();
                $table->text('additional_notes')->nullable();
                $table->timestamps();
            });
        }

        $this->seedCategories();
        $this->copyLegacyNews();
        $this->seedItems();
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('inventory_categories');
    }

    private function seedCategories(): void
    {
        $now = now();

        foreach ([
            ['Peralatan Survey', 'Alat ukur, GPS, drone, dan perangkat pekerjaan lapangan.'],
            ['Perangkat Kantor', 'Laptop, printer, jaringan, dan perangkat operasional kantor.'],
            ['Kendaraan', 'Aset kendaraan operasional.'],
            ['Keselamatan Kerja', 'APD dan perlengkapan K3.'],
            ['Lainnya', 'Inventaris pendukung lain.'],
        ] as $category) {
            DB::table('inventory_categories')->updateOrInsert(
                ['slug' => Str::slug($category[0])],
                [
                    'name' => $category[0],
                    'description' => $category[1],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function copyLegacyNews(): void
    {
        if (! Schema::hasTable('news_articles') || DB::table('inventory_items')->exists()) {
            return;
        }

        DB::table('news_articles')->orderBy('id')->get()->each(function ($article, int $index) {
            $procurementDate = $article->published_at
                ? \Illuminate\Support\Carbon::parse($article->published_at)->format('Y-m-d')
                : null;

            DB::table('inventory_items')->insert([
                'inventory_code' => 'INV-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'name' => $article->title,
                'slug' => $article->slug,
                'category' => $article->category ?: 'Lainnya',
                'quantity' => 1,
                'condition' => 'Baik',
                'location' => 'Kantor',
                'procurement_date' => $procurementDate,
                'status' => ($article->status ?? 'published') === 'published' ? 'tersedia' : 'tidak_aktif',
                'image_path' => $article->image_path,
                'additional_notes' => $article->excerpt ?? $article->body ?? null,
                'created_at' => $article->created_at ?? now(),
                'updated_at' => now(),
            ]);
        });
    }

    private function seedItems(): void
    {
        if (DB::table('inventory_items')->exists()) {
            return;
        }

        $now = now();

        foreach ([
            ['INV-0001', 'Total Station', 'Peralatan Survey', 2, 'Baik', 'Gudang Survey', '2026-01-15', 'tersedia', 'Peralatan survey untuk pengukuran topografi dan pekerjaan lapangan.'],
            ['INV-0002', 'Laptop Operasional', 'Perangkat Kantor', 4, 'Baik', 'Kantor Gedebage', '2026-02-10', 'digunakan', 'Laptop untuk administrasi dan koordinasi proyek.'],
            ['INV-0003', 'Helm dan Rompi K3', 'Keselamatan Kerja', 20, 'Baik', 'Gudang K3', '2026-03-05', 'tersedia', 'Perlengkapan keselamatan untuk kunjungan lapangan.'],
        ] as $item) {
            DB::table('inventory_items')->insert([
                'inventory_code' => $item[0],
                'name' => $item[1],
                'slug' => Str::slug($item[0] . '-' . $item[1]),
                'category' => $item[2],
                'quantity' => $item[3],
                'condition' => $item[4],
                'location' => $item[5],
                'procurement_date' => $item[6],
                'status' => $item[7],
                'additional_notes' => $item[8],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
};
