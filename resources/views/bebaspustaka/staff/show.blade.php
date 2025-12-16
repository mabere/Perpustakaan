<x-dashboard-layout>

    @section('title', 'Detail Pengajuan #' . $application->id)

    <div class="max-w-6xl mx-auto py-6">

        <h1 class="text-3xl font-bold mb-4 text-gray-800">Detail Pengajuan Bebas Pustaka</h1>
        <p class="text-lg text-muted">
            ID: #{{ $application->id }} |
            Diajukan pada: {{ $application->submitted_at }}
        </p>

        <hr class="my-4">

        {{-- Pesan Status --}}
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-x-octagon-fill me-2 fs-4"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <div class="row g-4">
            {{-- KOLOM KIRI: DETAIL & DOKUMEN --}}
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-light fw-bold text-lg">
                        <i class="bi bi-person-vcard me-2"></i> Data Mahasiswa
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless table-sm mb-0">
                            <tr>
                                <th>Nama</th><td>:</td><td>{{ $application->student_name }}</td>
                            </tr>
                            <tr>
                                <th>NIM</th><td>:</td><td>{{ $application->student_nim }}</td>
                            </tr>
                            <tr>
                                <th>Program Studi</th><td>:</td><td>{{ $application->program_study }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light fw-bold text-lg">
                        <i class="bi bi-folder-check me-2"></i> Dokumen Wajib
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @forelse ($application->documents as $doc)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="fw-medium">
                                        {{ str_replace('_', ' ', strtoupper($doc->doc_type)) }}
                                    </span>
                                    <a href="{{ url('/staff/clearances/document/download', $doc->id) }}"
                                       class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download me-1"></i> Lihat & Unduh
                                    </a>
                                </li>
                            @empty
                                <li class="list-group-item text-danger">
                                    Tidak ada dokumen terlampir.
                                </li>
                            @endforelse
                            <li style="list-style:none" class="mt-3">
                                <a href="{{ route('staff.clearances.index') }}" class="btn btn-primary">
                                    Kembali ke daftar pengajuan
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: TIMELINE STATUS & AKSI --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light fw-bold text-lg">
                        <i class="bi bi-clock-history me-2"></i> Status Pengajuan
                    </div>
                    <div class="card-body">

                        {{-- TIMELINE STATUS --}}
                        <ol class="list-unstyled space-y-4 pt-3 timeline">
                            <li class="active">
                                <p class="fw-semibold">1. Pengajuan Mahasiswa<br>
                                <span class="small text-muted">
                                    Selesai: {{ $application->submitted_at }}
                                </span>
                                </p>
                            </li>

                            <li class="{{ in_array($application->status, ['staff_reviewed','head_review','approved','rejected','returned']) ? 'active' : '' }}">
                                <p class="fw-semibold">2. Verifikasi Staf<br>
                                <span class="small text-muted">
                                    {{ $application->staff_id ? 'Selesai oleh: ' . $application->staff->name : 'Menunggu' }}
                                    @if ($application->staff_id)
                                        <br>Catatan: {{ $application->staff_note ?? 'Tidak ada catatan.' }}
                                    @endif
                                </span>
                                </p>
                            
                            </li>

                            <li class="{{ in_array($application->status, ['head_review','approved','rejected']) ? 'active' : '' }}">
                                <p class="fw-semibold">3. Persetujuan Pimpinan<br>
                                <span class="small text-muted">
                                    {{ $application->head_id ? 'Selesai oleh: ' . $application->head->name : 'Menunggu' }}
                                    @if ($application->head_id)
                                        <br>Catatan: {{ $application->head_note ?? 'Tidak ada catatan.' }}
                                    @endif
                                </span>
                                </p>
                            </li>

                            <li class="{{ $application->status === 'approved' ? 'active' : '' }}">
                                <p class="fw-semibold">4. Selesai (Disetujui)<br>
                                <span class="small text-muted">
                                    {{ $application->status === 'approved'
                                        ? 'Disetujui: ' . $application->approved_at
                                        : 'Status Akhir' }}
                                </span>
                                </p>
                            </li>
                        </ol>

                        <hr class="my-4">

                        {{-- AREA AKSI STAFF --}}
                        @if ($application->status === 'submitted')
                            <h5 class="fw-bold mb-3">Aksi Verifikasi</h5>
                            <div class="d-grid gap-2">
                                <button type="button"
                                        class="btn btn-success"
                                        onclick="openModal('valid')">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Validasi (Lanjut Pimpinan)
                                </button>

                                <button type="button"
                                        class="btn btn-warning"
                                        onclick="openModal('return')">
                                    <i class="bi bi-arrow-return-left me-1"></i>
                                    Kembalikan (Perlu Revisi)
                                </button>
                            </div>
                        @else
                            <div class="alert alert-secondary py-2 small mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                Ajuan sudah diproses. Status saat ini:
                                {{ ucfirst(str_replace('_', ' ', $application->status)) }}.
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ========================================================================== --}}
    {{-- MODAL REVIEW STAFF --}}
    {{-- ========================================================================== --}}
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Review Pengajuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p id="modalActionText" class="mb-3"></p>
                    <div class="mb-3">
                        <label for="noteField" class="form-label">
                            Catatan Staf
                            <span class="text-muted small">(wajib diisi jika mengembalikan)</span>
                        </label>
                        <textarea id="noteField"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Masukkan catatan atau instruksi yang jelas untuk mahasiswa."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button"
                            id="submitBtn"
                            class="btn btn-primary">
                        <span id="submitText">Kirim</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================================== --}}
    {{-- JAVASCRIPT LOGIC --}}
    {{-- ========================================================================== --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Pastikan Bootstrap 5 JS sudah diload di layout
                const reviewModalEl   = document.getElementById('reviewModal');
                const modalTitleEl    = document.getElementById('modalTitle');
                const modalTextEl     = document.getElementById('modalActionText');
                const noteFieldEl     = document.getElementById('noteField');
                const submitBtnEl     = document.getElementById('submitBtn');
                const submitTextEl    = document.getElementById('submitText');

                if (!reviewModalEl || !submitBtnEl) {
                    console.error('Modal element atau tombol submit tidak ditemukan.');
                    return;
                }

                const reviewModal = new bootstrap.Modal(reviewModalEl);
                let currentAction = null;

                // Dibuat global supaya bisa dipanggil dari onclick di Blade
                window.openModal = function (action) {
                    currentAction = action;

                    const isValidAction = action === 'valid';
                    const title = isValidAction ? 'Validasi Dokumen' : 'Kembalikan Ajuan';
                    const text = isValidAction
                        ? 'Anda yakin semua dokumen valid dan akan diteruskan ke Pimpinan?'
                        : 'Anda akan mengembalikan ajuan ini. Catatan wajib diisi untuk memberikan instruksi perbaikan.';

                    modalTitleEl.textContent  = title;
                    modalTextEl.textContent   = text;
                    submitTextEl.textContent  = isValidAction ? 'Validasi' : 'Kembalikan';
                    noteFieldEl.value         = '';

                    reviewModal.show();
                };

                submitBtnEl.addEventListener('click', function () {
                    if (!currentAction) {
                        alert('Aksi tidak dikenali. Tutup dan buka ulang modal.');
                        return;
                    }

                    const note = noteFieldEl.value.trim();

                    // Validasi wajib isi catatan jika aksi "return"
                    if (currentAction === 'return' && note === '') {
                        alert('Catatan wajib diisi saat mengembalikan pengajuan.');
                        return;
                    }

                    // UI: Loading state
                    submitBtnEl.disabled = true;
                    submitBtnEl.innerHTML =
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';

                    fetch("{{ route('staff.clearances.review', $application->id) }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            action: currentAction,
                            note: note
                        })
                    })
                        .then(async (res) => {
                            let data = {};
                            try {
                                data = await res.json();
                            } catch (e) {
                                // Kalau server balikin non-JSON (mis. HTML), tetap lempar error generik
                            }

                            if (!res.ok) {
                                const msg = data.message || data.error || `Kesalahan server (${res.status})`;
                                throw new Error(msg);
                            }

                            return data;
                        })
                        .then((data) => {
                            reviewModal.hide();
                            alert(data.message || 'Pengajuan berhasil diproses.');
                            window.location.href = "{{ route('staff.clearances.index') }}";
                        })
                        .catch((error) => {
                            reviewModal.hide();
                            alert('❌ Gagal memproses ajuan: ' + error.message);
                        })
                        .finally(() => {
                            submitBtnEl.disabled = false;
                            submitBtnEl.innerHTML = submitTextEl.textContent;
                        });
                });
            });
        </script>
    @endpush

</x-dashboard-layout>
