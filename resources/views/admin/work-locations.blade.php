@extends('admin.layouts.app')

@section('title', 'Master Lokasi Kantor')
@section('page_badge', 'Manajemen')
@section('page_title', 'Master Lokasi Kantor')

@section('content')
<style>
    /* ===== VARIABEL WARNA ===== */
    :root {
        --navy: #07113d;
        --blue: #1599d3;
        --muted: #6b7b91;
        --line: #dce3ec;
        --bg: #f4f7fb;
        --white: #ffffff;
        --radius: 12px;
        --shadow: 0 4px 16px rgba(7, 17, 61, 0.06);
    }

    /* ===== HEADER RECORD-DETAIL ===== */
    .record-header {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 24px 28px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.25s ease;
    }
    .record-header:hover {
        box-shadow: 0 8px 28px rgba(7, 17, 61, 0.08);
        transform: translateY(-2px);
    }
    .record-header .icon-box {
        width: 60px;
        height: 60px;
        background: rgba(21, 153, 211, 0.12);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--blue);
        font-size: 28px;
        flex-shrink: 0;
        border: 1px solid rgba(21, 153, 211, 0.2);
    }
    .record-header .title-group h1 {
        font-size: 1.6rem;
        font-weight: 900;
        color: var(--blue);
        margin: 0;
        letter-spacing: -0.5px;
    }
    .record-header .title-group p {
        color: var(--muted);
        font-size: 0.9rem;
        margin: 4px 0 0;
        font-weight: 500;
    }
    .record-header .badge-count {
        margin-left: auto;
        background: #f1f5f9;
        border: 1px solid var(--line);
        border-radius: 30px;
        padding: 6px 18px;
        font-weight: 700;
        font-size: 0.85rem;
        color: var(--navy);
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }
    .record-header .badge-count i {
        color: var(--blue);
    }

    /* ===== CARD ===== */
    .card {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 22px 24px;
        margin-bottom: 24px;
        transition: all 0.25s ease;
    }
    .card:hover {
        box-shadow: 0 8px 28px rgba(7, 17, 61, 0.08);
        transform: translateY(-2px);
    }
    .card h2 {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--navy);
        margin: 0 0 16px 0;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 2px solid var(--bg);
        padding-bottom: 12px;
    }
    .card h2 i {
        color: var(--blue);
        width: 22px;
    }

    /* ===== FORM ===== */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    .form-grid .full {
        grid-column: span 3;
    }
    .field label {
        display: block;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: var(--muted);
        margin-bottom: 4px;
    }
    .field input,
    .field select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid var(--line);
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        transition: border 0.2s, box-shadow 0.2s;
        background: #fafcfe;
    }
    .field input:focus,
    .field select:focus {
        outline: none;
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(21, 153, 211, 0.15);
    }
    .field .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-top: 6px;
    }
    .field .checkbox-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--blue);
    }
    .field .checkbox-group label {
        font-weight: 700;
        text-transform: none;
        letter-spacing: 0;
        color: var(--ink);
        font-size: 0.85rem;
        margin: 0;
    }

    /* ===== BUTTONS ===== */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        border-radius: 8px;
        padding: 9px 18px;
        font-weight: 800;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .btn:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }
    .btn-primary {
        background: var(--blue);
        color: #fff;
    }
    .btn-primary:hover {
        background: #0f7bb3;
    }
    .btn-toggle {
        background: #eff6ff;
        color: #075985;
    }
    .btn-toggle:hover {
        background: #dbeafe;
    }
    .btn-danger {
        background: #fee2e2;
        color: #b91c1c;
    }
    .btn-danger:hover {
        background: #fecaca;
    }
    .btn-submit {
        background: var(--blue);
        color: #fff;
    }
    .btn-submit:hover {
        background: #0f7bb3;
    }

    /* ===== DAFTAR LOKASI ===== */
    .list-item {
        padding: 18px 0;
        border-bottom: 1px solid var(--line);
    }
    .list-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .list-item:first-child {
        padding-top: 0;
    }
    .list-item .row-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
    }
    .list-item .name {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--navy);
        margin-right: 8px;
    }
    .list-item .status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 12px;
        border-radius: 99px;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .list-item .status.on {
        background: #dcfce7;
        color: #15803d;
    }
    .list-item .status.off {
        background: #fee2e2;
        color: #b91c1c;
    }
    .list-item .details {
        color: var(--muted);
        font-size: 0.85rem;
        margin-top: 4px;
        line-height: 1.6;
    }
    .list-item .details .coord {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.8rem;
        background: #f1f5f9;
        padding: 2px 6px;
        border-radius: 4px;
    }
    .list-item .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }
    .list-item .actions .btn {
        font-size: 0.72rem;
        padding: 6px 14px;
    }

    /* ===== DETAILS / EDIT FORM ===== */
    details {
        margin-top: 12px;
    }
    details summary {
        cursor: pointer;
        font-weight: 700;
        color: var(--blue);
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.85rem;
        transition: color 0.2s;
    }
    details summary:hover {
        color: #0f7bb3;
    }
    details summary .chevron {
        transition: transform 0.3s ease;
        font-size: 0.7rem;
    }
    details[open] summary .chevron {
        transform: rotate(180deg);
    }
    details .edit-form {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--line);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 860px) {
        .form-grid {
            grid-template-columns: 1fr 1fr;
        }
        .form-grid .full {
            grid-column: span 2;
        }
    }
    @media (max-width: 600px) {
        .record-header {
            flex-wrap: wrap;
            padding: 18px;
        }
        .record-header .badge-count {
            margin-left: 0;
            width: 100%;
            justify-content: center;
        }
        .form-grid {
            grid-template-columns: 1fr;
        }
        .form-grid .full {
            grid-column: span 1;
        }
        .list-item .row-head {
            flex-direction: column;
        }
        .list-item .actions {
            width: 100%;
        }
    }
