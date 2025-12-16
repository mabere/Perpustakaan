<x-dashboard-layout>

    @section('title', 'Statistik Pengunjung')

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Statistik & Analisis Kunjungan 📊</h3>
        <a href="{{ route('laporan.pengunjung') }}" target="_blank" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </a>
    </div>

    <hr class="mt-0 mb-4">

    {{-- 1. TOP STATS CARDS (Menggunakan komponen Stat Card dari refaktor Dashboard sebelumnya) --}}
    <div class="row g-4 mb-4">
        
        {{-- Total Pengunjung Hari Ini --}}
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden card-hover">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted fw-semibold small text-uppercase mb-1">Pengunjung Hari Ini</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($today ?? 0) }}</h2>
                        <small class="text-success fw-medium" style="font-size: 0.8rem;">
                            <i class="bi bi-calendar-day"></i> Hari ini, {{ date('d M') }}
                        </small>
                    </div>
                    <div class="icon-shape bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-person-fill-check fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Pengunjung Bulan Ini --}}
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden card-hover">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted fw-semibold small text-uppercase mb-1">Pengunjung Bulan Ini</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($month ?? 0) }}</h2>
                        <small class="text-primary fw-medium" style="font-size: 0.8rem;">
                            <i class="bi bi-calendar-month"></i> Bulan {{ date('F') }}
                        </small>
                    </div>
                    <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-graph-up fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Keseluruhan --}}
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden card-hover">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted fw-semibold small text-uppercase mb-1">Total Keseluruhan</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($total ?? 0) }}</h2>
                        <small class="text-muted" style="font-size: 0.8rem;">
                            <i class="bi bi-database"></i> Sejak pencatatan
                        </small>
                    </div>
                    <div class="icon-shape bg-secondary bg-opacity-10 text-secondary rounded-3 p-3">
                        <i class="bi bi-list-columns-reverse fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- 2. CHART UTAMA: BULANAN & GENDER --}}
    <div class="row g-4 mb-4">
        
        {{-- Chart Bulanan (Lebar 8) --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="card-title fw-bold mb-0">Tren Kunjungan Tahunan</h5>
                    <small class="text-muted">Perbandingan jumlah pengunjung per bulan.</small>
                </div>
                <div class="card-body pt-0">
                    <div style="height: 300px; width: 100%;">
                        <canvas id="chartPengunjung"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chart Gender (Lebar 4) --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="card-title fw-bold mb-0">Distribusi Jenis Kelamin</h5>
                    <small class="text-muted">Total persentase Laki-laki vs Perempuan.</small>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="height: 250px; width: 100%;">
                        <canvas id="chartGender"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. WIDGET BAWAH: DATA SEKUNDER --}}
    <div class="row g-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="card-title fw-bold mb-0">5 Pengunjung Terakhir</h5>
                    <small class="text-muted">Siapa saja yang baru saja *check-in*.</small>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($recent as $r)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-initial me-3 flex-shrink-0 bg-primary-subtle text-primary">
                                        {{ substr($r->nama, 0, 1) }}
                                    </div>
                                    <div class="flex-grow-1" style="line-height: 1.2;">
                                        <span class="fw-semibold text-dark">{{ $r->nama }}</span>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">
                                            {{ $r->instansi ?? 'Umum' }} &bull; {{ $r->tujuan ?? 'Tidak Diketahui' }}
                                        </small>
                                    </div>
                                </div>
                                <div>
                                    <small class="fw-medium text-secondary" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock"></i> {{ $r->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center py-4 text-muted small">Belum ada pengunjung yang tercatat saat ini.</li>
                        @endforelse
                    </ul>
                </div>
                <div class="card-footer bg-white text-end">
                    <a href="{{ route('admin.visitors') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Data <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Custom CSS untuk Avatar (Diambil dari refaktor sebelumnya) --}}
    <style>
        .icon-shape {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            transition: transform 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        }
        .avatar-initial {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
        }
    </style>

    {{-- CHART.JS SCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            const primaryColor = '#4f46e5';
            const secondaryColor = '#6b7280';
            const successColor = '#10b981';
            const dangerColor = '#ef4444';

            // --- CHART BULANAN (BAR CHART) ---
            const ctxBulanan = document.getElementById('chartPengunjung').getContext('2d');
            
            const gradientBar = ctxBulanan.createLinearGradient(0, 0, 0, 300);
            gradientBar.addColorStop(0, primaryColor);
            gradientBar.addColorStop(1, '#a5b4fc'); // Light Indigo

            new Chart(ctxBulanan, {
                type: 'bar',
                data: {
                    labels: @json($bulanLabels),
                    datasets: [{
                        label: 'Jumlah Pengunjung',
                        data: @json($bulanData),
                        backgroundColor: gradientBar,
                        borderColor: primaryColor,
                        borderWidth: 0,
                        borderRadius: 6,
                        barThickness: 15,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f3f4f6', borderDash: [5, 5] },
                            ticks: { precision: 0 }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });

            // --- CHART GENDER (DOUGHNUT CHART) ---
            const ctxGender = document.getElementById('chartGender').getContext('2d');
            new Chart(ctxGender, {
                type: 'doughnut',
                data: {
                    labels: ['Laki-laki', 'Perempuan'],
                    datasets: [{
                        data: [{{ $gender['L'] }}, {{ $gender['P'] }}],
                        backgroundColor: [primaryColor, dangerColor],
                        hoverBackgroundColor: [primaryColor, dangerColor],
                        borderWidth: 4,
                        borderColor: '#ffffff', // Putih untuk memisahkan slice
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%', // Membuat Doughnut lebih tipis
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true } },
                    }
                }
            });

        });
    </script>

</x-dashboard-layout>