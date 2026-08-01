<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; }
        h1 { font-size: 18px; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #eaf2ff; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; font-size: 11px; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <table>
        <thead>
            <tr>
                <th>Nama karyawan</th>
                <th>Tanggal</th>
                <th>Jam masuk</th>
                <th>Jam pulang</th>
                <th>Jenis absensi</th>
                <th>Lokasi</th>
                <th>Keterangan</th>
                <th>Status absensi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $item)
                <tr>
                    <td>{{ $item->employee->name }}</td>
                    <td>{{ $item->attendance_date->format('d/m/Y') }}</td>
                    <td>{{ $item->check_in_at?->format('H:i') ?? '-' }}</td>
                    <td>{{ $item->check_out_at?->format('H:i') ?? '-' }}</td>
                    <td>{{ $item->check_in_method === 'field' ? 'Lapangan' : 'Kantor' }}</td>
                    <td>{{ $item->check_in_method === 'field' ? ($item->check_in_address ?: $item->check_in_latitude . ', ' . $item->check_in_longitude) : ($item->workLocation?->name ?? 'Kantor') }}</td>
                    <td>{{ $item->check_out_activity ?: $item->check_in_activity ?: $item->note ?: '-' }}</td>
                    <td>{{ $item->check_out_at ? 'Sudah pulang' : ($item->status === 'late' ? 'Terlambat' : 'Hadir') }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada data absensi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