</style>

<div class="content-wrap" style="max-width:1180px;margin:0 auto;padding:24px 20px 48px;">

    <!-- ===== HEADER RECORD-DETAIL ===== -->
    <div class="record-header">
        <div class="icon-box">
            <i class="fas fa-map-marked-alt"></i>
        </div>
        <div class="title-group">
            <h1>Master Lokasi Kantor</h1>
            <p>GPS karyawan akan dibandingkan dengan semua lokasi yang berstatus aktif.</p>
        </div>
        <div class="badge-count">
            <i class="fas fa-location-dot"></i> Total {{ $locations->count() }} lokasi
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('status'))
        <div class="flash" style="padding:14px 18px;border-radius:var(--radius);margin-bottom:20px;font-weight:600;border-left:4px solid #22c55e;background:#dcfce7;color:#15803d;">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="flash" style="padding:14px 18px;border-radius:var(--radius);margin-bottom:20px;font-weight:600;border-left:4px solid #ef4444;background:#fee2e2;color:#b91c1c;">{{ $errors->first() }}</div>
    @endif

    <!-- ===== CARD: TAMBAH LOKASI ===== -->
    <section class="card">
        <h2><i class="fas fa-plus-circle"></i> Tambah Lokasi Kantor</h2>
        <form method="post" action="{{ route('admin.work-locations.store') }}" class="form-grid">
            @csrf

            <!-- Nama Kantor -->
            <div class="field">
                <label for="name">Nama Kantor</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}">
            </div>
            <!-- Provinsi -->
            <div class="field">
                <label for="province">Provinsi</label>
                <input type="text" name="province" id="province" value="{{ old('province') }}">
            </div>
            <!-- Kota/Kabupaten -->
            <div class="field">
                <label for="city">Kota/Kabupaten</label>
                <input type="text" name="city" id="city" value="{{ old('city') }}">
            </div>
            <!-- Alamat lengkap -->
            <div class="field">
                <label for="address">Alamat lengkap</label>
                <textarea name="address" id="address" rows="2">{{ old('address') }}</textarea>
            </div>
            <!-- Latitude -->
            <div class="field">
                <label for="latitude">Latitude (Lintang)</label>
                <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}">
            </div>
            <!-- Longitude -->
            <div class="field">
                <label for="longitude">Longitude (Bujur)</label>
                <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}">
            </div>
            <!-- Radius -->
            <div class="field">
                <label for="radius_meters">Radius absensi (meter)</label>
                <input type="number" name="radius_meters" id="radius_meters" value="{{ old('radius_meters') }}">
            </div>
            <!-- Lokasi aktif -->
            <div class="field" style="display:flex; align-items:center; gap:8px; padding-top:6px;">
                <input type="checkbox" name="is_active" id="is_active" value="1" checked style="width:18px;height:18px;accent-color:var(--blue);">
                <label for="is_active" style="font-weight:700;text-transform:none;letter-spacing:0;color:var(--navy);font-size:0.85rem;margin:0;">Lokasi aktif</label>
            </div>

            <div class="full" style="display:flex;justify-content:flex-end;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Tambahkan Lokasi
                </button>
            </div>
        </form>
    </section>

    <!-- ===== CARD: DAFTAR LOKASI ===== -->
    <section class="card">
        <h2><i class="fas fa-list"></i> Daftar Lokasi</h2>

        @forelse($locations as $location)
            <article class="list-item">
                <div class="row-head">
                    <div>
                        <span class="name">{{ $location->name }}</span>
                        <span class="status {{ $location->is_active ? 'on' : 'off' }}">
                            <i class="fas {{ $location->is_active ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                            {{ $location->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                        <div class="details">
                            {{ $location->address }} · {{ $location->city }}, {{ $location->province }}
                            <br>
                            <span class="coord">{{ $location->latitude }}, {{ $location->longitude }}</span>
                            · Radius {{ $location->radius_meters }} m
                        </div>
                    </div>
                    <div class="actions">
                        <form method="post" action="{{ route('admin.work-locations.toggle', $location) }}" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-toggle">
                                <i class="fas {{ $location->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                {{ $location->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <form method="post" action="{{ route('admin.work-locations.destroy', $location) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash-can"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Tombol ubah (accordion) -->
                <details>
                    <summary>
                        <i class="fas fa-pen-to-square"></i> Ubah lokasi
                        <span class="chevron"><i class="fas fa-chevron-down"></i></span>
                    </summary>
                    <div class="edit-form">
                        <form method="post" action="{{ route('admin.work-locations.update', $location) }}" class="form-grid">
                            @csrf
                            @method('PUT')

                            <!-- Nama Kantor -->
                            <div class="field">
                                <label for="edit_name_{{ $location->id }}">Nama Kantor</label>
                                <input type="text" name="name" id="edit_name_{{ $location->id }}" value="{{ old('name', $location->name) }}">
                            </div>
                            <!-- Provinsi -->
                            <div class="field">
                                <label for="edit_province_{{ $location->id }}">Provinsi</label>
                                <input type="text" name="province" id="edit_province_{{ $location->id }}" value="{{ old('province', $location->province) }}">
                            </div>
                            <!-- Kota/Kabupaten -->
                            <div class="field">
                                <label for="edit_city_{{ $location->id }}">Kota/Kabupaten</label>
                                <input type="text" name="city" id="edit_city_{{ $location->id }}" value="{{ old('city', $location->city) }}">
                            </div>
                            <!-- Alamat lengkap -->
                            <div class="field">
                                <label for="edit_address_{{ $location->id }}">Alamat lengkap</label>
                                <textarea name="address" id="edit_address_{{ $location->id }}" rows="2">{{ old('address', $location->address) }}</textarea>
                            </div>
                            <!-- Latitude -->
                            <div class="field">
                                <label for="edit_latitude_{{ $location->id }}">Latitude (Lintang)</label>
                                <input type="text" name="latitude" id="edit_latitude_{{ $location->id }}" value="{{ old('latitude', $location->latitude) }}">
                            </div>
                            <!-- Longitude -->
                            <div class="field">
                                <label for="edit_longitude_{{ $location->id }}">Longitude (Bujur)</label>
                                <input type="text" name="longitude" id="edit_longitude_{{ $location->id }}" value="{{ old('longitude', $location->longitude) }}">
                            </div>
                            <!-- Radius -->
                            <div class="field">
                                <label for="edit_radius_{{ $location->id }}">Radius absensi (meter)</label>
                                <input type="number" name="radius_meters" id="edit_radius_{{ $location->id }}" value="{{ old('radius_meters', $location->radius_meters) }}">
                            </div>
                            <!-- Lokasi aktif -->
                            <div class="field" style="display:flex; align-items:center; gap:8px; padding-top:6px;">
                                <input type="checkbox" name="is_active" id="edit_active_{{ $location->id }}" value="1" {{ old('is_active', $location->is_active) ? 'checked' : '' }} style="width:18px;height:18px;accent-color:var(--blue);">
                                <label for="edit_active_{{ $location->id }}" style="font-weight:700;text-transform:none;letter-spacing:0;color:var(--navy);font-size:0.85rem;margin:0;">Lokasi aktif</label>
                            </div>

                            <div class="full" style="display:flex;justify-content:flex-end;">
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-floppy-disk"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </details>
            </article>
        @empty
            <p style="text-align:center;color:var(--muted);padding:24px 0;">
                <i class="fas fa-info-circle"></i> Belum ada lokasi kantor. Tambahkan lokasi pertama di atas.
            </p>
        @endforelse
    </section>

</div>
@endsection
