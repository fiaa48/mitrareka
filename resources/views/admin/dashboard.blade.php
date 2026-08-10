@extends('admin.layouts.app')

@section('title', 'Dashboard - Admin Mitra Reka')
@section('page_badge', 'Dashboard')
@section('page_title', 'Admin Mitra Reka')

@section('content')
@php
        $chartLabels = array_column($attendanceChart ?? [], 'date');
        $chartData = array_column($attendanceChart ?? [], 'count');

        $donutLabels = array_keys($attendanceStatusCount ?? []);
        $donutData = array_values($attendanceStatusCount ?? []);
        $donutColors = collect($donutLabels)->map(function($status) {
            return match(strtolower($status)) {
                'hadir' => '#10b981',
                'sakit' => '#f59e0b',
                'izin' => '#3b82f6',
                'alpa' => '#ef4444',
                default => '#6b7280',
            };
        })->toArray();
    @endphp

<!-- ── Dashboard Header ── -->
                <div class="relative overflow-hidden rounded-3xl bg-white border border-slate-200 shadow-sm p-6 sm:p-8 mb-6">
                    <!-- Background Decoration -->
                    <div class="absolute top-0 right-0 p-8 opacity-[0.03] pointer-events-none">
                        <i class="fas fa-chart-line" style="font-size:12rem; transform: rotate(-12deg) translate(30px, -30px);"></i>
                    </div>

                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 flex items-center justify-center border border-[#1599d3]/20 shadow-inner shrink-0">
                                <i class="fas fa-layer-group text-2xl text-[#1599d3]"></i>
                            </div>
                            <div>
                                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Dashboard Utama</h1>
                                <p class="text-sm text-slate-500 mt-1.5 font-medium max-w-lg">Ringkasan performa sistem, aktivitas terbaru, dan status operasional Mitra Reka.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ── Stats ── -->
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">
                    <x-stat-card
                        url="/admin/layanan"
                        icon="fas fa-cubes"
                        title="Total Layanan"
                        :value="$servicesCount"
                        subtitle="{{ $constructionServicesCount }} konstruksi dan non-konstruksi, {{ $nonConstructionServicesCount }} non-konstruksi jasa survei"
                        colorTheme="primary"
                    />

                    <x-stat-card
                        url="/admin/portfolio"
                        icon="fas fa-images"
                        title="Portofolio"
                        :value="$portfolioCount"
                        subtitle="Dokumentasi proyek"
                        colorTheme="success"
                    />

                    <x-stat-card
                        url="/admin/inventaris"
                        icon="fas fa-newspaper"
                        title="Inventaris"
                        :value="$newsCount"
                        subtitle="Data barang tercatat"
                        colorTheme="purple"
                    />

                    <x-stat-card
                        url="/admin/karyawan"
                        icon="fas fa-users"
                        title="Karyawan"
                        :value="$employeesCount"
                        subtitle="Data terdaftar"
                        colorTheme="warning"
                    />

                    <x-stat-card
                        url="/admin/pesan-masuk"
                        icon="fas fa-envelope"
                        title="Pesan Masuk"
                        :value="$messagesCount"
                        subtitle="{{ $unreadMessagesCount }} belum dibaca"
                        colorTheme="error"
                    />
                </div>

                <!-- ── Akses Cepat ── -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm mb-6">
                    <h3 class="text-sm font-bold text-slate-900 mb-5">Akses Cepat</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
                        <a href="/admin/layanan/create" class="flex flex-col items-center justify-center gap-3 py-4 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-blue-500 hover:-translate-y-1 transition-all group shadow-sm text-center" style="text-decoration:none;">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-blue-500/5 text-blue-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-plus"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-700">Tambah Layanan</span>
                        </a>
                        <a href="/admin/portfolio/create" class="flex flex-col items-center justify-center gap-3 py-4 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-emerald-500 hover:-translate-y-1 transition-all group shadow-sm text-center" style="text-decoration:none;">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500/20 to-emerald-500/5 text-emerald-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-image"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-700">Buat Portofolio</span>
                        </a>
                        <a href="/admin/karyawan/create" class="flex flex-col items-center justify-center gap-3 py-4 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-amber-500 hover:-translate-y-1 transition-all group shadow-sm text-center" style="text-decoration:none;">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500/20 to-amber-500/5 text-amber-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-700">Tambah Karyawan</span>
                        </a>
                        <a href="/admin/inventaris/create" class="flex flex-col items-center justify-center gap-3 py-4 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-purple-500 hover:-translate-y-1 transition-all group shadow-sm text-center" style="text-decoration:none;">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500/20 to-purple-500/5 text-purple-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-700">Tambah Inventaris</span>
                        </a>
                        <a href="/admin/absensi" class="flex flex-col items-center justify-center gap-3 py-4 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-[#1599d3] hover:-translate-y-1 transition-all group shadow-sm text-center" style="text-decoration:none;">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#1599d3]/20 to-[#1599d3]/5 text-[#1599d3] flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-700">Cek Absensi</span>
                        </a>
                        <a href="/" target="_blank" class="flex flex-col items-center justify-center gap-3 py-4 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-500 hover:-translate-y-1 transition-all group shadow-sm text-center" style="text-decoration:none;">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-slate-500/20 to-slate-500/5 text-slate-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="fas fa-external-link-alt"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-700">Lihat Website</span>
                        </a>
                    </div>
                </div>

                <!-- ── Charts Row ── -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                    <!-- Line Chart (Tren Absensi) -->
                    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 flex flex-col">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">Tren Absensi Karyawan <i class="fas fa-info-circle text-slate-400"></i></h3>
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-1">7 Hari Terakhir</p>
                            </div>
                        </div>
                        <div class="flex-1 relative min-h-[250px]">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>

                    <!-- Donut Chart (Status Absensi Hari Ini) -->
                    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 flex flex-col">
                        <div class="mb-4">
                            <h3 class="text-sm font-bold text-slate-900">Rincian Kehadiran</h3>
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-1">Hari Ini</p>
                        </div>
                        <div class="flex-1 relative min-h-[200px] flex items-center justify-center">
                            @if(count($attendanceStatusCount) > 0)
                                <canvas id="statusChart"></canvas>
                                <!-- Center Text -->
                                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none mt-1">
                                    <span class="text-[10px] font-bold text-slate-400 mb-1">Total Kehadiran</span>
                                    <span class="text-lg font-black text-slate-900">{{ $todayAttendancesCount }}</span>
                                </div>
                            @else
                                <div class="text-center">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3 mx-auto">
                                        <i class="fas fa-clipboard"></i>
                                    </div>
                                    <p class="text-xs font-bold text-slate-700">Belum ada absensi hari ini</p>
                                </div>
                            @endif
                        </div>
                        @if(count($attendanceStatusCount) > 0)
                        <div class="mt-4 pt-4 border-t border-slate-100 space-y-2">
                            @foreach($attendanceStatusCount as $status => $count)
                            <div class="flex justify-between items-center text-xs">
                                <div class="flex items-center gap-2">
                                    <div class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $donutColors[$loop->index] }}"></div>
                                    <span class="font-bold text-slate-700">{{ ucfirst($status) }}</span>
                                </div>
                                <span class="font-bold text-slate-900">{{ $count }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>

                <!-- ── Bottom Row (Recent Activities) ── -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- Recent Messages -->
                    <div class="bg-white border border-slate-200 shadow-sm flex flex-col rounded-3xl">
                        <div class="p-5 border-b border-slate-100 flex justify-between items-center">
                            <h3 class="text-sm font-bold text-slate-900">Pesan Masuk Terbaru</h3>
                            <span class="text-xs font-bold text-[#1599d3] bg-[#1599d3]/10 px-2 py-1 rounded-md">{{ $unreadMessagesCount }} Baru</span>
                        </div>
                        <div class="p-0 divide-y divide-slate-100 flex-1">
                            @forelse ($recentMessages as $message)
                                <div class="flex items-center justify-between p-4 px-5 hover:bg-slate-50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex flex-shrink-0 items-center justify-center text-slate-500 font-bold border border-slate-200">
                                            {{ strtoupper(substr($message->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-slate-700 flex items-center gap-2">
                                                {{ $message->name }}
                                                @if(! $message->read_at)
                                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                                @endif
                                            </div>
                                            <div class="text-[10px] text-slate-500 mt-0.5 truncate max-w-[200px]">{{ $message->message ?: 'Mengirimkan pesan.' }}</div>
                                        </div>
                                    </div>
                                    <div class="text-[10px] font-medium text-slate-400 text-right">
                                        {{ $message->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center text-slate-400">
                                    <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-2 text-slate-300">
                                        <i class="fas fa-inbox text-xl"></i>
                                    </div>
                                    <p class="text-xs font-bold">Belum ada pesan masuk.</p>
                                </div>
                            @endforelse
                        </div>
                        <div class="p-3 bg-slate-50 border-t border-slate-100 rounded-b-3xl text-center">
                            <a href="/admin/pesan-masuk" class="text-xs font-bold text-slate-600 hover:text-slate-900">Lihat Semua Pesan &rarr;</a>
                        </div>
                    </div>

                    <!-- Recent Attendances -->
                    <div class="bg-white border border-slate-200 shadow-sm flex flex-col rounded-3xl">
                        <div class="p-5 border-b border-slate-100 flex justify-between items-center">
                            <h3 class="text-sm font-bold text-slate-900">Absensi Terakhir Hari Ini</h3>
                            <a href="/admin/absensi" class="text-[10px] font-bold text-slate-500 hover:text-slate-900">Buka Log &rarr;</a>
                        </div>
                        <div class="p-0 divide-y divide-slate-100 flex-1">
                            @forelse ($recentAttendances as $attendance)
                                <div class="flex items-center justify-between p-4 px-5 hover:bg-slate-50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex flex-shrink-0 items-center justify-center overflow-hidden border border-slate-200">
                                            @if($attendance->employee->photo_path)
                                                <img src="{{ asset('storage/' . $attendance->employee->photo_path) }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-slate-500 font-bold text-xs">{{ strtoupper(substr($attendance->employee->name, 0, 2)) }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-xs font-bold text-slate-700">
                                                {{ $attendance->employee->name }}
                                            </div>
                                            <div class="text-[10px] text-slate-500 mt-0.5">
                                                Status: <span class="font-bold text-slate-700">{{ ucfirst($attendance->status) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-xs font-bold text-[#1599d3]">
                                            {{ \Carbon\Carbon::parse($attendance->check_in_at)->format('H:i') }}
                                        </div>
                                        <div class="text-[9px] font-bold text-slate-400 mt-0.5">CHECK IN</div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center text-slate-400">
                                    <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-2 text-slate-300">
                                        <i class="fas fa-user-clock text-xl"></i>
                                    </div>
                                    <p class="text-xs font-bold">Belum ada absensi hari ini.</p>
                                </div>
                            @endforelse
                        </div>
                        <div class="p-3 bg-slate-50 border-t border-slate-100 rounded-b-3xl text-center">
                            <a href="/admin/absensi" class="text-xs font-bold text-slate-600 hover:text-slate-900">Lihat Semua Absensi &rarr;</a>
                        </div>
                    </div>

                </div>
@endsection

@push('scripts')
<script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data dari backend
            const chartLabels = @json($chartLabels);
            const chartData = @json($chartData);

            const donutLabels = @json($donutLabels);
            const donutData = @json($donutData);
            const donutColors = @json($donutColors);

            // Chart.js Line Chart (Tren Absensi)
            const ctxLine = document.getElementById('attendanceChart');
            if (ctxLine) {
                new Chart(ctxLine, {
                    type: 'line',
                    data: {
                        labels: chartLabels.reverse(),
                        datasets: [{
                            label: 'Total Hadir',
                            data: chartData.reverse(),
                            borderColor: '#1599d3',
                            backgroundColor: 'rgba(21, 153, 211, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#1599d3',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#fff',
                                titleColor: '#1e293b',
                                bodyColor: '#1599d3',
                                bodyFont: { weight: 'bold' },
                                padding: 10,
                                borderColor: '#e2e8f0',
                                borderWidth: 1,
                                displayColors: false,
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y + ' Orang';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 10, weight: 'bold' }, color: '#64748b' },
                                border: { display: false }
                            },
                            y: {
                                grid: { color: '#f1f5f9', drawBorder: false },
                                ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 10, weight: 'bold' }, color: '#64748b', stepSize: 1 },
                                border: { display: false },
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            // Chart.js Donut Chart (Status Absensi)
            const ctxDonut = document.getElementById('statusChart');
            if (ctxDonut) {
                new Chart(ctxDonut, {
                    type: 'doughnut',
                    data: {
                        labels: donutLabels.map(l => l.charAt(0).toUpperCase() + l.slice(1)),
                        datasets: [{
                            data: donutData,
                            backgroundColor: donutColors,
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '75%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return ' ' + context.parsed + ' Orang';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
