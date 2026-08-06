@extends('admin.layouts.app')

@section('title', 'Admin Portfolio - Mitra Reka')
@section('page_badge', 'Website')
@section('page_title', 'Portofolio')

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

        .alert-success {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(21,153,211,0.06);
            border: 1px solid rgba(21,153,211,0.15);
            color: #0f7fb3;
            margin-bottom: 1.25rem;
        }
        .alert-success i { color: #1599d3; }
        .alert-error {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(239,68,68,0.05);
            border: 1px solid rgba(239,68,68,0.12);
            color: #b91c1c;
            margin-bottom: 1.25rem;
        }
        .alert-error i { color: #ef4444; }

        .portfolio-hero-editor{padding:22px 24px;display:grid;grid-template-columns:290px minmax(0,1fr);gap:26px;background:linear-gradient(135deg,#f8fbff,#fff)}
        .portfolio-hero-preview{position:relative;min-height:210px;overflow:hidden;border-radius:14px;background:#edf2f7;box-shadow:0 10px 24px rgba(7,17,61,.12)}
        .portfolio-hero-preview:after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,transparent 45%,rgba(7,17,61,.62))}
        .portfolio-hero-preview img{width:100%;height:100%;position:absolute;inset:0;object-fit:cover}
        .portfolio-hero-preview span{position:absolute;z-index:1;left:15px;bottom:14px;color:#fff;font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
        .portfolio-hero-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px;align-content:start}
        .portfolio-hero-fields .hero-field{display:flex;flex-direction:column;gap:7px}.portfolio-hero-fields .hero-field.full{grid-column:1/-1}
        .portfolio-hero-fields .hero-field>span{font-size:.68rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--text-secondary)}
        .portfolio-hero-fields input,.portfolio-hero-fields textarea{width:100%;border:1px solid var(--border-color);border-radius:10px;background:var(--input-bg);color:var(--text-primary);padding:11px 13px;font:inherit;outline:0}
        .portfolio-hero-fields textarea{min-height:88px;resize:vertical}.portfolio-hero-fields input:focus,.portfolio-hero-fields textarea:focus{border-color:#1599d3;box-shadow:0 0 0 3px rgba(21,153,211,.12);background:var(--bg-card)}
        .portfolio-hero-upload{padding:10px;border:1px dashed rgba(21,153,211,.42);border-radius:10px;background:rgba(21,153,211,.04)}
        .portfolio-hero-remove{display:block;margin-top:10px;color:#c2410c;font-size:.76rem;font-weight:700}.portfolio-hero-save{grid-column:1/-1;display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:2px}.portfolio-hero-save small{color:var(--text-muted);line-height:1.45}
        @media(max-width:760px){.portfolio-hero-editor{grid-template-columns:1fr;padding:18px}.portfolio-hero-preview{min-height:180px}.portfolio-hero-fields{grid-template-columns:1fr}.portfolio-hero-fields .hero-field.full{grid-column:auto}.portfolio-hero-save{grid-column:auto;align-items:flex-start;flex-direction:column}}
        
        .badge-category {
            background: rgba(21,153,211,0.06);
            color: #1599d3;
            font-size: 0.55rem;
            font-weight: 700;
            padding: 0.15rem 0.6rem;
            border-radius: 100px;
            margin-left: 6px;
        }
</style>
@endpush

@section('content')
@php
    $unreadMessagesCount = \App\Models\ContactMessage::query()->whereNull('read_at')->count();
    $publishedCount = $projects->where('is_published', true)->count();
    $adminProfile = \App\Models\AdminProfile::current();
    $photoUrl = $adminProfile->photo_path ? asset('storage/' . $adminProfile->photo_path) . '?v=' . time() : null;
    $initials = strtoupper(substr($adminProfile->name, 0, 2));
    $categories = $projects->pluck('category')->unique()->filter()->values();
@endphp

    <!-- Header Section -->
    <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
        <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
            <i class="fas fa-briefcase" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
        </div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                    <i class="fas fa-briefcase text-2xl text-[#1599d3]"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Portofolio & Pengalaman</h1>
                    <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">Kelola daftar pengalaman kerja, proyek, dan pencapaian perusahaan.</p>
                </div>
            </div>
        </div>
    </div>

    @if (session('status'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i> {{ session('status') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i> Data belum tersimpan. Buka form tambah project dan cek lagi field yang wajib diisi.
        </div>
    @endif

    <!-- â”€â”€â”€ STATS â”€â”€â”€ -->
    <section class="stats" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:24px;">
        <x-stat-card title="Total Project" value="{{ $projects->count() }}" icon="fas fa-cubes" colorTheme="primary" />
        <x-stat-card title="Tayang Publik" value="{{ $publishedCount }}" icon="fas fa-check-circle" colorTheme="success" />
        <x-stat-card title="Status" value="{{ $publishedCount > 0 ? 'Live' : 'Draft' }}" icon="fas fa-circle" colorTheme="warning" />
    </section>

    <!-- â”€â”€â”€ HERO EDITOR â”€â”€â”€ -->
    <section class="card-section mb-6" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;box-shadow:0 2px 8px var(--shadow-color);overflow:hidden;margin-bottom:24px;">
        <div class="card-header" style="padding: 16px 24px;border-bottom: 1px solid var(--border-color);">
            <div>
                <h2 style="font-size: 1.05rem;font-weight: 800;color: var(--text-primary);display: flex;align-items: center;gap: 0.5rem;"><i class="fas fa-panorama" style="color:#1599d3;"></i> Hero Halaman Portofolio</h2>
                <p class="text-sm text-[var(--text-secondary)] mt-1">Konten ini langsung tampil di halaman pengguna.</p>
            </div>
        </div>
        <form action="{{ route('admin.portfolio-page.update') }}" method="POST" enctype="multipart/form-data" class="portfolio-hero-editor">
            @csrf @method('PUT')
            <div><div class="portfolio-hero-preview"><img src="{{ $portfolioPage->portfolio_hero_image_path ? asset('storage/'.$portfolioPage->portfolio_hero_image_path) : asset('images/mireka/project-3.png') }}" alt="Preview background"><span>Preview halaman pengguna</span></div>@if($portfolioPage->portfolio_hero_image_path)<label class="portfolio-hero-remove"><input type="checkbox" name="remove_portfolio_hero_image" value="1"> Hapus background saat ini</label>@endif</div>
            <div class="portfolio-hero-fields">
                <label class="hero-field"><span>Label Hero</span><input name="portfolio_hero_eyebrow" value="{{ old('portfolio_hero_eyebrow',$portfolioPage->portfolio_hero_eyebrow ?: 'Portofolio') }}" required></label>
                <label class="hero-field"><span>Foto Background</span><span class="portfolio-hero-upload"><input type="file" name="portfolio_hero_image" accept="image/*"></span></label>
                <label class="hero-field full"><span>Judul Hero</span><input name="portfolio_hero_title" value="{{ old('portfolio_hero_title',$portfolioPage->portfolio_hero_title ?: 'Dokumen Pendukung, Bidang Kerja, dan Ruang Pengembangan Portofolio.') }}" required></label>
                <label class="hero-field full"><span>Deskripsi Hero</span><textarea name="portfolio_hero_subtitle" rows="3">{{ old('portfolio_hero_subtitle',$portfolioPage->portfolio_hero_subtitle ?: 'Halaman ini menampilkan cuplikan dokumen company profile dan disiapkan untuk dikembangkan menjadi daftar proyek, klien, berita, serta galeri pekerjaan lapangan.') }}</textarea></label>
                <div class="portfolio-hero-save"><small>Perubahan akan langsung dipakai pada hero halaman Portofolio pengguna.</small><button type="submit" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;padding:.6rem 1.2rem;border:0;border-radius:.75rem;background:#07113d;color:#fff;font-size:.8rem;font-weight:700;text-decoration:none;cursor:pointer;transition:.2s;"><i class="fas fa-save"></i> Simpan Tampilan</button></div>
            </div>
        </form>
    </section>

    <!-- â”€â”€â”€ TABLE â”€â”€â”€ -->
    <div class="card-section" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:16px;box-shadow:0 2px 8px var(--shadow-color);overflow:hidden;">
        <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 24px;border-bottom:1px solid var(--border-color);">
            <div style="display:flex; flex-direction:column; gap:12px; align-items:flex-start;">
                <div>
                    <h2 style="display:flex;align-items:center;gap:8px;margin:0;color:var(--text-primary);font-size:1.05rem;font-weight:800;"><i class="fas fa-list-ul" style="color:#1599d3;"></i> Daftar Project</h2>
                    <p style="font-size:0.82rem; color:var(--text-muted, #64748b); margin:4px 0 0 0; font-weight: 500;">
                        Menampilkan daftar semua project portofolio. Gunakan fitur pencarian atau klik judul kolom untuk mengurutkan.
                    </p>
                </div>
                
                <!-- Inline Filter Form -->
                <form method="GET" action="{{ route('portfolio.index') }}" style="display:flex; gap:8px; align-items:center; margin:0; flex-wrap:wrap;">
                    <!-- Search -->
                    <div style="position:relative;">
                        <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.8rem;"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." style="padding: 8px 12px 8px 32px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.8rem; background: var(--input-bg); color: var(--text-primary); width: 250px; outline:none;" onkeypress="if(event.key === 'Enter') this.form.submit()">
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
                        <a href="{{ route('portfolio.index') }}" style="color:#dc2626; font-size:0.9rem; padding: 4px; display:flex; align-items:center;" title="Reset Filter">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </form>
            </div>

            <!-- Action Buttons -->
            <div style="display:flex;gap:12px;flex-wrap:wrap; align-items:center;">
                <a href="{{ route('admin.portfolio-page.edit') }}" style="display:inline-flex;align-items:center;gap:6px;padding:0.6rem 1.2rem;border-radius:0.75rem;font-size:0.8rem;font-weight:700;color:var(--text-secondary);background:transparent;border:1px solid var(--border-color);text-decoration:none;">
                    <i class="fas fa-sliders"></i> Pengaturan
                </a>
                <a href="/admin/portfolio/create" style="display:inline-flex;align-items:center;gap:8px;padding:.6rem 1.2rem;border:0;border-radius:.75rem;background:#07113d;color:#fff;font-size:.8rem;font-weight:700;text-decoration:none;cursor:pointer;transition:.2s;">
                    <i class="fas fa-plus"></i> Tambah Project
                </a>
            </div>
        </div>

        <x-table>
            <x-table.head>
                <x-table.row>
                    <x-table.heading>
                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'title', 'sort_dir' => request('sort_by') == 'title' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                            Project 
                            @if(request('sort_by') == 'title')
                                <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort" style="opacity:0.3;"></i>
                            @endif
                        </a>
                    </x-table.heading>
                    <x-table.heading>
                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'client', 'sort_dir' => request('sort_by') == 'client' && request('sort_dir') == 'asc' ? 'desc' : 'asc']) }}" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:6px;">
                            Detail 
                            @if(request('sort_by') == 'client')
                                <i class="fas fa-sort-{{ request('sort_dir', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
                            @else
                                <i class="fas fa-sort" style="opacity:0.3;"></i>
                            @endif
                        </a>
                    </x-table.heading>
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
                    <x-table.heading style="text-align:right;">Aksi</x-table.heading>
                </x-table.row>
            </x-table.head>
            <tbody>
                @forelse ($projects as $project)
                    <x-table.row>
                        <x-table.cell>
                            <div style="display:flex;align-items:center;gap:10px;">
                                @if ($project->imageUrl())
                                    <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" style="width:40px;height:40px;object-fit:cover;border-radius:8px;border:1px solid var(--border-color);">
                                @else
                                    <div style="width:40px;height:40px;border-radius:8px;background:var(--bg-body);display:flex;align-items:center;justify-content:center;font-size:0.6rem;color:var(--text-muted);border:1px solid var(--border-color);">â€”</div>
                                @endif
                                <div>
                                    <div style="font-weight:700;font-size:0.9rem;">{{ $project->title }}</div>
                                    <span class="badge-category">{{ $project->category }}</span>
                                </div>
                            </div>
                        </x-table.cell>
                        <x-table.cell style="font-size:0.85rem;color:var(--text-secondary);">
                            <div>
                                <strong style="color:var(--text-primary);">{{ $project->client ?: 'Klien belum diisi' }}</strong>
                            </div>
                            <div>{{ collect([$project->location, $project->year])->filter()->join(' - ') ?: 'Lokasi/tahun belum diisi' }}</div>
                        </x-table.cell>
                        <x-table.cell>
                            <div style="display:flex;flex-wrap:wrap;gap:4px;">
                                <span style="display:inline-block;padding:0.25rem 0.75rem;border-radius:100px;font-size:0.7rem;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;{{ $project->is_published ? 'background:rgba(21,153,211,0.1);color:#0c62a2;' : 'background:rgba(0,0,0,0.05);color:var(--text-muted);' }}">
                                    {{ $project->is_published ? 'Tayang' : 'Draft' }}
                                </span>
                                @if ($project->is_featured)
                                    <span style="display:inline-block;padding:0.25rem 0.75rem;border-radius:100px;font-size:0.7rem;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;background:#1599d3;color:#07113d;">Unggulan</span>
                                @endif
                            </div>
                        </x-table.cell>
                        <x-table.cell style="text-align:right;">
                            <div style="display:flex;justify-content:flex-end;gap:8px;">
                                <a href="/admin/portfolio/{{ $project->id }}/edit" style="display:inline-flex;align-items:center;gap:6px;padding:0.4rem 0.8rem;border-radius:8px;font-size:0.75rem;font-weight:700;color:var(--text-secondary);background:var(--bg-body);border:1px solid var(--border-color);text-decoration:none;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" onclick="confirmDialog({
                                    title: 'Hapus Project?',
                                    description: 'Apakah Anda yakin ingin menghapus project {{ addslashes($project->title) }}?',
                                    confirmText: 'Ya, Hapus!',
                                    cancelText: 'Batal',
                                    variant: 'destructive',
                                    onConfirm: () => document.getElementById('form-delete-{{ $project->id }}').submit()
                                })" style="display:inline-flex;align-items:center;gap:6px;padding:0.4rem 0.8rem;border-radius:8px;font-size:0.75rem;font-weight:700;color:#dc2626;background:transparent;border:1px solid #fca5a5;cursor:pointer;">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                                <form action="{{ route('portfolio.destroy', $project) }}" method="POST" id="form-delete-{{ $project->id }}" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </x-table.cell>
                    </x-table.row>
                @empty
                    <x-table.row>
                        <x-table.cell colspan="4">
                            <div style="padding:40px 20px;text-align:center;color:var(--text-muted);">
                                <i class="fas fa-box-open" style="font-size:2.5rem;opacity:0.3;margin-bottom:12px;display:block;"></i>
                                <p style="margin:0;font-size:0.9rem;font-weight:600;">Belum ada project</p>
                                <p style="font-size:0.85rem;margin-top:4px;">Tambahkan pengalaman project pertama melalui tombol di atas.</p>
                            </div>
                        </x-table.cell>
                    </x-table.row>
                @endforelse
            </tbody>
        </x-table>
    </div>
@endsection