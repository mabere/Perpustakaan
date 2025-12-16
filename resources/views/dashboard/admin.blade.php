<x-dashboard-layout>
    @section('title', 'Dashboard')

    {{-- 1. WELCOME SECTION --}}
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Halo, {{ auth()->user()->name ?? 'Admin' }}! 👋</h3>
            <p class="text-muted mb-0">Berikut ringkasan aktivitas perpustakaan hari ini.</p>
        </div>
        <div class="d-none d-md-block">
            <span class="badge bg-white text-muted border px-3 py-2 rounded-pill fw-normal">
                <i class="bi bi-calendar3 me-2"></i> {{ date('d M Y') }}
            </span>
        </div>
    </div>

    {{-- 2. STATS CARDS ROW --}}
    <div class="row g-4 mb-4">
        {{-- Card 1: Total Users --}}
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden card-hover">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted fw-semibold small text-uppercase mb-1">Total Users</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($userCount ?? 0) }}</h2>
                        <small class="text-success fw-medium" style="font-size: 0.8rem;">
                            <i class="bi bi-arrow-up-short"></i> Terdaftar
                        </small>
                    </div>
                    <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 2: Submissions (Visitor Logs/Books) --}}
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden card-hover">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted fw-semibold small text-uppercase mb-1">Total Kunjungan</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalCount ?? 0) }}</h2>
                        <small class="text-muted" style="font-size: 0.8rem;">
                            Sepanjang masa
                        </small>
                    </div>
                    <div class="icon-shape bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-journal-check fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card 3: Active This Month --}}
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100 overflow-hidden card-hover">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted fw-semibold small text-uppercase mb-1">Aktif Bulan Ini</p>
                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($activeThisMonth ?? 0) }}</h2>
                        <small class="text-primary fw-medium" style="font-size: 0.8rem;">
                            Bulan {{ date('F') }}
                        </small>
                    </div>
                    <div class="icon-shape bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-activity fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. CONTENT ROW (Actions & Info) --}}
    <div class="row g-4">
        {{-- Quick Actions --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="card-title fw-bold mb-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6 col-md-4">
                            <a href="{{ url('/admin/users') }}" class="btn btn-outline-light text-dark border w-100 p-3 text-start d-flex align-items-center hover-shadow transition">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person-gear"></i>
                                </div>
                                <div>
                                    <span class="d-block fw-semibold">Manajemen User</span>
                                    <small class="text-muted" style="font-size:11px;">Edit & tambah user</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <a href="{{ url('/tamu') }}" class="btn btn-outline-light text-dark border w-100 p-3 text-start d-flex align-items-center hover-shadow transition">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person-plus"></i>
                                </div>
                                <div>
                                    <span class="d-block fw-semibold">Input Pengunjung</span>
                                    <small class="text-muted" style="font-size:11px;">Catat tamu baru</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <a href="{{ url('/admin/settings') }}" class="btn btn-outline-light text-dark border w-100 p-3 text-start d-flex align-items-center hover-shadow transition">
                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-sliders"></i>
                                </div>
                                <div>
                                    <span class="d-block fw-semibold">Pengaturan</span>
                                    <small class="text-muted" style="font-size:11px;">Sistem config</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- System Status (Side Widget) --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
                <div class="card-body p-4 position-relative overflow-hidden">
                    {{-- Decorative Circle --}}
                    <div class="position-absolute top-0 end-0 translate-middle-y me-n3 mt-n3 rounded-circle bg-white opacity-10" style="width: 150px; height: 150px;"></div>

                    <h5 class="fw-bold mb-4 position-relative">Status Sistem</h5>

                    <div class="d-flex align-items-center mb-3 position-relative">
                        <div class="badge bg-success bg-opacity-25 border border-success border-opacity-25 me-3 p-2">
                            <i class="bi bi-hdd-network"></i>
                        </div>
                        <div>
                            <span class="d-block fw-semibold text-white opacity-75 small">Server Status</span>
                            <span class="fw-bold">Online & Stable</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center position-relative">
                        <div class="badge bg-info bg-opacity-25 border border-info border-opacity-25 me-3 p-2">
                            <i class="bi bi-database"></i>
                        </div>
                        <div>
                            <span class="d-block fw-semibold text-white opacity-75 small">Database</span>
                            <span class="fw-bold">Connected</span>
                        </div>
                    </div>

                    <hr class="border-white opacity-25 my-4">

                    <a href="{{ url('/laporan/pengunjung') }}" class="btn btn-sm btn-light text-primary w-100 fw-bold shadow-sm">
                        Lihat Laporan Lengkap <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- CSS Tambahan Khusus Halaman ini (Inline atau pindahkan ke CSS utama) --}}
    <style>
        .hover-shadow:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.05)!important;
            border-color: var(--bs-primary) !important;
        }
        .transition {
            transition: all 0.2s ease-in-out;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            transition: transform 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        }
    </style>
</x-dashboard-layout>
