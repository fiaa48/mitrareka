<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            margin: 0;
            padding: 0;
            font-size: 11px;
        }
        /* Kop Surat */
        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            position: relative;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 11px;
        }
        .header .address {
            font-size: 10px;
            color: #333;
            margin-top: 5px;
        }
        .header-line-thin {
            border-bottom: 1px solid #000;
            margin-top: 2px;
        }
        
        /* Judul Dokumen */
        .doc-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .doc-title h2 {
            margin: 0;
            font-size: 14px;
            text-decoration: underline;
            text-transform: uppercase;
        }
        .doc-title p {
            margin: 5px 0 0;
            font-size: 11px;
        }

        /* Tabel Data */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: middle;
        }
        th {
            background-color: #ffffff;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 10px;
        }
        td {
            font-size: 10px;
        }
        .text-center { text-align: center; }
        
        /* Tanda Tangan */
        .signature-section {
            width: 100%;
            margin-top: 40px;
        }
        .signature-box {
            float: right;
            width: 250px;
            text-align: center;
        }
        .signature-box p {
            margin: 0 0 60px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }
        
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
    </style>
</head>
<body>

    <!-- Kop Surat -->
    <div class="header">
        <table style="width: 100%; border: none; margin-bottom: 0;">
            <tr>
                <td style="width: 80px; border: none; text-align: left; padding: 0;">
                    @php
                        $logoPath = public_path('images/mireka/logo.png');
                        $logoData = '';
                        if(file_exists($logoPath)) {
                            $logoData = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
                        }
                    @endphp
                    @if($logoData)
                        <img src="{{ $logoData }}" style="width: 70px; height: auto;">
                    @endif
                </td>
                <td style="border: none; text-align: center; padding: 0;">
                    <h1 style="margin: 0; font-size: 20px; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">PT. MITRA REKA CIPTA</h1>
                    <p style="font-size: 10px; color: #333; margin-top: 5px; margin-bottom: 0;">
                        Gedung Perkantoran Mitra Reka Lantai 3<br>
                        Jl. Jendral Sudirman Kav. 21, Jakarta Pusat 10220<br>
                        Telp: (021) 1234567 | Email: hr@mitrareka.com | Web: www.mitrareka.com
                    </p>
                </td>
                <td style="width: 80px; border: none; padding: 0;"></td>
            </tr>
        </table>
        <div class="header-line-thin"></div>
    </div>

    <!-- Judul Laporan -->
    <div class="doc-title">
        <h2>LAPORAN REKAPITULASI ABSENSI KARYAWAN</h2>
        <p><strong>{{ $title }}</strong></p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</p>
    </div>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="18%">Nama Karyawan</th>
                <th width="10%">Tanggal</th>
                <th width="8%">Masuk</th>
                <th width="8%">Pulang</th>
                <th width="10%">Metode</th>
                <th width="25%">Lokasi / Keterangan</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $index => $item)
                @php
                    $isField = $item->check_in_method === 'field';
                    $location = $isField 
                        ? ($item->check_in_address ?: $item->check_in_latitude . ', ' . $item->check_in_longitude) 
                        : ($item->workLocation?->name ?? 'Kantor');
                    $note = $item->check_out_activity ?: $item->check_in_activity ?: $item->note;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->employee->name }}</strong><br><span style="font-size:9px; color:#555;">{{ $item->employee->employee_code ?? '-' }}</span></td>
                    <td class="text-center">{{ $item->attendance_date->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $item->check_in_at?->format('H:i') ?? '-' }}</td>
                    <td class="text-center">{{ $item->check_out_at?->format('H:i') ?? '-' }}</td>
                    <td class="text-center">{{ $isField ? 'Lapangan' : 'Kantor' }}</td>
                    <td>
                        {{ $location }}
                        @if($note)
                        <br><span style="font-style:italic; font-size:9px; color:#333;">Catatan: "{{ $note }}"</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->check_out_at ? 'Selesai' : ($item->status === 'late' ? 'Terlambat' : 'Hadir') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data absensi untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="signature-section clearfix">
        <div class="signature-box">
            <p>Jakarta, {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}<br>Mengetahui,</p>
            <div class="signature-name">HR Manager / Direktur</div>
            <div>PT. Mitra Reka Cipta</div>
        </div>
    </div>

</body>
</html>
