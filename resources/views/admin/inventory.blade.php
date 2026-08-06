@extends('admin.layouts.app')

@section('title', 'Admin Inventaris - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Inventaris')

@push('styles')
<style>
/* â”€â”€â”€ Main Content â”€â”€â”€ */
        .main-content {
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .content-body {
            padding: 24px;
            flex: 1;
        }

        /* â”€â”€â”€ Card Section â”€â”€â”€ */
        .card-section {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 8px var(--shadow-color);
            overflow: hidden;
            transition: background 0.3s, border-color 0.3s, box-shadow 0.3s;
        }
        .card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        /* â”€â”€â”€ Buttons â”€â”€â”€ */
        .btn-primary {
            background: #07113d;
            color: #fff;
            padding: 0.5rem 1.2rem;
            border-radius: 0.75rem;
            font-size: 0.8rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .btn-primary:hover {
            background: #1599d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(21,153,211,0.25);
        }

        .badge-status {
            font-size: 0.6rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: 0.2rem 0.7rem;
            border-radius: 100px;
            letter-spacing: 0.04em;
            display: inline-block;
        }
        .badge-tersedia {
            background: rgba(21,153,211,0.10);
            color: #0c62a2;
        }
        .badge-perbaikan {
            background: #fee9e7;
            color: #b91c1c;
        }
        .badge-hilang {
            background: #fef3c7;
            color: #92400e;
        }

        .item-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .item-info .image {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }
        .item-info .image-placeholder {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--bg-body);
            font-size: 0.6rem;
            color: var(--text-muted);
        }
        .item-info .details .code {
            font-size: 0.65rem;
            font-weight: 700;
            color: #1599d3;
            text-transform: uppercase;
        }
        .item-info .details .name {
            font-weight: 700;
        }
        .item-info .details .note {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* â”€â”€â”€ Pagination â”€â”€â”€ */
        .pagination-wrap {
            padding: 12px 24px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: center;
        }
        .pagination-wrap nav {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }
        .pagination-wrap .page-link {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            font-weight: 600;
            font-size: 0.8rem;
            color: var(--text-secondary);
            transition: all 0.15s;
        }
        .pagination-wrap .page-link:hover {
            background: var(--hover-bg);
            border-color: #1599d3;
        }
        .pagination-wrap .page-link.active {
            background: #1599d3;
            color: #fff;
            border-color: #1599d3;
        }

        /* â”€â”€â”€ Alert â”€â”€â”€ */
        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid rgba(21,153,211,0.20);
            background: rgba(21,153,211,0.06);
            font-weight: 600;
            font-size: 0.85rem;
            color: #0c62a2;
            margin-bottom: 24px;
        }
</style>
@endpush

@section('content')
@php
    try {
        $availableCount = \App\Models\InventoryItem::where('status', 'tersedia')->count();
    } catch (\Exception $e) {
        $availableCount = 0;
    }
    try {
        $maintenanceCount = \App\Models\InventoryItem::where('status', 'perbaikan')->count();
    } catch (\Exception $e) {
        $maintenanceCount = 0;
    }
@endphp

    <!-- Header Section -->
    <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
        <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
            <i class="fas fa-boxes" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
        </div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                    <i class="fas fa-boxes text-2xl text-[#1599d3]"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Data Inventaris</h1>
                    <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">Kelola daftar barang, alat, dan aset inventaris milik perusahaan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert -->
    @if (session('status'))
        <div class="alert-success">
            <i class="fas fa-check-circle text-[#1599d3]"></i> {{ session('status') }}
        </div>
    @endif

    <!-- â”€â”€â”€ STATISTIK 3 KOLOM â”€â”€â”€ -->
    <section class="stats" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:24px;">
        <x-stat-card title="Total Barang" value="{{ $articles->total() }}" icon="fas fa-cubes" colorTheme="primary" />
        <x-stat-card title="Tersedia" value="{{ $availableCount }}" icon="fas fa-check-circle" colorTheme="success" />
        <x-stat-card title="Perbaikan" value="{{ $maintenanceCount }}" icon="fas fa-tools" colorTheme="warning" />
    </section>

    <!-- â”€â”€â”€ TABLE CARD â”€â”€â”€ -->
    <div class="card-section">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 24px;border-bottom:1px solid var(--border-color);">
            <div style="display:flex; flex-direction:column; gap:12px; align-items:flex-start;">
                <div>
                    <h2 style="display:flex;align-items:center;gap:8px;margin:0;color:var(--text-primary);font-size:1.05rem;font-weight:800;"><i class="fas fa-list-ul" style="color:#1599d3;"></i> Daftar Inventaris</h2>
                    <p style="font-size:0.82rem; color:var(--text-muted, #64748b); margin:4px 0 0 0; font-weight: 500;">
                        Menampilkan semua daftar inventaris. Gunakan pencarian atau klik kolom untuk mengurutkan.
                    </p>
                </div>

                <!-- Inline Filter Form -->
                <form method="GET" action="{{ route('inventaris.index') }}" style="display:flex; gap:8px; align-items:center; margin:0; flex-wrap:wrap;">
                    <!-- Search -->
                    <div style="position:relative;">
                        <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.8rem;"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode, nama, lokasi..." style="padding: 8px 12px 8px 32px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); width: 200px; outline:none;" onkeypress="if(event.key === 'Enter') this.form.submit()">
                    </div>
                    
                    <!-- Filter Kategori -->
                    <div style="position:relative;">
                        <i class="fas fa-filter" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.8rem;"></i>
                        <select name="category" onchange="this.form.submit()" style="padding: 8px 12px 8px 32px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); cursor:pointer; outline:none;">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Reset (tampil jika ada filter aktif) -->
                    @if(request('search') || request('category'))
                        <a href="{{ route('inventaris.index') }}" style="color:#dc2626; font-size:0.9rem; padding: 4px; display:flex; align-items:center;" title="Reset Filter">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </form>
            </div>

            <!-- Action Buttons -->
            <div style="display:flex;gap:12px;flex-wrap:wrap; align-items:center;">
                <a href="/admin/inventaris/create" class="btn-primary">
                    <i class="fas fa-plus"></i> Tambah Inventaris
                </a>
            </div>
        </div>

        <x-table>
            <x-table.head>
                <x-table.row>
                    <x-table.heading>
                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_dir' => request('sort_by') == 'name' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                            Barang
                            @if(request('sort_by') == 'name')
                                <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort" style="opacity:0.3;"></i>
                            @endif
                        </a>
                    </x-table.heading>
                    <x-table.heading>
                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'category', 'sort_dir' => request('sort_by') == 'category' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                            Kategori
                            @if(request('sort_by') == 'category')
                                <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort" style="opacity:0.3;"></i>
                            @endif
                        </a>
                    </x-table.heading>
                    <x-table.heading>
                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'quantity', 'sort_dir' => request('sort_by') == 'quantity' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                            Jumlah
                            @if(request('sort_by') == 'quantity')
                                <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort" style="opacity:0.3;"></i>
                            @endif
                        </a>
                    </x-table.heading>
                    <x-table.heading>Kondisi</x-table.heading>
                    <x-table.heading>Lokasi</x-table.heading>
                    <x-table.heading>
                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'status', 'sort_dir' => request('sort_by') == 'status' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                            Status
                            @if(request('sort_by') == 'status')
                                <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort" style="opacity:0.3;"></i>
                            @endif
                        </a>
                    </x-table.heading>
                    <x-table.heading style="text-align:right;">Aksi</x-table.heading>
                </x-table.row>
            </x-table.head>
            <tbody>
                @forelse ($articles as $article)
                    <x-table.row>
                        <x-table.cell>
                            <div class="item-info">
                                @if ($article->imageUrl())
                                    <img src="{{ $article->imageUrl() }}" alt="{{ $article->name }}" class="image">
                                @else
                                    <div class="image-placeholder">â€”</div>
                                @endif
                                <div class="details">
                                    <div class="code">{{ $article->inventory_code }}</div>
                                    <div class="name">{{ $article->name }}</div>
                                    <div class="note">{{ $article->additional_notes ?: '-' }}</div>
                                </div>
                            </div>
                        </x-table.cell>
                        <x-table.cell>
                            <div style="font-weight:600; font-size:0.75rem;">{{ $article->category }}</div>
                            <div style="font-size:0.65rem; color:var(--text-muted);">{{ optional($article->procurement_date)->format('d M Y') ?: '-' }}</div>
                        </x-table.cell>
                        <x-table.cell style="font-weight:800;">{{ $article->quantity }}</x-table.cell>
                        <x-table.cell style="font-weight:600; font-size:0.8rem; color:var(--text-secondary);">{{ $article->condition }}</x-table.cell>
                        <x-table.cell style="font-weight:600; font-size:0.8rem; color:var(--text-secondary);">{{ $article->location ?: '-' }}</x-table.cell>
                        <x-table.cell>
                            <span class="badge-status
                                @if($article->status === 'tersedia') badge-tersedia
                                @elseif($article->status === 'perbaikan') badge-perbaikan
                                @elseif($article->status === 'hilang') badge-hilang
                                @endif">
                                {{ str_replace('_', ' ', $article->status) }}
                            </span>
                        </x-table.cell>
                        <x-table.cell style="text-align:right;">
                            <div style="display:flex;justify-content:flex-end;gap:8px;">
                                <a href="/admin/inventaris/{{ $article->slug }}/edit" style="display:inline-flex;align-items:center;gap:6px;padding:0.4rem 0.8rem;border-radius:8px;font-size:0.75rem;font-weight:700;color:var(--text-secondary);background:var(--bg-body);border:1px solid var(--border-color);text-decoration:none;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" onclick="confirmDialog({
                                    title: 'Hapus Inventaris?',
                                    description: 'Apakah Anda yakin ingin menghapus inventaris {{ addslashes($article->name) }}?',
                                    confirmText: 'Ya, Hapus!',
                                    cancelText: 'Batal',
                                    variant: 'destructive',
                                    onConfirm: () => document.getElementById('form-delete-{{ $article->slug }}').submit()
                                })" style="display:inline-flex;align-items:center;gap:6px;padding:0.4rem 0.8rem;border-radius:8px;font-size:0.75rem;font-weight:700;color:#dc2626;background:transparent;border:1px solid #fca5a5;cursor:pointer;">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                                <form id="form-delete-{{ $article->slug }}" action="/admin/inventaris/{{ $article->slug }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </x-table.cell>
                    </x-table.row>
                @empty
                    <x-table.row>
                        <x-table.cell colspan="7">
                            <div style="padding:40px 20px;text-align:center;color:var(--text-muted);">
                                <i class="fas fa-box-open" style="font-size:2.5rem;opacity:0.3;margin-bottom:12px;display:block;"></i>
                                <p style="margin:0;font-size:0.9rem;font-weight:600;">Belum ada inventaris</p>
                                <p style="font-size:0.85rem;margin-top:4px;">Tambahkan barang pertama melalui tombol di atas.</p>
                            </div>
                        </x-table.cell>
                    </x-table.row>
                @endforelse
            </tbody>
        </x-table>
        
        <div class="pagination-wrap">
            {{ $articles->links() }}
        </div>
    </div>
@endsection