<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Insight');
            $table->string('author')->default('Admin Mitra Reka');
            $table->string('status')->default('published')->index();
            $table->text('excerpt');
            $table->longText('body');
            $table->string('image_path')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        $now = now();

        DB::table('news_articles')->insert([
            [
                'title' => 'Studi Kelayakan Sebagai Fondasi Keputusan Infrastruktur',
                'slug' => 'studi-kelayakan-sebagai-fondasi-keputusan-infrastruktur',
                'category' => 'Insight',
                'author' => 'Admin Mitra Reka',
                'status' => 'published',
                'excerpt' => 'Studi kelayakan membantu pemilik proyek membaca risiko, biaya, manfaat, dan kesiapan teknis sebelum pekerjaan masuk tahap desain.',
                'body' => "Studi kelayakan menjadi tahap penting sebelum sebuah proyek infrastruktur bergerak lebih jauh. Di tahap ini, kebutuhan teknis, kondisi lokasi, estimasi biaya, risiko, dan manfaat proyek dibaca secara utuh.\n\nBagi pemilik pekerjaan, dokumen ini membantu proses pengambilan keputusan agar tidak hanya bertumpu pada asumsi awal. Hasil studi juga dapat menjadi dasar penyusunan ruang lingkup, tahapan kerja, kebutuhan tenaga ahli, dan strategi pelaksanaan.\n\nMitra Reka menempatkan studi kelayakan sebagai bagian dari proses perencanaan yang terukur, terutama untuk proyek yang membutuhkan justifikasi teknis dan administrasi yang kuat.",
                'image_path' => 'images/mireka/planning.jpg',
                'published_at' => $now->copy()->subDays(3),
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Peran Survey Teknis Dalam Mengurangi Risiko Desain',
                'slug' => 'peran-survey-teknis-dalam-mengurangi-risiko-desain',
                'category' => 'Survey',
                'author' => 'Tim Teknik Mitra Reka',
                'status' => 'published',
                'excerpt' => 'Data lapangan yang akurat membuat proses desain lebih presisi dan membantu tim menghindari perubahan besar saat pelaksanaan.',
                'body' => "Survey teknis adalah jembatan antara kondisi lapangan dan keputusan desain. Data topografi, hidrologi, geoteknik, utilitas, serta informasi spasial lain menjadi dasar untuk membaca batasan dan peluang proyek.\n\nTanpa data lapangan yang memadai, desain berisiko mengalami koreksi besar ketika pekerjaan sudah berjalan. Karena itu, survey perlu disusun dengan metodologi, alat, dan dokumentasi yang dapat dipertanggungjawabkan.\n\nDalam pekerjaan konsultansi, hasil survey yang baik bukan hanya berupa angka atau peta, tetapi juga rekomendasi teknis yang mudah dipakai oleh tim perencana.",
                'image_path' => 'images/mireka/project-2.jpg',
                'published_at' => $now->copy()->subDays(2),
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Kredensial Konsultan Dalam Proses Tender Formal',
                'slug' => 'kredensial-konsultan-dalam-proses-tender-formal',
                'category' => 'Legalitas',
                'author' => 'Admin Mitra Reka',
                'status' => 'published',
                'excerpt' => 'Legalitas, asosiasi, dan pengalaman kerja menjadi bagian penting dari kesiapan konsultan mengikuti pengadaan formal.',
                'body' => "Dalam proses tender formal, kredensial perusahaan menjadi salah satu indikator kesiapan penyedia jasa. Dokumen seperti NIB, NPWP, asosiasi profesi, SBU, dan profil tenaga ahli membantu pemberi kerja menilai kapasitas konsultan.\n\nKredensial bukan sekadar kelengkapan administrasi. Dokumen tersebut menunjukkan ruang lingkup pekerjaan yang dapat ditangani, dasar legal operasional, serta komitmen perusahaan terhadap standar profesional.\n\nMitra Reka menyusun informasi legalitas dan layanan agar mudah dibaca dalam kebutuhan tender, proposal, dan komunikasi awal dengan calon pemberi kerja.",
                'image_path' => 'images/mireka/project-1.png',
                'published_at' => $now->copy()->subDay(),
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('news_articles');
    }
};
