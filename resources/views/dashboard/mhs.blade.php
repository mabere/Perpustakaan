{{-- resources/views/dashboard/mhs.blade.php --}}
<x-dashboard-layout>
    @section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container mt-5">
    
    <div class="p-4 mb-4 text-white rounded-3 bg-primary bg-gradient shadow-lg" 
         style="background-color: #007bff; background-image: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">
        
        <div class="d-flex justify-content-between align-items-center flex-column flex-md-row">
            <div>
                <h3 class="fw-bold">Selamat Datang, {{ auth()->user()->name }}!</h3>
                <p>Informasi status ajuan Bebas Pustaka Anda.</p>
            </div>
            <a href="{{ route('student.clearance.create') }}" class="btn btn-light btn-lg fw-bold mt-3 mt-md-0" style="min-width: 250px;">
                <i class="bi bi-plus-circle me-2"></i> Ajukan Baru
            </a>
        </div>
    </div>
    
    <h2 class="mb-3 text-secondary fw-light">Ringkasan Ajuan</h2>
    <div class="row g-4 mb-5">
        
        <div class="col-md-4">
            <div class="card shadow-sm border-start border-primary border-5 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-file-earmark-text display-6 text-primary me-3"></i>
                        <div>
                            <p class="text-uppercase mb-0 text-muted small">Total Pengajuan</p>
                            <h3 class="card-title fw-bold mt-1">{{ $myCount ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-start border-warning border-5 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clock-history display-6 text-warning me-3"></i>
                        <div>
                            <p class="text-uppercase mb-0 text-muted small">Sedang Diproses</p>
                            <h3 class="card-title fw-bold mt-1">{{ $pendingCount ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-start border-success border-5 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle display-6 text-success me-3"></i>
                        <div>
                            <p class="text-uppercase mb-0 text-muted small">Ajuan Disetujui</p>
                            <h3 class="card-title fw-bold mt-1">{{ $approvedCount ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card shadow-lg">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-list-ul me-2"></i> Status Pengajuan Terakhir</h5>
        </div>
        <div class="card-body p-0">
            @if(isset($recent) && $recent->isNotEmpty())
                <ul class="list-group list-group-flush">
                    @foreach($recent as $r)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <div class="fw-bold">Pengajuan #{{ $r->id }}</div>
                                <small class="text-muted">Diajukan pada: {{ $r->submitted_at?->translatedFormat('d F Y') ?? '-' }}</small>
                            </div>
                            
                            <div>
                                <span class="badge rounded-pill bg-{{ $r->status_color ?? 'secondary' }} me-3">
                                    {{ Str::title(str_replace('_', ' ', $r->status)) }}
                                </span>
                                
                                <a href="{{ url('/mhs/clearance/'.$r->id) }}" class="btn btn-outline-primary btn-sm">
                                    Detail <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center p-5">
                    <i class="bi bi-folder2-open display-4 text-muted mb-3"></i>
                    <p class="lead text-muted">Belum ada riwayat pengajuan Bebas Pustaka.</p>
                    <a href="{{ route('student.clearance.create') }}" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-circle me-1"></i> Mulai Ajukan Sekarang
                    </a>
                </div>
            @endif
        </div>
        
        @if(isset($recent) && $recent->count() >= 5)
            <div class="card-footer text-center bg-light">
                <a href="{{ route('student.clearance.index') }}" class="text-primary text-decoration-none fw-medium">
                    Lihat Semua Pengajuan <i class="bi bi-box-arrow-in-right ms-1"></i>
                </a>
            </div>
        @endif
    </div>
</div>

</x-dashboard-layout>