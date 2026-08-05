@extends('admin.layouts.app')

@section('title', 'Jasa Survei - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Jasa Survei')

@section('content')
@php
        $published = $services->where('is_published', true)->count();
        $photos = $services->sum(fn ($service) => count($service->image_paths ?: []));
    @endphp

@if(session('status'))
    <div class="alert-success" style="margin-bottom:20px;padding:13px 16px;border:1px solid rgba(34,197,94,.2);border-radius:12px;background:rgba(34,197,94,.09);color:#15803d;font-size:.9rem;font-weight:700">
        <i class="fas fa-check-circle"></i> {{ session('status') }}
    </div>
@endif

                <section class="stats" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:24px;">
                    <x-stat-card title="Total Jasa Survei" value="{{ $services->count() }}" icon="fas fa-map-marked-alt" />
                    <x-stat-card title="Tayang" value="{{ $published }}" icon="fas fa-eye" colorTheme="success" />
                    <x-stat-card title="Total Foto" value="{{ $photos }}" icon="fas fa-images" colorTheme="warning" />
                </section>

                <div class="card-section" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;box-shadow:0 2px 8px var(--shadow-color);overflow:hidden;">
                    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 24px;border-bottom:1px solid var(--border-color);">
                        <div style="display:flex; flex-direction:column; gap:12px; align-items:flex-start;">
                            <div>
                                <h2 style="display:flex;align-items:center;gap:8px;margin:0;color:var(--text-primary);font-size:1.05rem;font-weight:800;"><i class="fas fa-list-ul" style="color:#1599d3;"></i> Daftar Jasa Survei</h2>
                                <p style="font-size:0.82rem; color:var(--text-muted, #64748b); margin:4px 0 0 0; font-weight: 500;">
                                    Menampilkan daftar semua jasa survei. Gunakan fitur pencarian atau klik judul kolom untuk mengurutkan.
                                </p>
                            </div>
                            
                            <!-- Inline Filter Form -->
                            <form method="GET" action="{{ route('admin.survey-services.index') }}" style="display:flex; gap:8px; align-items:center; margin:0; flex-wrap:wrap;">
                                <!-- Search -->
                                <div style="position:relative;">
                                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.8rem;"></i>
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." style="padding: 8px 12px 8px 32px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); width: 200px; outline:none;" onkeypress="if(event.key === 'Enter') this.form.submit()">
                                </div>
                                
                                <!-- Reset (tampil jika ada filter aktif) -->
                                @if(request('search'))
                                    <a href="{{ route('admin.survey-services.index') }}" style="color:#dc2626; font-size:0.9rem; padding: 4px; display:flex; align-items:center;" title="Reset Filter">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </form>
                        </div>

                        <!-- Action Buttons -->
                        <div style="display:flex;gap:12px;flex-wrap:wrap; align-items:center;">
                            <a href="{{ route('admin.survey-services.create') }}" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;padding:.6rem 1.2rem;border:0;border-radius:.75rem;background:#07113d;color:#fff;font-size:.8rem;font-weight:700;text-decoration:none;cursor:pointer;transition:.2s;">
                                <i class="fas fa-plus"></i> Tambah Jasa Survei
                            </a>
                        </div>
                    </div>

                    <x-table>
                        <x-table.head>
                            <x-table.row>
                                <x-table.heading>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'title', 'sort_dir' => request('sort_by') == 'title' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                                        Jasa Survei 
                                        @if(request('sort_by') == 'title')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                                        @else
                                            <i class="fas fa-sort" style="opacity:0.3;"></i>
                                        @endif
                                    </a>
                                </x-table.heading>
                                <x-table.heading>Foto</x-table.heading>
                                <x-table.heading>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'is_published', 'sort_dir' => request('sort_by') == 'is_published' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                                        Status 
                                        @if(request('sort_by') == 'is_published')
                                            <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                                        @else
                                            <i class="fas fa-sort" style="opacity:0.3;"></i>
                                        @endif
                                    </a>
                                </x-table.heading>
                                <x-table.heading>Urutan</x-table.heading>
                                <x-table.heading style="text-align:right;">Aksi</x-table.heading>
                            </x-table.row>
                        </x-table.head>
                        <tbody>
                            @forelse($services as $service)
                                <x-table.row>
                                    <x-table.cell>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            @if(($service->imageUrls())[0] ?? false)
                                                <img src="{{ $service->imageUrls()[0] }}" alt="{{ $service->title }}" style="width:40px;height:40px;object-fit:cover;border-radius:8px;border:1px solid var(--border-color);">
                                            @else
                                                <div style="width:40px;height:40px;border-radius:8px;background:var(--bg-body);display:flex;align-items:center;justify-content:center;font-size:0.6rem;color:var(--text-muted);border:1px solid var(--border-color);"><i class="fas fa-map"></i></div>
                                            @endif
                                            <div style="font-weight:700;font-size:0.9rem;">{{ $service->title }}</div>
                                        </div>
                                    </x-table.cell>
                                    <x-table.cell style="font-size:0.85rem;color:var(--text-secondary);">
                                        {{ count($service->image_paths ?: []) }}/5 foto
                                    </x-table.cell>
                                    <x-table.cell>
                                        <span class="{{ $service->is_published ? 'x-table-badge-active' : 'x-table-badge-inactive' }}">
                                            {{ $service->is_published ? 'Tayang' : 'Draft' }}
                                        </span>
                                    </x-table.cell>
                                    <x-table.cell style="font-size:0.85rem;color:var(--text-secondary);">
                                        {{ $service->sort_order }}
                                    </x-table.cell>
                                    <x-table.cell style="text-align:right;">
                                        <div style="display:flex;justify-content:flex-end;gap:8px;">
                                            <a href="{{ route('admin.survey-services.edit', $service) }}" class="x-table-action-btn" title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <button type="button" onclick="confirmDialog({
                                                title: 'Hapus Jasa Survei?',
                                                description: 'Apakah Anda yakin ingin menghapus jasa survei ini? Tindakan ini tidak dapat dibatalkan.',
                                                confirmText: 'Ya, Hapus!',
                                                cancelText: 'Batal',
                                                variant: 'destructive',
                                                onConfirm: () => document.getElementById('delete-form-{{ $service->id }}').submit()
                                            })" class="x-table-action-btn" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <form id="delete-form-{{ $service->id }}" action="{{ route('admin.survey-services.destroy', $service) }}" method="POST" style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </x-table.cell>
                                </x-table.row>
                            @empty
                                <x-table.row>
                                    <x-table.cell colspan="5">
                                        <div style="padding:40px 20px;text-align:center;color:var(--text-muted);">
                                            <i class="fas fa-box-open" style="font-size:2.5rem;opacity:0.3;margin-bottom:12px;display:block;"></i>
                                            <p style="margin:0;font-size:0.9rem;">Belum ada data jasa survei.</p>
                                        </div>
                                    </x-table.cell>
                                </x-table.row>
                            @endforelse
                        </tbody>
                    </x-table>
                </div>
@endsection


