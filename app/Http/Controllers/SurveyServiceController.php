<?php

namespace App\Http\Controllers;

use App\Models\ServiceOffering;
use App\Models\SurveyService;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SurveyServiceController extends Controller
{
    public function __invoke(): View
    {
        /*$surveyServices = [
            [
                'title' => 'Survei LHR',
                'image' => 'images/services/lhr.jpg',
                'icon' => 'traffic',
                'what' => 'Survei LHR atau Lalu Lintas Harian Rata-rata adalah pengumpulan data volume, komposisi, arah pergerakan, dan karakteristik kendaraan pada ruas jalan atau simpang. Data ini menjadi dasar untuk memahami beban lalu lintas aktual dan pola pergerakan pengguna jalan.',
                'why' => 'Survei ini dilakukan untuk mendukung perencanaan transportasi, evaluasi kapasitas jalan, kajian dampak lalu lintas, desain geometrik, penanganan simpang, dan penyusunan strategi manajemen lalu lintas.',
                'applications' => ['Perencanaan jalan dan simpang', 'Analisis kapasitas ruas', 'Kajian andalalin', 'Evaluasi kebutuhan pelebaran jalan'],
                'benefits' => ['Memberikan dasar kuantitatif untuk keputusan desain transportasi', 'Mengidentifikasi jam puncak dan pola kendaraan dominan', 'Mendukung proyeksi kebutuhan prasarana jalan'],
                'deliverables' => ['Rekapitulasi volume lalu lintas', 'Analisis jam puncak dan komposisi kendaraan', 'Grafik fluktuasi lalu lintas', 'Laporan rekomendasi teknis'],
            ],
            [
                'title' => 'Survei Topografi',
                'image' => 'images/services/topografi.jpg',
                'icon' => 'map',
                'what' => 'Survei topografi adalah pengukuran posisi horizontal dan vertikal permukaan tanah, bangunan, utilitas, jalan, saluran, dan elemen eksisting lain di lapangan. Hasilnya menggambarkan kontur dan kondisi nyata lokasi proyek.',
                'why' => 'Survei ini diperlukan agar perencana memiliki basis data geospasial yang akurat untuk desain infrastruktur, perhitungan volume, penataan tapak, dan pengendalian elevasi konstruksi.',
                'applications' => ['DED jalan, drainase, dan kawasan', 'Perencanaan tapak bangunan', 'Normalisasi sungai dan saluran', 'Pemetaan utilitas eksisting'],
                'benefits' => ['Mengurangi risiko kesalahan elevasi dan posisi desain', 'Mempercepat penyusunan gambar rencana', 'Menyediakan data kontur untuk analisis teknis'],
                'deliverables' => ['Peta topografi', 'Data koordinat dan elevasi', 'Kontur digital', 'File CAD/GIS dan laporan pengukuran'],
            ],
            [
                'title' => 'Survei Bathimetri',
                'image' => 'images/services/bathimetri.jpg',
                'icon' => 'wave',
                'what' => 'Survei bathimetri adalah pengukuran kedalaman dasar perairan, sungai, waduk, dan wilayah pantai untuk mengetahui morfologi bawah air. Pengukuran dilakukan dengan peralatan hidrografi dan referensi pasang surut.',
                'why' => 'Survei ini dilakukan untuk mendukung desain dermaga, alur pelayaran, pengendalian sedimentasi, pekerjaan pengerukan, perencanaan bangunan air, dan kajian pesisir.',
                'applications' => ['Perencanaan pelabuhan dan dermaga', 'Analisis sedimentasi sungai', 'Desain bangunan pantai', 'Monitoring volume pengerukan'],
                'benefits' => ['Menampilkan bentuk dasar perairan secara terukur', 'Mendukung keselamatan dan desain konstruksi perairan', 'Menjadi dasar perhitungan volume sedimen'],
                'deliverables' => ['Peta kontur kedalaman', 'Profil melintang perairan', 'Data sounding', 'Laporan hidrografi dan rekomendasi teknis'],
            ],
            [
                'title' => 'Survei Soil Investigation (Boring, Sondir, DCP)',
                'image' => 'images/services/soil-investigation.jpg',
                'icon' => 'soil',
                'what' => 'Soil investigation adalah penyelidikan tanah melalui boring, sondir, DCP, dan pengujian pendukung untuk mengetahui stratigrafi, daya dukung, kepadatan, serta karakteristik geoteknik tanah.',
                'why' => 'Penyelidikan ini diperlukan untuk menentukan tipe pondasi, menilai stabilitas tanah, mengurangi risiko penurunan, dan memastikan desain struktur sesuai kondisi geoteknik aktual.',
                'applications' => ['Desain pondasi bangunan dan jembatan', 'Perencanaan jalan dan timbunan', 'Stabilitas lereng', 'Evaluasi tanah dasar konstruksi'],
                'benefits' => ['Menentukan parameter tanah yang dibutuhkan perencana struktur', 'Mengurangi risiko kegagalan pondasi', 'Mendukung rekomendasi perbaikan tanah'],
                'deliverables' => ['Log boring dan hasil sondir', 'Nilai DCP/CBR indikatif', 'Profil lapisan tanah', 'Rekomendasi daya dukung dan pondasi'],
            ],
            [
                'title' => 'Survei Mangrove',
                'image' => 'images/services/mangrove.jpg',
                'icon' => 'leaf',
                'what' => 'Survei mangrove adalah identifikasi kondisi ekosistem mangrove, termasuk sebaran, kerapatan, jenis vegetasi, kesehatan tegakan, dan tekanan lingkungan pada kawasan pesisir.',
                'why' => 'Survei ini dilakukan untuk mendukung kajian lingkungan, rehabilitasi pesisir, perencanaan kawasan, pengendalian abrasi, dan pemenuhan dokumen perizinan lingkungan.',
                'applications' => ['Kajian lingkungan pesisir', 'Rencana rehabilitasi mangrove', 'Inventarisasi keanekaragaman hayati', 'Pemantauan dampak pembangunan'],
                'benefits' => ['Memetakan kondisi ekologis secara terukur', 'Mendukung keputusan konservasi dan mitigasi dampak', 'Menjadi dasar program restorasi pesisir'],
                'deliverables' => ['Peta sebaran mangrove', 'Data jenis dan kerapatan vegetasi', 'Analisis kondisi ekosistem', 'Rekomendasi pengelolaan lingkungan'],
            ],
            [
                'title' => 'Survei Lingkungan',
                'image' => 'images/services/lingkungan.jpg',
                'icon' => 'environment',
                'what' => 'Survei lingkungan adalah pengumpulan data kondisi fisik, kimia, biologi, sosial, dan rona awal lingkungan pada area rencana kegiatan atau wilayah terdampak.',
                'why' => 'Kegiatan ini diperlukan untuk menyusun kajian lingkungan, mengidentifikasi potensi dampak, merancang pengelolaan dan pemantauan, serta memastikan pembangunan sesuai prinsip keberlanjutan.',
                'applications' => ['AMDAL, UKL-UPL, dan dokumen lingkungan', 'Monitoring kualitas lingkungan', 'Kajian dampak proyek infrastruktur', 'Evaluasi kepatuhan lingkungan'],
                'benefits' => ['Memberikan gambaran rona awal yang objektif', 'Mendukung mitigasi risiko lingkungan', 'Memperkuat dasar pengambilan keputusan proyek'],
                'deliverables' => ['Data rona lingkungan', 'Hasil pengamatan dan sampling', 'Analisis potensi dampak', 'Laporan survei dan rekomendasi pengelolaan'],
            ],
            [
                'title' => 'Survei Data Pasang Surut',
                'image' => 'images/services/pasang-surut.jpg',
                'icon' => 'tide',
                'what' => 'Survei pasang surut adalah pengamatan perubahan muka air laut atau perairan dalam periode tertentu untuk memperoleh karakteristik elevasi air dan datum vertikal.',
                'why' => 'Data pasang surut dibutuhkan dalam desain pelabuhan, bangunan pantai, survei bathimetri, analisis banjir rob, drainase pesisir, dan penentuan elevasi konstruksi di kawasan perairan.',
                'applications' => ['Desain dermaga dan revetment', 'Koreksi data bathimetri', 'Kajian banjir pesisir', 'Penentuan elevasi rencana bangunan air'],
                'benefits' => ['Menjamin referensi elevasi perairan lebih akurat', 'Mendukung keselamatan desain wilayah pesisir', 'Menjadi dasar analisis hidrodinamika sederhana'],
                'deliverables' => ['Grafik pasang surut', 'Data muka air periodik', 'Analisis elevasi penting', 'Rekomendasi datum dan elevasi rencana'],
            ],
            [
                'title' => 'Survei Toponimi',
                'image' => 'images/services/toponimi.jpg',
                'icon' => 'pin',
                'what' => 'Survei toponimi adalah pengumpulan, verifikasi, dan pendokumentasian nama unsur geografis seperti desa, sungai, gunung, jalan, pulau, kawasan, dan objek penting lainnya.',
                'why' => 'Survei ini dilakukan untuk memastikan konsistensi penamaan wilayah, mendukung pemetaan dasar, administrasi ruang, sistem informasi geografis, dan dokumentasi resmi proyek.',
                'applications' => ['Penyusunan peta wilayah', 'Inventarisasi nama rupabumi', 'Basis data GIS', 'Dokumen perencanaan tata ruang'],
                'benefits' => ['Mengurangi kesalahan identifikasi lokasi', 'Memperkuat validitas data spasial', 'Mendukung integrasi peta dengan data administrasi'],
                'deliverables' => ['Daftar nama unsur geografis', 'Koordinat objek toponimi', 'Dokumentasi lapangan', 'Peta dan basis data toponimi'],
            ],
            [
                'title' => 'Sub Bottom Profiler',
                'image' => 'images/services/sub-bottom-profiler.jpg',
                'icon' => 'profile',
                'what' => 'Sub Bottom Profiler adalah survei geofisika perairan untuk menggambarkan lapisan sedimen di bawah dasar laut, sungai, atau danau menggunakan gelombang akustik.',
                'why' => 'Survei ini diperlukan untuk memahami ketebalan sedimen, indikasi lapisan keras, kondisi bawah dasar perairan, dan potensi hambatan bagi pekerjaan dredging, pondasi laut, atau instalasi kabel/pipa.',
                'applications' => ['Investigasi alur pelayaran', 'Desain pipa dan kabel bawah laut', 'Kajian sedimentasi', 'Pekerjaan reklamasi dan pengerukan'],
                'benefits' => ['Memberikan gambaran bawah dasar perairan tanpa penggalian langsung', 'Mengurangi ketidakpastian kondisi sedimen', 'Mendukung optimasi metode konstruksi perairan'],
                'deliverables' => ['Penampang sub-bottom', 'Interpretasi lapisan sedimen', 'Peta ketebalan sedimen', 'Laporan interpretasi geofisika'],
            ],
            [
                'title' => 'Georadar',
                'image' => 'images/services/georadar.jpg',
                'icon' => 'radar',
                'what' => 'Georadar atau Ground Penetrating Radar adalah metode geofisika non-destruktif untuk mendeteksi objek dan perubahan lapisan bawah permukaan menggunakan gelombang elektromagnetik.',
                'why' => 'Survei ini dilakukan untuk mengidentifikasi utilitas bawah tanah, rongga, struktur tertanam, perubahan lapisan, dan potensi anomali tanpa pembongkaran besar.',
                'applications' => ['Deteksi utilitas bawah tanah', 'Pemeriksaan perkerasan dan struktur', 'Identifikasi void atau rongga', 'Investigasi lokasi konstruksi padat utilitas'],
                'benefits' => ['Meminimalkan risiko kerusakan utilitas saat konstruksi', 'Cepat dan non-destruktif', 'Membantu menentukan titik investigasi lanjutan'],
                'deliverables' => ['Radargram', 'Peta indikasi anomali', 'Interpretasi kedalaman objek', 'Laporan temuan lapangan'],
            ],
            [
                'title' => 'Geolistrik',
                'image' => 'images/services/geolistrik.jpg',
                'icon' => 'bolt',
                'what' => 'Survei geolistrik adalah investigasi bawah permukaan dengan mengukur resistivitas tanah dan batuan untuk menginterpretasikan litologi, air tanah, rekahan, atau zona lemah.',
                'why' => 'Survei ini dilakukan untuk mendukung eksplorasi air tanah, kajian geoteknik, identifikasi bidang gelincir, investigasi intrusi air laut, dan pemetaan kondisi bawah permukaan.',
                'applications' => ['Eksplorasi air tanah', 'Studi longsoran', 'Investigasi tanah dan batuan', 'Kajian intrusi salinitas'],
                'benefits' => ['Menampilkan indikasi kondisi bawah permukaan secara efisien', 'Membantu menentukan titik bor yang lebih tepat', 'Mendukung analisis geoteknik dan hidrogeologi'],
                'deliverables' => ['Penampang resistivitas', 'Interpretasi litologi indikatif', 'Rekomendasi titik investigasi', 'Laporan geolistrik'],
            ],
            [
                'title' => 'Pengujian Sample Air',
                'image' => 'images/services/sample-air.jpg',
                'icon' => 'water',
                'what' => 'Pengujian sample air adalah pengambilan dan analisis kualitas air permukaan, air tanah, air laut, atau air limbah berdasarkan parameter fisika, kimia, dan biologi yang relevan.',
                'why' => 'Pengujian dilakukan untuk mengetahui status mutu air, memenuhi kebutuhan dokumen lingkungan, mengevaluasi dampak kegiatan, dan memastikan kesesuaian dengan baku mutu.',
                'applications' => ['AMDAL dan UKL-UPL', 'Monitoring air sungai dan drainase', 'Evaluasi air limbah', 'Kajian sumber air baku'],
                'benefits' => ['Memberikan data laboratorium yang dapat dipertanggungjawabkan', 'Mendukung evaluasi kepatuhan terhadap baku mutu', 'Menjadi dasar rekomendasi pengelolaan air'],
                'deliverables' => ['Hasil uji laboratorium', 'Dokumentasi sampling', 'Analisis terhadap baku mutu', 'Laporan kualitas air'],
            ],
            [
                'title' => 'Pengujian Sedimen',
                'image' => 'images/services/sedimen.jpg',
                'icon' => 'layers',
                'what' => 'Pengujian sedimen adalah pengambilan dan analisis material dasar sungai, danau, waduk, atau laut untuk mengetahui karakteristik fisik, kimia, dan potensi kontaminan.',
                'why' => 'Pengujian ini diperlukan dalam kajian pengerukan, sedimentasi, lingkungan perairan, perencanaan pengelolaan material, dan evaluasi dampak kegiatan di wilayah perairan.',
                'applications' => ['Kajian dredging', 'Monitoring sedimentasi', 'Evaluasi kualitas sedimen', 'Perencanaan pengelolaan material keruk'],
                'benefits' => ['Menentukan karakteristik material dasar perairan', 'Mendukung keputusan pemanfaatan atau pembuangan sedimen', 'Mengidentifikasi potensi risiko lingkungan'],
                'deliverables' => ['Hasil uji laboratorium sedimen', 'Klasifikasi ukuran butir', 'Analisis parameter kimia terkait', 'Laporan interpretasi sedimen'],
            ],
            [
                'title' => 'Pengujian Kualitas Udara (Ambient)',
                'image' => 'images/services/kualitas-udara.jpg',
                'icon' => 'air',
                'what' => 'Pengujian kualitas udara ambient adalah pengukuran parameter udara di lingkungan terbuka untuk mengetahui kondisi udara sekitar lokasi kegiatan atau area terdampak.',
                'why' => 'Pengujian ini dilakukan untuk menyusun rona awal lingkungan, memantau dampak operasional, mengevaluasi kepatuhan baku mutu, dan mendukung pengelolaan kualitas udara.',
                'applications' => ['Dokumen lingkungan', 'Monitoring kawasan konstruksi', 'Evaluasi area industri dan jalan', 'Kajian dampak emisi kegiatan'],
                'benefits' => ['Memberikan data kualitas udara yang objektif', 'Mendukung pengendalian debu dan emisi', 'Membantu memenuhi persyaratan lingkungan'],
                'deliverables' => ['Hasil pengukuran parameter udara', 'Dokumentasi titik sampling', 'Perbandingan dengan baku mutu', 'Laporan kualitas udara ambient'],
            ],
            [
                'title' => 'Survei LiDAR',
                'image' => 'images/services/lidar.jpg',
                'icon' => 'scan',
                'what' => 'Survei LiDAR adalah pemetaan menggunakan sensor laser untuk menghasilkan point cloud berkerapatan tinggi yang merekam bentuk permukaan, vegetasi, bangunan, dan objek lapangan secara detail.',
                'why' => 'Survei ini dilakukan untuk memperoleh data elevasi cepat dan presisi pada area luas atau kompleks, terutama untuk perencanaan koridor infrastruktur, pemodelan 3D, dan analisis permukaan.',
                'applications' => ['Pemetaan koridor jalan dan sungai', 'Model elevasi digital', 'Inventarisasi aset dan utilitas', 'Analisis banjir dan kontur detail'],
                'benefits' => ['Menghasilkan data spasial detail dengan produktivitas tinggi', 'Mendukung model 3D dan analisis elevasi', 'Efektif untuk area luas dan sulit dijangkau'],
                'deliverables' => ['Point cloud', 'Digital Terrain Model dan Digital Surface Model', 'Kontur detail', 'Peta ortho dan laporan pemrosesan'],
            ],
            [
                'title' => 'Survei Drone, Mapping dan Videography',
                'image' => 'images/services/drone-mapping.jpg',
                'icon' => 'drone',
                'what' => 'Survei drone, mapping, dan videography adalah pengambilan data udara menggunakan UAV untuk menghasilkan foto udara, orthomosaic, model permukaan, dokumentasi visual, dan video progres.',
                'why' => 'Layanan ini dilakukan untuk mempercepat pemetaan area, mendokumentasikan kondisi proyek, memantau progres konstruksi, dan menyajikan visual profesional untuk laporan maupun presentasi.',
                'applications' => ['Pemetaan kawasan dan koridor', 'Dokumentasi progres konstruksi', 'Inventarisasi lahan', 'Materi presentasi proyek'],
                'benefits' => ['Cepat, visual, dan mudah dipahami pemangku kepentingan', 'Mengurangi kebutuhan akses langsung ke area sulit', 'Mendukung monitoring berkala proyek'],
                'deliverables' => ['Orthophoto', 'Model 3D atau DSM', 'Foto dan video udara', 'Peta hasil pemrosesan dan laporan'],
            ],
            [
                'title' => 'Hammer Test',
                'image' => 'images/services/hammer-test.jpg',
                'icon' => 'hammer',
                'what' => 'Hammer test adalah pengujian non-destruktif pada beton menggunakan rebound hammer untuk memperkirakan keseragaman dan kuat tekan beton secara indikatif.',
                'why' => 'Pengujian dilakukan untuk evaluasi kualitas beton eksisting, investigasi struktur, pemeriksaan mutu pekerjaan, dan penentuan area yang memerlukan pengujian lanjutan.',
                'applications' => ['Audit struktur bangunan', 'Pemeriksaan jembatan dan beton eksisting', 'Quality control pekerjaan beton', 'Investigasi kerusakan struktur'],
                'benefits' => ['Cepat dan tidak merusak elemen struktur', 'Memberikan indikasi variasi mutu beton', 'Membantu menentukan titik core drill atau uji lanjutan'],
                'deliverables' => ['Data rebound number', 'Estimasi kuat tekan indikatif', 'Peta titik pengujian', 'Laporan evaluasi mutu beton'],
            ],
            [
                'title' => 'UPV (Ultrasonic Pulse Velocity)',
                'image' => 'images/services/upv.jpg',
                'icon' => 'pulse',
                'what' => 'UPV adalah pengujian non-destruktif yang mengukur kecepatan rambat gelombang ultrasonik pada beton untuk menilai homogenitas, kualitas, dan indikasi cacat internal.',
                'why' => 'Pengujian ini dilakukan untuk mengevaluasi integritas beton, mendeteksi area lemah, memeriksa keseragaman material, dan mendukung asesmen kondisi struktur eksisting.',
                'applications' => ['Audit struktur beton', 'Evaluasi elemen jembatan dan gedung', 'Pemeriksaan kualitas beton massal', 'Investigasi pasca kerusakan'],
                'benefits' => ['Non-destruktif dan dapat dilakukan di banyak titik', 'Memberikan indikasi kualitas internal beton', 'Mendukung keputusan perbaikan struktur'],
                'deliverables' => ['Nilai kecepatan gelombang ultrasonik', 'Klasifikasi kualitas beton', 'Peta titik pengujian', 'Laporan interpretasi UPV'],
            ],
            [
                'title' => 'UPV Crack Test',
                'image' => 'images/services/upv-crack-test.jpg',
                'icon' => 'crack',
                'what' => 'UPV crack test adalah aplikasi metode ultrasonik untuk mengestimasi kedalaman retak dan memahami karakter retakan pada elemen beton tanpa pembongkaran langsung.',
                'why' => 'Pengujian dilakukan untuk menilai tingkat kerusakan retak, menentukan prioritas perbaikan, dan mendukung rekomendasi metode injeksi, perkuatan, atau monitoring lanjutan.',
                'applications' => ['Investigasi retak balok, pelat, dan kolom', 'Evaluasi struktur pasca gempa atau beban berlebih', 'Pemeriksaan beton eksisting', 'Perencanaan perbaikan struktur'],
                'benefits' => ['Membantu membedakan retak permukaan dan retak dalam', 'Mengurangi pembongkaran investigatif', 'Memberikan dasar teknis untuk perbaikan'],
                'deliverables' => ['Estimasi kedalaman retak', 'Dokumentasi lokasi retakan', 'Interpretasi hasil ultrasonik', 'Rekomendasi tindak lanjut'],
            ],
            [
                'title' => 'Scanning Rebar',
                'image' => 'images/services/scanning-rebar.jpg',
                'icon' => 'rebar',
                'what' => 'Scanning rebar adalah deteksi tulangan dalam beton untuk mengetahui posisi, jarak, arah, dan estimasi selimut beton menggunakan alat pemindai non-destruktif.',
                'why' => 'Survei ini dilakukan sebelum coring, pembobokan, perkuatan, atau audit struktur agar pekerjaan tidak merusak tulangan utama dan data struktur eksisting lebih jelas.',
                'applications' => ['Audit struktur beton bertulang', 'Persiapan core drill', 'Pekerjaan retrofit dan perkuatan', 'Verifikasi posisi tulangan'],
                'benefits' => ['Mengurangi risiko terpotongnya tulangan saat pekerjaan', 'Memperjelas kondisi struktur tersembunyi', 'Mendukung desain perkuatan yang lebih akurat'],
                'deliverables' => ['Peta posisi tulangan', 'Estimasi spacing dan cover beton', 'Dokumentasi titik scanning', 'Laporan hasil deteksi rebar'],
            ],
            [
                'title' => 'HPT (Half Cell Potential Test)',
                'image' => 'images/services/half-cell-potential.jpg',
                'icon' => 'corrosion',
                'what' => 'Half Cell Potential Test adalah pengujian elektrokimia untuk menilai potensi korosi tulangan pada beton bertulang melalui pengukuran beda potensial pada permukaan beton.',
                'why' => 'Pengujian ini dilakukan untuk mengevaluasi risiko korosi, merencanakan perbaikan struktur, menentukan area prioritas rehabilitasi, dan mendukung asesmen umur layan struktur.',
                'applications' => ['Evaluasi jembatan dan struktur laut', 'Audit gedung eksisting', 'Investigasi korosi tulangan', 'Perencanaan pemeliharaan struktur'],
                'benefits' => ['Mengidentifikasi area dengan probabilitas korosi lebih tinggi', 'Mendukung strategi perbaikan yang tepat sasaran', 'Memperkuat dasar keputusan rehabilitasi'],
                'deliverables' => ['Peta kontur potensial korosi', 'Data pengukuran half cell', 'Interpretasi probabilitas korosi', 'Laporan rekomendasi penanganan'],
            ],
            [
                'title' => 'Core Drill Test',
                'image' => 'images/services/core-drill-test.jpg',
                'icon' => 'core',
                'what' => 'Core drill test adalah pengambilan sampel inti beton dari elemen struktur untuk diuji di laboratorium sehingga diperoleh kuat tekan aktual dan informasi kondisi material.',
                'why' => 'Pengujian ini dilakukan saat dibutuhkan verifikasi kuat tekan beton eksisting, validasi hasil uji non-destruktif, investigasi mutu struktur, atau dasar desain perkuatan.',
                'applications' => ['Audit struktur dan kelayakan bangunan', 'Verifikasi mutu beton', 'Investigasi kegagalan struktur', 'Perencanaan retrofit'],
                'benefits' => ['Memberikan data kuat tekan aktual dari sampel struktur', 'Meningkatkan kepastian asesmen teknis', 'Menjadi rujukan kalibrasi hasil NDT'],
                'deliverables' => ['Sampel inti beton', 'Hasil uji kuat tekan laboratorium', 'Dokumentasi titik coring', 'Laporan evaluasi dan rekomendasi'],
            ],
        ];*/

        $managedSurveyOfferings = ServiceOffering::query()
            ->where('is_published', true)
            ->where('type', 'non_construction')
            ->where(function ($query) {
                $query->where('title', 'like', '%Jasa Survey%')
                    ->orWhere('title', 'like', '%Jasa Survei%');
            })
            ->orderBy('sort_order')
            ->latest()
            ->get();
        $managedSurveyOffering = $managedSurveyOfferings->first(fn (ServiceOffering $offering) => $offering->imageUrls() !== [])
            ?? $managedSurveyOfferings->first();
        $managedGallery = $managedSurveyOffering?->imageUrls() ?? [];

        $surveyServices = SurveyService::query()->where('is_published', true)->orderBy('sort_order')->get()
            ->values()->map(function (SurveyService $service, int $index) {
                $gallery = $service->imageUrls();
                $fallback = asset('images/services/jasa-survei-hero.jpg');
                return ['id' => $service->id, 'number' => str_pad($index + 1, 2, '0', STR_PAD_LEFT), 'title' => $service->title,
                    'summary' => \Illuminate\Support\Str::limit($service->description ?: $service->title, 132), 'what' => $service->description ?: '-',
                    'objectives' => $service->objectives ?: [], 'benefits' => $service->benefits ?: [], 'applications' => $service->applications ?: [], 'deliverables' => $service->deliverables ?: [],
                    'icon' => 'map', 'image_url' => $gallery[0] ?? $fallback, 'gallery' => $gallery ?: [$fallback]];
            });

        if ($surveyServices->isEmpty() && $managedSurveyOffering) {
            $items = collect($managedSurveyOffering->items ?: [$managedSurveyOffering->title])->values();
            $fallback = asset('images/services/jasa-survei-hero.jpg');
            $surveyServices = $items->map(fn (string $title, int $index) => [
                'id' => 'service-offering-' . ($index + 1),
                'number' => str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                'title' => $title,
                'summary' => Str::limit($managedSurveyOffering->summary ?: $title, 132),
                'what' => $managedSurveyOffering->summary ?: '-',
                'objectives' => [],
                'benefits' => [],
                'applications' => [],
                'deliverables' => [],
                'icon' => 'map',
                'image_url' => $managedGallery[0] ?? $fallback,
                'gallery' => $managedGallery ?: [$fallback],
            ]);
        } elseif ($managedGallery !== []) {
            $surveyServices = $surveyServices->map(function (array $service) use ($managedGallery) {
                if (count($service['gallery']) === 1 && str_contains($service['gallery'][0], 'jasa-survei-hero.jpg')) {
                    $service['image_url'] = $managedGallery[0];
                    $service['gallery'] = $managedGallery;
                }

                return $service;
            });
        }

        return view('pages.services-survey', compact('surveyServices'));
    }
}
