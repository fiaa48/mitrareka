@extends('attendance.layout')
@section('title', 'Pilih Metode Absensi')
@section('styles')
<style>.method-card{display:flex;gap:19px;padding:20px;margin:14px 0;text-decoration:none;color:inherit;align-items:center}.method-card:hover{border-color:#b8d1fb;box-shadow:0 9px 24px #1769e014}.method-icon{height:62px;width:62px;border-radius:13px;display:grid;place-items:center;font-size:26px;color:var(--blue);background:#eaf2ff}.method-card.field .method-icon{color:#159b58;background:#e7f8ee}.method-copy{flex:1}.method-copy h3{margin:0 0 7px;font-size:16px}.method-copy p{margin:0;line-height:1.6}.rules{padding:20px;margin-top:24px;background:#f2f7ff;border-color:#cfe0ff}.rules h3{margin:0 0 12px;color:#1855b5}.rules p{margin:8px 0}</style>
@endsection
@section('content')
<h1 class="page-title"><a href="{{ route('attendance.dashboard') }}" style="color:inherit;margin-right:13px"><i class="fa-solid fa-arrow-left" style="font-size:17px"></i></a>Pilih Metode Absensi</h1>
<p class="muted">Silakan pilih metode absensi yang akan digunakan.</p>
<a href="{{ route('attendance.office') }}" class="card method-card"><div class="method-icon"><i class="fa-solid fa-qrcode"></i></div><div class="method-copy"><h3>Absen di Kantor (QR Code)</h3><p class="muted">Scan QR Code yang tersedia di area kantor untuk absensi masuk atau pulang.</p></div><i class="fa-solid fa-chevron-right muted"></i></a>
<a href="{{ route('attendance.field') }}" class="card method-card field"><div class="method-icon"><i class="fa-solid fa-location-dot"></i></div><div class="method-copy"><h3>Absen Lapangan</h3><p class="muted">Lakukan absensi dengan selfie, lokasi GPS, dan keterangan aktivitas di luar kantor.</p></div><i class="fa-solid fa-chevron-right muted"></i></a>
<section class="card rules"><h3><i class="fa-regular fa-clock"></i> Peraturan Waktu Absensi</h3><p>Absen Masuk: <b>08.00 – 12.30 WIB</b></p><p>Absen Pulang: <b>16.00 – 23.59 WIB</b></p><small>Setelah pukul 23.59, absensi dihitung untuk hari berikutnya.</small></section>
@endsection
