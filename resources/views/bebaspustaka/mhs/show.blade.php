<x-dashboard-layout>

    @section('title', 'Detail Pengajuan Bebas Pustaka - ' . $application->student_nim)

    {{-- Mapping status ke warna Bootstrap (sesuai statusMap dari Controller) --}}
    @php
        $statusInfo = $statusMap[$application->status] ?? ['color' => 'secondary', 'icon' => 'bi-question-circle'];
    @endphp

    <div class="row g-4">

        {{-- Kiri: Detail Informasi & Dokumen (COL 8) --}}
        <div class="col-lg-8">

            {{-- HEADER & STATUS BADGE --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold text-dark mb-0">Detail Pengajuan #{{ $application->id }}</h3>
                <span class="badge bg-{{ $statusInfo['color'] }} fs-6 px-3 py-2 shadow-sm text-uppercase">
                    <i class="bi {{ $statusInfo['icon'] }} me-1"></i> {{ str_replace('_', ' ', $application->status) }}
                </span>
            </div>

            {{-- CARD 1: INFORMASI MAHASISWA --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="card-title fw-bold mb-0 text-primary"><i class="bi bi-person-badge me-2"></i> Data Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <p class="mb-0 text-muted small">NIM / ID Pengguna</p>
                            <h6 class="fw-bold text-dark">{{ $application->student_nim }}</h6>
                        </div>
                        <div class="col-md-6 mb-2">
                            <p class="mb-0 text-muted small">Nama Mahasiswa</p>
                            <h6 class="fw-bold text-dark">{{ $application->student_name }}</h6>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-0 text-muted small">Program Studi</p>
                            <h6 class="fw-bold text-dark">{{ $application->program_study ?? '-' }}</h6>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-0 text-muted small">Diajukan Pada</p>
                            <h6 class="fw-bold text-dark">
                                <span class="text-muted small">{{ $application->submitted_at->translatedFormat('d F Y') }}</span>
                            </h6>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CARD 2: DOKUMEN YANG DIUNGGAH --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="card-title fw-bold mb-0 text-primary"><i class="bi bi-paperclip me-2"></i> Dokumen Lampiran</h5>
                </div>
                <div class="card-body p-0">
                    @if ($documents->isEmpty())
                        <div class="p-4 text-center text-muted">Tidak ada dokumen yang dilampirkan.</div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($documents as $doc)
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $doc->filename }}</h6>
                                        <small class="text-muted d-block">{{ strtoupper(str_replace('_', ' ', $doc->doc_type)) }} ({{ round($doc->size / 1024 / 1024, 2) }} MB)</small>
                                    </div>
                                    <div>
                                        {{-- Ganti URL download sesuai route Anda --}}
                                        <a href="{{ url('/clearance/document/'.$doc->id.'/download') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-download me-1"></i> Lihat/Unduh
                                        </a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            {{-- CARD 3: CATATAN PEMERIKSA (RIWAYAT) --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="card-title fw-bold mb-0 text-primary"><i class="bi bi-chat-left-text me-2"></i> Riwayat & Catatan</h5>
                </div>
                <div class="card-body">

                    {{-- Catatan Staf --}}
                    <div class="d-flex mb-3 pb-3 border-bottom">
                        <i class="bi bi-person-workspace fs-3 text-secondary me-3"></i>
                        <div>
                            <p class="fw-bold mb-0">Catatan Staf Perpustakaan ({{ $application->staff->name ?? 'Belum Ditugaskan' }})</p>
                            @if ($application->staff_note)
                                <p class="alert alert-secondary p-2 mt-2 mb-0 small">{{ $application->staff_note }}</p>
                            @else
                                <p class="text-muted small mt-1 mb-0">Belum ada catatan dari Staf.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Catatan Pimpinan --}}
                    <div class="d-flex">
                        <i class="bi bi-person-badge fs-3 text-indigo me-3"></i>
                        <div>
                            <p class="fw-bold mb-0">Catatan Kepala Perpustakaan ({{ $application->head->name ?? 'Belum Ditugaskan' }})</p>
                            @if ($application->head_note)
                                <p class="alert alert-indigo p-2 mt-2 mb-0 small">{{ $application->head_note }}</p>
                            @else
                                <p class="text-muted small mt-1 mb-0">Belum ada catatan dari Kepala Perpustakaan.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Kanan: Status & Aksi (COL 4) --}}
        <div class="col-lg-4">

            {{-- WIDGET 1: STATUS PROSES (TIMELINE) --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="card-title fw-bold mb-0 text-primary"><i class="bi bi-list-ol me-2"></i> Alur Proses</h5>
                </div>
                <div class="card-body">
                    {{-- Sederhana Timeline Status --}}
                    <ul class="list-unstyled timeline-steps">
                        <li class="{{ in_array($application->status, ['submitted','returned','staff_reviewed','head_review','approved','rejected']) ? 'active' : '' }}">
                            <p class="fw-semibold">1. Diajukan Mahasiswa</p>
                            <span class="small text-muted">{{ $application->submitted_at->translatedFormat('d F Y') }}</span>
                        </li>
                        <li class="{{ in_array($application->status, ['staff_reviewed','head_review','approved','rejected']) ? 'active' : '' }}">
                            <p class="fw-semibold">2. Verifikasi Staf</p>
                            <span class="small text-muted">{{ $application->staff_id ? 'Selesai: ' . $application->staff->name : 'Menunggu' }}</span>
                        </li>
                        <li class="{{ in_array($application->status, ['head_review','approved']) ? 'active' : '' }}">
                            <p class="fw-semibold">3. Persetujuan Pimpinan</p>
                            <span class="small text-muted">{{ $application->head_id ? 'Selesai: ' . $application->head->name : 'Menunggu' }}</span>
                        </li>
                        <li class="{{ $application->status == 'approved' ? 'active' : '' }}">
                            <p class="fw-semibold">4. Selesai (Disetujui)</p>
                            <span class="small text-muted">{{ $application->approved_at->translatedFormat('d F Y') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- WIDGET 2: AKSI KHUSUS (MAHASISWA & DOWNLOAD) --}}
            @if ($canDownloadPdf)
                <div class="alert alert-success border-0 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-2"><i class="bi bi-file-earmark-pdf me-2"></i> Surat Siap Diunduh</h5>
                    <p class="small mb-3">Pengajuan telah disetujui pada {{ $application->approved_at->translatedFormat('d F Y') }}. Silakan unduh dokumen resmi.</p>
                    <a href="{{ url('/mhs/clearance/'.$application->id.'/download') }}" target="_blank"
                        class="btn btn-success w-100 fw-bold">
                        <i class="bi bi-cloud-arrow-down me-1"></i> UNDUH SURAT BEBAS PUSTAKA
                    </a>
                </div>
            @elseif ($application->status == 'returned' && $currentUserRole == 'mahasiswa')
                <div class="alert alert-warning border-0 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle me-2"></i> Perlu Perbaikan</h5>
                    <p class="small mb-3">Pengajuan dikembalikan oleh Staf. Silakan perbaiki dan ajukan kembali.</p>
                    <a href="{{ url('clearance/edit/') }}{{ $application->id }}" class="btn btn-warning w-100 fw-bold">
                        <i class="bi bi-pencil-square me-1"></i> Perbaiki Pengajuan
                    </a>
                </div>
            @endif

            {{-- Placeholder untuk Aksi Staf/Pimpinan --}}
            @if (in_array($currentUserRole, ['staf', 'pimpinan']))
                <div class="card border-0 shadow-sm bg-light mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-terminal me-2"></i> Panel Aksi (Khusus Admin)</h6>
                        <p class="small text-muted">Di sini akan diletakkan tombol Verifikasi / Kembalikan (untuk Staf) atau Setujui / Tolak (untuk Pimpinan).</p>
                        <a href="#" class="btn btn-sm btn-outline-dark w-100 disabled">Lanjutkan Aksi Verifikasi...</a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- CSS Kustom Timeline --}}
    <style>
        .timeline-steps {
            position: relative;
            padding-left: 1.5rem;
        }
        .timeline-steps::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0.5rem;
            width: 2px;
            background: #e5e7eb; /* Gray line */
        }
        .timeline-steps li {
            position: relative;
            padding-bottom: 2rem;
            padding-left: 1rem;
        }
        .timeline-steps li:last-child {
            padding-bottom: 0;
        }
        .timeline-steps li::before {
            content: '';
            position: absolute;
            width: 1rem;
            height: 1rem;
            background: #9ca3af; /* Gray dot */
            border-radius: 50%;
            left: 0;
            top: 0;
            transform: translateX(-50%);
            z-index: 10;
        }
        .timeline-steps li.active::before {
            background: #4f46e5; /* Primary color when active */
        }
        .timeline-steps li.active p {
            color: #1f2937; /* Darker text when active */
        }
        /* Custom Alert Color for Head Note */
        .alert-indigo {
            background-color: #e0e7ff;
            color: #4338ca;
            border-left: 5px solid #4f46e5;
        }
        .text-indigo {
            color: #4f46e5 !important;
        }
    </style>

</x-dashboard-layout>
