<?php

namespace Database\Seeders;

use App\Models\NewsArticle;
use App\Models\NewsCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Insight', 'Survey', 'Legalitas', 'Konstruksi', 'Transportasi'] as $name) {
            NewsCategory::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => 'Kategori ' . $name, 'is_active' => true]
            );
        }

        foreach ($this->articles() as $article) {
            NewsArticle::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article + [
                    'status' => 'published',
                    'is_published' => true,
                    'author' => 'Admin Mitra Reka',
                ]
            );
        }
    }

    private function articles(): array
    {
        return [
            [
                'title' => 'Studi Kelayakan Sebagai Fondasi Keputusan Infrastruktur',
                'slug' => 'studi-kelayakan-sebagai-fondasi-keputusan-infrastruktur',
                'category' => 'Insight',
                'excerpt' => 'Studi kelayakan membantu pemilik proyek membaca risiko, biaya, manfaat, dan kesiapan teknis sebelum pekerjaan masuk tahap desain.',
                'body' => "Studi kelayakan menjadi tahap penting sebelum sebuah proyek infrastruktur bergerak lebih jauh.\n\nMitra Reka menempatkan studi kelayakan sebagai bagian dari proses perencanaan yang terukur.",
                'image_path' => 'images/mireka/planning.jpg',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Peran Survey Teknis Dalam Mengurangi Risiko Desain',
                'slug' => 'peran-survey-teknis-dalam-mengurangi-risiko-desain',
                'category' => 'Survey',
                'excerpt' => 'Data lapangan yang akurat membuat proses desain lebih presisi dan membantu tim menghindari perubahan besar saat pelaksanaan.',
                'body' => "Survey teknis adalah jembatan antara kondisi lapangan dan keputusan desain.\n\nHasil survey yang baik bukan hanya berupa angka atau peta, tetapi juga rekomendasi teknis.",
                'image_path' => 'images/mireka/project-2.jpg',
                'published_at' => now()->subDays(2),
            ],
        ];
    }
}
