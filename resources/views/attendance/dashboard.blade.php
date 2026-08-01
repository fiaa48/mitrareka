@extends('attendance.layout')
@section('title', 'Dashboard')
@section('styles')
<style>
.welcome{padding:24px;display:grid;grid-template-columns:auto 1fr auto;gap:20px;align-items:center}.avatar{width:74px;height:74px;border-radius:50%;object-fit:cover;background:#eaf2ff;color:var(--blue);display:grid;place-items:center;font-size:27px;font-weight:800}.welcome h2{margin:0 0 6px;font-size:21px}.welcome p{margin:0}.clock-box{border-left:1px solid var(--line);padding-left:25px;min-width:215px}.clock-box .date{font-size:12px}.clock{font-size:26px;font-weight:800;margin-top:7px}.section-title{font-size:16px;margin:28px 0 13px}.status-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;padding:14px}.status-card{padding:18px;border-radius:12px;background:#f7faff}.status-card.orange{background:#fffaf0}.status-card.green{background:#effbf4}.status-icon{width:36px;height:36px;display:grid;place-items:center;border-radius:9px;background:#e6f0ff;color:var(--blue);margin-bottom:15px}.orange .status-icon{background:#fff0d8;color:#ef8c00}.green .status-icon{background:#dcf7e8;color:#119653}.status-card small{color:var(--muted)}.status-card b{display:block;margin-top:5px;font-size:15px}.status-card span{display:block;margin-top:15px;font-weight:700}.cta{width:100%;margin-top:15px;padding:14px}.info{padding:15px 18px;margin-top:13px;font-size:13px}.info p{margin:7px 0}@media(max-width:720px){.welcome{grid-template-columns:auto 1fr}.clock-box{grid-column:1/-1;border-left:0;border-top:1px solid var(--line);padding:14px 0 0}.status-grid{grid-template-columns:1fr}.page-title{margin-bottom:15px}}
</style>
@endsection
@section('content')
<h1 class="page-title">Dashboard</h1>
<section class="card welcome">
    @if ($employee->photo_path)<img class="avatar" src="{{ asset('storage/' . $employee->photo_path) }}" alt="Foto {{ $employee->name }}">@else<div class="avatar">{{ strtoupper(substr($employee->name, 0, 1)) }}</div>@endif
    <div><h2>Halo, {{ $employee->name }} 👋</h2><p class="muted">Semangat bekerja hari ini!</p></div>
    <div class="clock-box"><div id="date" class="date muted"></div><div id="clock" class="clock"></div></div>
</section>
<section class="card" style="padding:18px;margin-top:16px"><h2 class="section-title" style="margin-top:0">Status Absensi Hari Ini</h2><div class="status-grid">
    <article class="status-card orange"><div class="status-icon"><i class="fa-regular fa-calendar"></i></div><small>Status Absen Masuk</small><b>{{ $todayAttendance?->check_in_at ? 'Sudah Absen Masuk' : 'Belum Absen Masuk' }}</b><span>{{ $todayAttendance?->check_in_at?->format('H:i') ?? '-' }} WIB</span></article>
    <article class="status-card"><div class="status-icon"><i class="fa-regular fa-calendar-check"></i></div><small>Status Absen Pulang</small><b>{{ $todayAttendance?->check_out_at ? 'Sudah Absen Pulang' : 'Belum Absen Pulang' }}</b><span>{{ $todayAttendance?->check_out_at?->format('H:i') ?? '-' }} WIB</span></article>
    <article class="status-card green"><div class="status-icon"><i class="fa-solid fa-circle-info"></i></div><small>Keterangan</small><b>{{ $todayAttendance?->check_out_at ? 'Absensi selesai' : 'Belum selesai absensi' }}</b><span>{{ $todayAttendance?->check_out_at ? 'Terima kasih, sampai jumpa.' : 'Jangan lupa absen pulang.' }}</span></article>
</div><a class="btn cta" href="{{ route('attendance.method') }}"><i class="fa-solid fa-qrcode"></i> Absen Sekarang</a></section>
<section class="card info"><b><i class="fa-regular fa-bell"></i> Informasi</b><p class="muted">Pastikan lokasi dan akses kamera Anda aktif saat melakukan absensi.</p></section>
@endsection
@section('scripts')
<script>const c=document.querySelector('#clock'),d=document.querySelector('#date');function tick(){const n=new Date();c.textContent=n.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit',timeZone:'Asia/Jakarta'});d.textContent=n.toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric',timeZone:'Asia/Jakarta'})}tick();setInterval(tick,1000)</script>
@endsection
