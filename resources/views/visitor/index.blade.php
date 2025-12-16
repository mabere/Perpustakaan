<x-dashboard-layout>

    @section('title', 'Data Pengunjung')

    {{-- HEADER HALAMAN & BREADCRUMB --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">Tabel Data Pengunjung</h3>
        {{-- Breadcrumb minimal --}}
        <nav aria-label="breadcrumb" class="d-none d-md-block">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    @if(Auth::user()->role === 'admin')
                    <a href="{{ url('/admin/dashboard') }}" class="text-muted text-decoration-none">Dashboard</a>
                    @else
                    <a href="{{ url('/head/dashboard') }}" class="text-muted text-decoration-none">Dashboard</a>
                    @endif
                </li>
                <li class="breadcrumb-item active" aria-current="page">Data Pengunjung</li>
            </ol>
        </nav>
    </div>

    {{-- CARD UTAMA: FILTER & TABEL --}}
    <div class="card border-0 shadow-sm">
        
        <div class="card-body p-4">
            
            {{-- PANEL AKSI: SEARCH, FILTER, EXPORT --}}
            <form action="{{ route('visitors') }}" method="GET" class="mb-4">
                <div class="row g-3 align-items-end">

                    {{-- 1. Search Box --}}
                    <div class="col-12 col-md-4 col-lg-3">
                        <label for="search" class="form-label small text-muted">Cari Nama / ID</label>
                        <div class="input-group">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau ID..." aria-label="Search">
                            <button class="btn btn-outline-secondary" type="submit" title="Cari"><i class="bi bi-search"></i></button>
                        </div>
                    </div>

                    {{-- 2. Filter Tipe Pengunjung --}}
                    <div class="col-6 col-md-3 col-lg-2">
                        <label for="type" class="form-label small text-muted">Tipe</label>
                        <select name="type" class="form-select">
                            <option value="all">Semua Tipe</option>
                            <option value="dosen" {{ request('type') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                            <option value="mahasiswa" {{ request('type') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            <option value="pegawai" {{ request('type') == 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                            <option value="umum" {{ request('type') == 'umum' ? 'selected' : '' }}>Umum</option>
                        </select>
                    </div>

                    {{-- 3. Filter Tanggal (From) --}}
                    <div class="col-6 col-md-3 col-lg-2">
                        <label for="from" class="form-label small text-muted">Dari Tanggal</label>
                        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                    </div>

                    {{-- 4. Filter Tanggal (To) --}}
                    <div class="col-6 col-md-3 col-lg-2">
                        <label for="to" class="form-label small text-muted">Sampai Tanggal</label>
                        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                    </div>

                    {{-- 5. Tombol Aksi --}}
                    <div class="col-6 col-md-3 col-lg-3 text-end">
                        {{-- Tombol Filter --}}
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        
                        {{-- Tombol Export (Menggunakan hidden input untuk membawa filter) --}}
                        <a href="{{ route('admin.export.csv', array_merge(request()->query(), ['from' => request('from'), 'to' => request('to')])) }}" class="btn btn-outline-success">
                            <i class="bi bi-file-earmark-spreadsheet"></i> Export
                        </a>
                    </div>
                </div>
            </form>
            
            <hr class="mt-4 mb-4">
            
            {{-- TABEL DATA PENGUNJUNG --}}
            <div class="table-responsive">
                <table class="table table-hover table-borderless align-middle" style="min-width: 800px;">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">ID</th>
                            <th>Nama Pengunjung</th>
                            <th>ID/NIM</th>
                            <th>Tipe</th>
                            <th>Asal Instansi</th>
                            <th style="width: 150px;">Tujuan Kunjungan</th>
                            <th style="width: 150px;">Waktu Check-In</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($visitors as $v)
                            <tr>
                                <td class="text-center">{{ $loop->iteration + ($visitors->perPage() * ($visitors->currentPage() - 1)) }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        {{-- Badge Jenis Kelamin --}}
                                        <span class="badge {{ $v->jenis_kelamin == 'L' ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger' }} me-2 py-1 px-2" title="Jenis Kelamin">
                                            <i class="bi {{ $v->jenis_kelamin == 'L' ? 'bi-gender-male' : 'bi-gender-female' }}"></i>
                                        </span>
                                        <span class="fw-semibold">{{ $v->nama }}</span>
                                    </div>
                                </td>
                                <td>{{ $v->visitor_id ?? '-' }}</td>
                                <td>
                                    @php
                                        $badgeColor = [
                                            'mahasiswa' => 'info',
                                            'dosen' => 'primary',
                                            'pegawai' => 'secondary',
                                            'umum' => 'success',
                                        ][$v->type] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $badgeColor }}">{{ ucfirst($v->type) }}</span>
                                </td>
                                <td>{{ $v->instansi ?? '-' }}</td>
                                <td>{{ $v->tujuan ?? '-' }}</td>
                                <td class="text-muted small">
                                    {{ $v->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-info-circle me-1"></i> Data pengunjung tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <div class="text-muted small">
                    Menampilkan {{ $visitors->firstItem() }} hingga {{ $visitors->lastItem() }} dari total {{ $visitors->total() }} data.
                </div>
                <div>
                    {{ $visitors->links() }}
                </div>
            </div>
            
        </div>
    </div>
</x-dashboard-layout>