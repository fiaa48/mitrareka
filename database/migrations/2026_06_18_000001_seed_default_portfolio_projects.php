<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('portfolio_projects')->exists()) {
            return;
        }

        $now = now();

        DB::table('portfolio_projects')->insert([
            [
                'title' => 'Kredensial Perusahaan',
                'client' => 'PT Mitra Reka Infrastruktur',
                'category' => 'Dokumen Pendukung',
                'location' => 'Bandung',
                'year' => '2026',
                'description' => 'Cuplikan dokumen company profile dan kredensial perusahaan sebagai materi pendukung portofolio.',
                'image_path' => 'images/mireka/project-1.png',
                'sort_order' => 1,
                'is_featured' => true,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Ruang Lingkup Layanan',
                'client' => 'PT Mitra Reka Infrastruktur',
                'category' => 'Profil Layanan',
                'location' => 'Indonesia',
                'year' => '2026',
                'description' => 'Ringkasan bidang pekerjaan dan layanan teknis yang dapat dikembangkan menjadi studi kasus proyek.',
                'image_path' => 'images/mireka/project-2.jpg',
                'sort_order' => 2,
                'is_featured' => false,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Dokumentasi Bidang Kerja',
                'client' => 'PT Mitra Reka Infrastruktur',
                'category' => 'Portofolio Bidang',
                'location' => 'Indonesia',
                'year' => '2026',
                'description' => 'Materi visual pendukung untuk memperkenalkan bidang konsultansi, rekayasa, dan pengembangan infrastruktur.',
                'image_path' => 'images/mireka/project-3.png',
                'sort_order' => 3,
                'is_featured' => false,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Galeri Pendukung Portofolio',
                'client' => 'PT Mitra Reka Infrastruktur',
                'category' => 'Galeri',
                'location' => 'Indonesia',
                'year' => '2026',
                'description' => 'Aset galeri awal yang dapat diganti dari admin saat dokumentasi proyek aktual sudah tersedia.',
                'image_path' => 'images/mireka/project-4.jpg',
                'sort_order' => 4,
                'is_featured' => false,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('portfolio_projects')
            ->whereIn('image_path', [
                'images/mireka/project-1.png',
                'images/mireka/project-2.jpg',
                'images/mireka/project-3.png',
                'images/mireka/project-4.jpg',
            ])
            ->delete();
    }
};
