<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap {{ $employee->name }} - Mitra Reka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --navy:#07113d; --blue:#1599d3; --ink:#112033; --muted:#6b7b91; --line:#e3eaf2; --bg:#f4f7fb; }
        * { box-sizing:border-box; } body { margin:0; background:var(--bg); color:var(--ink); font-family:Inter, ui-sans-serif, system-ui, sans-serif; }
        .top { background:var(--navy); color:#fff; padding:18px 0; box-shadow:0 3px 14px #07113d22; }
        .wrap { width:min(1280px, calc(100% - 40px)); margin:auto; }
        .top .wrap { display:flex; justify-content:space-between; align-items:center; gap:16px; }
        .brand { font-weight:900; letter-spacing:.02em; } .brand small { display:block; color:#a9c4db; margin-top:3px; font-size:.68rem; font-weight:700; }
        .back { display:inline-flex; align-items:center; gap:8px; color:#fff; text-decoration:none; border:1px solid #ffffff45; border-radius:9px; padding:9px 12px; font-size:.8rem; font-weight:800; }
        main { padding:30px 0 48px; } .title { display:flex; justify-content:space-between; gap:18px; align-items:end; margin-bottom:18px; }
        h1 { margin:0; font-size:1.65rem; } .subtitle { margin:6px 0 0; color:var(--muted); font-size:.9rem; }
        .profile { display:flex; align-items:center; gap:14px; background:#fff; padding:16px; border:1px solid var(--line); border-radius:14px; box-shadow:0 5px 16px #07113d0b; }
        .profile img,.avatar { width:68px; height:68px; border-radius:50%; object-fit:cover; border:2px solid #b7e6fa; } .avatar { display:grid; place-items:center; background:#e0f4fe; color:#0876ac; font-weight:900; font-size:1.2rem; }
        .profile small { display:block; color:var(--muted); margin-top:4px; font-size:.72rem; }
        .stat-grid { display:grid; grid-template-columns:repeat(6,1fr); gap:12px; margin:18px 0; }
        .stat { background:#fff; border:1px solid var(--line); border-radius:13px; padding:15px; text-align:center; box-shadow:0 5px 16px #07113d08; }
        .stat i { color:var(--blue); } .stat span { display:block; margin-top:8px; color:var(--muted); font-size:.62rem; font-weight:800; text-transform:uppercase; } .stat strong { display:block; margin-top:5px; font-size:1.35rem; }
        .panel { background:#fff; border:1px solid var(--line); border-radius:14px; overflow:hidden; box-shadow:0 5px 16px #07113d08; } .panel-head { padding:17px 20px; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--line); }
        .panel-head h2 { margin:0; font-size:1rem; } .table-wrap { overflow:auto; } table { width:100%; min-width:940px; border-collapse:collapse; } th { background:var(--navy); color:#fff; padding:11px 10px; text-align:left; font-size:.66rem; text-transform:uppercase; } td { padding:11px 10px; border-bottom:1px solid var(--line); font-size:.78rem; } tr:nth-child(even) td { background:#fafcff; }
        .tag,.status,.detail { display:inline-flex; align-items:center; gap:5px; border-radius:99px; padding:4px 8px; font-size:.65rem; font-weight:800; } .office { background:#e0f2fe; color:#0876ac; } .field { background:#dcfce7; color:#087443; } .present { background:#dcfce7; color:#087443; } .late { background:#fef3c7; color:#b45309; } .detail { border-radius:7px; background:#e0f2fe; color:#0876ac; text-decoration:none; }
        .empty { padding:45px; text-align:center; color:var(--muted); } @media(max-width:800px) { .wrap { width:min(100% - 24px, 1280px); } .title { align-items:start; flex-direction:column; } .stat-grid { grid-template-columns:repeat(3,1fr); } .top .wrap { align-items:flex-start; } } @media(max-width:450px) { .stat-grid { grid-template-columns:repeat(2,1fr); } }
    </style>
</head>
<body>
    <header class="top"><div class="wrap"><div class="brand">MITRA REKA INFRASTRUKTUR<small>MONITORING ABSENSI KARYAWAN</small></div><a class="back" href="{{ url('/admin/absensi?month='.$month) }}"><i class="fas fa-arrow-left"></i> Kembali ke Rekap</a></div></header>
    <main class="wrap">
        <div class="title"><div><h1>Rekap Absensi Karyawan</h1><p class="subtitle">Riwayat kehadiran {{ $period }}</p></div></div>
        <section class="profile">
            @if($employee->photo_path)<img src="{{ asset('storage/'.$employee->photo_path) }}" alt="{{ $employee->name }}">@else<div class="avatar">{{ strtoupper(mb_substr($employee->name, 0, 1)) }}</div>@endif
            <div><strong>{{ $employee->name }}</strong><small>{{ $employee->employee_code }}</small><small>{{ $employee->division ?: '—' }}</small></div>
        </section>
        <section class="stat-grid">
            @foreach ([['fa-calendar-days','Total hari kerja',$summary['days']],['fa-circle-check','Hadir',$summary['present']],['fa-clock','Terlambat',$summary['late']],['fa-building','Absen kantor',$summary['office']],['fa-location-dot','Absen lapangan',$summary['field']],['fa-circle-xmark','Tidak hadir',$summary['absent']]] as [$icon,$label,$value])
                <div class="stat"><i class="fas {{ $icon }}"></i><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
            @endforeach
        </section>
        <section class="panel"><div class="panel-head"><h2><i class="fas fa-table-list" style="color:#1599d3"></i> Detail Kehadiran</h2><span class="subtitle">{{ $records->count() }} catatan</span></div><div class="table-wrap"><table><thead><tr><th>No</th><th>Tanggal</th><th>Hari</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Jenis Absen</th><th>Lokasi</th><th>Keterangan</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            @forelse($records as $index => $record)
                @php $field = $record->check_in_method === 'field'; $location = $field ? ($record->check_in_address ?: 'Koordinat lapangan') : ($record->workLocation?->name ?? 'Kantor'); @endphp
                <tr><td>{{ $index + 1 }}</td><td>{{ $record->attendance_date->format('d M Y') }}</td><td>{{ $record->attendance_date->translatedFormat('l') }}</td><td>{{ $record->check_in_at?->format('H:i') ?? '-' }}</td><td>{{ $record->check_out_at?->format('H:i') ?? '-' }}</td><td><span class="tag {{ $field ? 'field' : 'office' }}"><i class="fas {{ $field ? 'fa-location-dot' : 'fa-building' }}"></i>{{ $field ? 'Lapangan' : 'Kantor' }}</span></td><td>{{ $location }}</td><td>{{ $record->check_out_activity ?: $record->check_in_activity ?: $record->note ?: '-' }}</td><td><span class="status {{ $record->status === 'late' ? 'late' : 'present' }}">{{ $record->status === 'late' ? 'Terlambat' : 'Hadir' }}</span></td><td><a class="detail" href="{{ route('admin.attendance.record-detail', $record) }}"><i class="fas fa-eye"></i> Detail</a></td></tr>
            @empty
                <tr><td colspan="10" class="empty">Belum ada absensi pada periode ini.</td></tr>
            @endforelse
        </tbody></table></div></section>
    </main>
</body>
</html>
