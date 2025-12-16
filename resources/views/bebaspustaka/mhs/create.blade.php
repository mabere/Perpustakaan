<x-dashboard-layout>

    @section('title', 'Form Pengajuan Bebas Pustaka')

    <div class="max-w-4xl mx-auto py-6">

        <h3 class="text-2xl font-bold mb-4">Pengajuan Surat Bebas Pustaka</h3>

        {{-- ============================================================================== --}}
        {{-- BLOK UTAMA: KONTROL TAMPILAN BERDASARKAN STATUS --}}
        {{-- ============================================================================== --}}

        @if ($isClear)
            {{-- KASUS 1: APPROVED (Sudah Bebas Pustaka) --}}
            <div class="alert alert-success d-flex align-items-center mb-5 p-4 shadow-sm" role="alert">
                <i class="bi bi-patch-check-fill me-3 fs-3 flex-shrink-0"></i>
                <div>
                    <h5 class="fw-bold mb-1">Pengajuan Bebas Pustaka telah Selesai!</h5>
                    Pengajuan Bebas Pustaka hanya berlaku satu kali dan ajuan Anda sudah disetujui. Pengajuan ulang hanya bisa dilakukan bila pengajuan sebelumnya ditolak. 
                    <a href="{{ route('student.clearance.index') }}" class="alert-link ms-2 fw-bold">Lihat Riwayat Pengajuan</a>
                </div>
            </div>

        @elseif ($activeApplication)
            {{-- KASUS 2: SEDANG DIPROSES (Blocking Statuses) --}}
            @php
                $statusMap = ['submitted' => 'Sedang Diverifikasi Staf', 'staff_reviewed' => 'Menunggu Keputusan Pimpinan', 'head_review' => 'Menunggu Persetujuan Akhir'];
                $currentStatusLabel = $statusMap[$activeApplication->status] ?? 'Sedang Diproses';
            @endphp

            <div class="alert alert-warning d-flex align-items-center mb-5 p-4 shadow-sm" role="alert">
                <i class="bi bi-hourglass-split me-3 fs-3 flex-shrink-0"></i>
                <div>
                    <h5 class="fw-bold mb-1">Pengajuan Aktif Ditemukan!</h5>
                    Pengajuan Anda statusnya **{{ $currentStatusLabel }}**. Anda tidak dapat membuat pengajuan baru saat ini.
                    <a href="{{ route('student.clearance.show', $activeApplication->id) }}" class="alert-link ms-3 fw-bold">Monitor Status Pengajuan Anda</a>
                </div>
            </div>

        @else
            {{-- KASUS 3: ALLOWED (Draft, Rejected, Returned, atau Baru) --}}

            {{-- Alert jika sebelumnya DITOLAK/DIKEMBALIKAN --}}
            @if ($lastFinishedApplication)
                @php
                    $isRejected = $lastFinishedApplication->status === 'rejected';
                    $alertClass = $isRejected ? 'danger' : 'warning';
                    $alertIcon = $isRejected ? 'bi-x-octagon' : 'bi-arrow-return-left';
                    $alertText = $isRejected ? 'Pengajuan sebelumnya **DITOLAK**.' : 'Pengajuan sebelumnya **DIKEMBALIKAN** oleh Pemeriksa.';
                @endphp
                <div class="alert alert-{{ $alertClass }} d-flex align-items-center mb-4 p-3" role="alert">
                    <i class="bi {{ $alertIcon }} me-3 fs-3 flex-shrink-0"></i>
                    <div>
                        <h5 class="fw-bold mb-1">Perlu Pengajuan Ulang</h5>
                        <p class="mb-0 small">{{ $alertText }} Silakan isi formulir **BARU** di bawah ini.</p>
                        <a href="{{ route('student.clearance.show', $lastFinishedApplication->id) }}" class="alert-link ms-2 fw-bold">Lihat Detail Pengajuan Lama</a>
                    </div>
                </div>
            @endif

            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-send-check me-2"></i> Formulir Pengajuan</h5>
                </div>

                <form action="{{ route('student.clearance.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body p-4">

                        {{-- ALERT DRAFT (Jika ada draft, tampilkan ini dan set hidden field) --}}
                        @if ($draft)
                            <div class="alert alert-info py-2 small mb-4">
                                <i class="bi bi-info-circle-fill me-1"></i> **DRAFT DITEMUKAN:** Formulir ini diisi ulang dari draft terakhir Anda.
                            </div>
                            <input type="hidden" name="draft_id" value="{{ $draft->id }}">
                        @endif

                        {{-- ALERT ERROR --}}
                        @if ($errors->any())
                            <div class="alert alert-danger py-2 mb-4">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif


                        {{-- Navigasi Step (Menggunakan Tabs sederhana) --}}
                        <ul class="nav nav-tabs mb-4" id="clearanceTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="data-tab" data-bs-toggle="tab" data-bs-target="#data-mahasiswa" type="button" role="tab">1. Data Mahasiswa</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="docs-tab" data-bs-toggle="tab" data-bs-target="#upload-dokumen" type="button" role="tab">2. Upload Dokumen</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="clearanceTabContent">

                            {{-- STEP 1: DATA MAHASISWA --}}
                            <div class="tab-pane fade show active" id="data-mahasiswa" role="tabpanel">
                                <h5 class="fw-bold mb-3">Informasi Pribadi</h5>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="student_name" name="student_name"
                                                value="{{ old('student_name', $oldData->student_name ?? ($user->name ?? '')) }}" placeholder="Nama Lengkap" required>
                                            <label for="student_name">Nama Lengkap</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="student_nim" name="student_nim"
                                                value="{{ old('student_nim', $oldData->student_nim ?? ($user->nim ?? '')) }}" placeholder="NIM" required>
                                            <label for="student_nim">NIM</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="program_study" name="program_study"
                                                value="{{ old('program_study', $oldData->program_study ?? ($user->program_study ?? '')) }}" placeholder="Program Studi (Jurusan)">
                                            <label for="program_study">Program Studi (Jurusan)</label>
                                        </div>
                                        <div class="form-text mt-2">Pastikan semua data di atas sudah benar.</div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary mt-4" onclick="document.getElementById('docs-tab').click()">
                                    Lanjut ke Upload Dokumen <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>

                            {{-- STEP 2: UPLOAD DOKUMEN --}}
                            <div class="tab-pane fade" id="upload-dokumen" role="tabpanel">
                                <h5 class="fw-bold mb-3">Unggah Dokumen Pendukung (Wajib)</h5>

                                <div class="alert alert-info py-2 small">
                                    Maksimal ukuran file 3MB per dokumen. Format yang diterima: PDF, JPG, JPEG, PNG.
                                </div>

                                <div id="document-upload-area" class="row g-3">
                                    @foreach ($requiredDocs as $doc)
                                    @php
                                        // Cek apakah dokumen ini sudah diupload di draft
                                        $uploadedDoc = $draft ? $draft->documents->where('doc_type', $doc['type'])->first() : null;
                                        $oldFilename = old('doc_types.'.$loop->index) == $doc['type'] ? old('documents.'.$loop->index) : null;
                                    @endphp
                                    <div class="col-12">
                                        <label class="form-label d-flex align-items-center fw-semibold mb-1">
                                            <i class="bi {{ $doc['icon'] }} me-2 text-primary"></i> {{ $doc['label'] }}
                                            @if ($uploadedDoc)<span class="badge bg-success-subtle text-success ms-2">Draft Tersimpan</span>@else<span class="badge bg-danger-subtle text-danger ms-2">Wajib</span>@endif
                                        </label>
                                        <div class="input-group">
                                            <input type="file" name="documents[]" class="form-control @error('documents') is-invalid @enderror" @if (!$uploadedDoc) required @endif
                                                    id="doc_{{ $doc['type'] }}">
                                            <input type="hidden" name="doc_types[]" value="{{ $doc['type'] }}">

                                            {{-- Menampilkan status file lama/draft --}}
                                            <span class="input-group-text text-muted small">
                                                @if ($uploadedDoc)
                                                    File Draft: {{ $uploadedDoc->filename }}
                                                    <input type="hidden" name="existing_docs[]" value="{{ $uploadedDoc->id }}">
                                                @elseif ($oldFilename)
                                                    File Terpilih: {{ $oldFilename }}
                                                @else
                                                    Pilih File
                                                @endif
                                            </span>
                                        </div>
                                        <div class="form-text">Upload file baru akan menimpa file yang ada di Draft.</div>
                                    </div>
                                    @endforeach
                                </div>

                                <hr class="my-4">

                                {{-- SUBMIT --}}
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('data-tab').click()">
                                        <i class="bi bi-arrow-left"></i> Kembali ke Data
                                    </button>

                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="bi bi-upload me-2"></i> Submit Pengajuan
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        @endif

        {{-- Tombol Kembali --}}
        @if ($isClear || $activeApplication)
            <a href="{{ url()->previous() }}" class="text-blue-600 hover:underline mt-4 d-block">← Kembali</a>
        @endif

    </div>
</x-dashboard-layout>
