<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} | Buku Tamu Perpustakaan</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f9fafb;
            --text-main: #1f2937;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
        }

        /* Hero Section Gradient */
        .hero-section {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            padding: 2rem 0 2rem; /* Extra padding bottom for overlap effect */
            margin-bottom: -3rem; /* Negative margin to pull content up */
            color: white;
            position: relative;
            overflow: hidden;
        }

        /* Background Pattern Decoration */
        .hero-pattern {
            position: absolute;
            top: 0; right: 0; bottom: 0; left: 0;
            opacity: 0.1;
            background-image: radial-gradient(#ffffff 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* Card Styling */
        .card-glass {
            background: #ffffff;
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            border-radius: 16px;
            overflow: hidden;
        }

        .form-floating > .form-control:focus,
        .form-floating > .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.15);
        }

        /* Avatar for Recent Visitors */
        .avatar-initial {
            width: 36px;
            height: 36px;
            background-color: #eef2ff;
            color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Custom Scrollbar for list */
        .recent-list {
            max-height: 350px;
            overflow-y: auto;
        }
        .recent-list::-webkit-scrollbar { width: 5px; }
        .recent-list::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    </style>
</head>
<body>

    {{-- HERO SECTION --}}
    <header class="hero-section">
        <div class="hero-pattern"></div>
        <div class="container position-relative z-1 text-center">
            <span class="badge bg-white bg-opacity-25 text-white border border-white border-opacity-25 rounded-pill px-3 py-1 mb-3">
                <i class="bi bi-building me-1"></i> UPT Perpustakaan Universitas Lakidende Unaaha
            </span>
            <h1 class="fw-bold mb-2">Buku Tamu Digital</h1>
            <p class="text-white lead mx-auto" style="max-width: 1000px;">
                Silakan isi formulir di bawah ini sebelum memasuki area perpustakaan untuk keperluan data kunjungan.
            </p>
        </div>
    </header>

    <main class="container-fluid pb-5">
        <div class="row g-4 justify-content-center">

            {{-- KOLOM KIRI: FORM INPUT (Lebar 7 di desktop) --}}
            <div class="col-lg-7">
                <div class="card card-glass h-100">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                                <i class="bi bi-pencil-square fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Isi Data Kunjungan</h5>
                                <small class="text-muted">Pastikan data yang Anda masukkan valid.</small>
                            </div>
                        </div>

                        {{-- Alert Error (Jika ada validasi Laravel) --}}
                        @if ($errors->any())
                            <div class="alert alert-danger py-2 mb-4 text-small">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('tamu.store') }}" method="POST">
                            @csrf

                            <div class="row g-3">
                                {{-- Nama Lengkap --}}
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap" required>
                                        <label for="nama">Nama Lengkap</label>
                                    </div>
                                </div>

                                {{-- NIM / ID --}}
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="id_pengunjung" name="id_pengunjung" placeholder="NIM/ID" required>
                                        <label for="id_pengunjung">NIM / ID Pengunjung</label>
                                    </div>
                                </div>

                                {{-- Jenis Kelamin --}}
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                            <option value="" selected disabled>Pilih Gender</option>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                        <label for="jenis_kelamin">Jenis Kelamin</label>
                                    </div>
                                </div>

                                {{-- Instansi --}}
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select class="form-select" id="instansi" name="instansi" required>
                                            <option value="" selected disabled>Pilih Fakultas / Prodi</option>
                                            <option value="Teknik Sipil">Teknik Sipil</option>
                                            <option value="Teknik PWK">Teknik PWK</option>
                                            <option value="Agribisnis">Agribisnis</option>
                                            <option value="Administrasi Publik">Administrasi Publik</option>
                                            <option value="Manajemen">Manajemen</option>
                                            <option value="Pendidikan Bahasa dan Sastra Indonesia">Pend. Bhs Indonesia</option>
                                            <option value="Pendidikan Bahasa Inggris">Pend. Bhs Inggris</option>
                                            <option value="Pendidikan Matematika">Pend. Matematika</option>
                                            <option value="Ilmu Hukum">Ilmu Hukum</option>
                                            <option value="Umum">Umum / Lainnya</option>
                                        </select>
                                        <label for="instansi">Instansi / Jurusan</label>
                                    </div>
                                </div>

                                {{-- Tujuan --}}
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select class="form-select" id="tujuan" name="tujuan" required>
                                            <option value="" selected disabled>Pilih Tujuan Kunjungan</option>
                                            <option value="Membaca">Membaca Buku / Jurnal</option>
                                            <option value="Pinjam Buku">Meminjam / Mengembalikan Buku</option>
                                            <option value="Referensi">Mencari Referensi Skripsi</option>
                                            <option value="Diskusi">Diskusi Kelompok</option>
                                        </select>
                                        <label for="tujuan">Tujuan Utama</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-2">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm" style="background-color: var(--primary-color); border:none;">
                                    <i class="bi bi-check-circle-fill me-2"></i> Check-In Sekarang
                                </button>
                                <p class="text-center text-muted small mt-3 mb-0">
                                    Dengan check-in, Anda menyetujui tata tertib perpustakaan.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: STATISTIK (Lebar 5 di desktop) --}}
            <div class="col-lg-5">

                {{-- Widget 1: Recent Visitors --}}
                <div class="card card-glass mb-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0 text-dark">Baru Saja Masuk</h6>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">Live</span>
                        </div>
                    </div>
                    <div class="card-body px-0">
                        <ul class="list-group list-group-flush recent-list">
                            @forelse($recent as $r)
                                <li class="list-group-item border-0 px-4 py-3 d-flex align-items-center">
                                    <div class="avatar-initial me-3 flex-shrink-0">
                                        {{ substr($r->nama, 0, 1) }}
                                    </div>
                                    <div class="flex-grow-1" style="line-height: 1.2;">
                                        <div class="fw-semibold text-dark">{{ $r->nama }}</div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">
                                            {{ $r->instansi }} &bull; {{ $r->tujuan }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <small class="fw-medium text-secondary" style="font-size: 0.75rem;">
                                            {{ $r->created_at->format('H:i') }}
                                        </small>
                                    </div>
                                </li>
                            @empty
                                <li class="text-center py-4 text-muted small">Belum ada pengunjung hari ini.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                {{-- Widget 2: Chart Mingguan--}}
                <div class="card card-glass mt-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 text-dark">Kunjungan Mingguan ({{ date('F Y') }})</h6>
                        <div style="height: 250px; width: 100%;">
                            <canvas id="chartMingguan"></canvas>
                        </div>
                        <p class="text-muted small mt-3 mb-0 text-center">
                            Performa kunjungan minggu ini.
                        </p>
                    </div>
                </div>

                {{-- Widget 2: Chart --}}
                <div class="card card-glass">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 text-dark">Tren Kunjungan (Bulanan)</h6>
                        <div style="height: 250px; width: 100%;">
                            <canvas id="chartPengunjung"></canvas>
                        </div>
                    </div>
                </div>



            </div>

        </div>
    </main>

    {{-- Footer Simple --}}
    <footer class="text-center py-4 mt-auto text-muted small">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Sistem Perpustakaan Universitas Lakidende Unaaha.</p>
        </div>
    </footer>

    {{-- Script Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Setup Chart
        const ctx = document.getElementById('chartPengunjung').getContext('2d');

        // Gradient for Chart Bar
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, '#4f46e5'); // Primary Color
        gradient.addColorStop(1, '#818cf8'); // Light Indigo

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($bulan), // Pastikan controller mengirim array nama bulan
                datasets: [{
                    label: 'Pengunjung',
                    data: @json($jumlah), // Pastikan controller mengirim array angka
                    backgroundColor: gradient,
                    borderRadius: 6, // Rounded bars modern look
                    barThickness: 20, // Tidak terlalu tebal
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }, // Sembunyikan legend default
                    tooltip: {
                        backgroundColor: '#1f2937',
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f3f4f6', // Grid halus
                            borderDash: [5, 5]
                        },
                        ticks: { font: { size: 11 } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });

        // ... (Kode Chart.js sebelumnya untuk chartPengunjung) ...

// --- CHART MINGGUAN ---
const ctxWeekly = document.getElementById('chartMingguan').getContext('2d');

// Gradient untuk Area Chart
const gradientWeekly = ctxWeekly.createLinearGradient(0, 0, 0, 250);
gradientWeekly.addColorStop(0, 'rgba(79, 70, 229, 0.4)'); // Primary Color (transparan)
gradientWeekly.addColorStop(1, 'rgba(79, 70, 229, 0.05)'); // Hampir transparan

new Chart(ctxWeekly, {
    type: 'line',
    data: {
        labels: @json($weeklyLabels), // Dari controller
        datasets: [{
            label: 'Total Kunjungan',
            data: @json($weeklyData), // Dari controller
            backgroundColor: gradientWeekly,
            borderColor: '#4f46e5', // Primary Color
            borderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 8,
            fill: true, // Mengisi area di bawah garis
            tension: 0.4 // Garis melengkung
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1f2937',
                padding: 12,
                cornerRadius: 8,
                displayColors: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f3f4f6',
                },
                ticks: {
                    precision: 0, // Hanya bilangan bulat
                    font: { size: 11 }
                }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 11 } }
            }
        }
    }
});
    </script>
</body>
</html>
