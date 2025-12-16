<x-dashboard-layout>

    @section('title', 'Detail Pengajuan #' . $application->id)

    <div class="max-w-6xl mx-auto py-6">

        <h1 class="text-3xl font-bold mb-4 text-gray-800">Detail Pengajuan Bebas Pustaka</h1>
        <p class="text-lg text-muted">
            ID: #{{ $application->id }} | Diajukan pada: {{ $application->submitted_at }}
        </p>

        <hr class="my-4">

        <div class="row g-4">

            {{-- KOLOM KIRI --}}
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-light fw-bold text-lg">
                        <i class="bi bi-person-vcard me-2"></i> Data Mahasiswa
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless table-sm mb-0">
                            <tr><th>Nama</th><td>:</td><td>{{ $application->student_name ?? $application->user->name }}</td></tr>
                            <tr><th>NIM</th><td>:</td><td>{{ $application->student_nim ?? '-' }}</td></tr>
                            <tr><th>Program Studi</th><td>:</td><td>{{ $application->program_study ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">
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
                                    <a href="{{ url('/staff/learances/document/download', $doc->id) }}"
                                       class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download me-1"></i> Lihat & Unduh
                                    </a>
                                </li>
                            @empty
                                <li class="list-group-item text-danger">Tidak ada dokumen terlampir.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                {{-- Info review staf --}}
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light fw-bold text-lg">
                        <i class="bi bi-clipboard-check me-2"></i> Review Staf
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $application->status)) }}</p>
                        <p class="mb-1"><strong>Staf Verifikator:</strong> {{ optional($application->staff)->name ?? '-' }}</p>
                        <p class="mb-0"><strong>Catatan Staf:</strong> {{ $application->staff_note ?? 'Tidak ada catatan.' }}</p>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light fw-bold text-lg">
                        <i class="bi bi-clock-history me-2"></i> Status & Aksi Kepala
                    </div>
                    <div class="card-body">

                        <ol class="list-unstyled space-y-4 pt-3 timeline">
                            <li class="active">
                                <p class="fw-semibold">1. Pengajuan Mahasiswa<br>
                                <span class="small text-muted">Selesai: {{ $application->submitted_at }}</span></p>
                            </li>

                            <li class="active">
                                <p class="fw-semibold">2. Verifikasi Staf<br>
                                <span class="small text-muted">
                                    {{ $application->staff_id ? 'Selesai oleh: ' . $application->staff->name : 'Menunggu' }}
                                    @if ($application->staff_id)
                                        <br/> Catatan: {{ $application->staff_note ?? 'Tidak ada catatan.' }}
                                    @endif
                                </span></p>
                            </li>

                            <li class="{{ $application->status === 'approved' ? 'active' : '' }}">
                                <p class="fw-semibold">3. Persetujuan Pimpinan<br>
                                <span class="small text-muted">
                                    {{ $application->status === 'approved' ? 'Sudah disetujui.' : 'Menunggu persetujuan Anda.' }}
                                </span></p>
                            </li>
                        </ol>

                        <hr class="my-4">

                        @if ($application->status === 'staff_reviewed')
                            <h5 class="fw-bold mb-3">Aksi</h5>
                            <div class="d-grid gap-2">
                                <button type="button" onclick="openApproveModal()"
                                        class="btn btn-success">
                                    <i class="bi bi-check-circle me-1"></i> Setujui & Generate Surat
                                </button>
                            </div>
                        @else
                            <div class="alert alert-info py-2 small mb-0">
                                <i class="bi bi-info-circle me-1"></i> Ajuan sudah diproses.<br>Status:
                                {{ ucfirst(str_replace('_', ' ', $application->status)) }}.
                            </div>
                        @endif

                        <a href="{{ route('head.clearances.index') }}" class="btn btn-link mt-3 p-0">
                            <i class="bi bi-reply me-2"></i>Kembali ke daftar ajuan
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    {{-- MODAL APPROVE --}}
    <div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approveModalLabel">Setujui Pengajuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>Anda akan menyetujui ajuan ini. Sistem akan membuat surat bebas pustaka (PDF) sekaligus QR untuk verifikasi.</p>
                    <div class="mb-3">
                        <label for="headNoteField" class="form-label">Catatan (opsional)</label>
                        <textarea id="headNoteField" class="form-control" rows="3" placeholder="Catatan untuk mahasiswa (opsional)."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="approveSubmitBtn" class="btn btn-primary">
                        <span id="approveSubmitText">Setujui & Proses</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const approveModal = new bootstrap.Modal(document.getElementById('approveModal'));
        let currentId = {{ $application->id }};

        function openApproveModal() {
            document.getElementById('headNoteField').value = '';
            approveModal.show();
        }

        document.getElementById('approveSubmitBtn').addEventListener('click', function () {
            const note = document.getElementById('headNoteField').value;
            const submitBtn = this;
            const submitTextEl = document.getElementById('approveSubmitText');

            submitBtn.disabled = true;
            submitTextEl.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';

            fetch(`{{ route('head.clearances.approve', $application->id) }}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    note: note
                })
            })
            .then(res => {
                if (!res.ok) {
                    return res.json().then(err => {
                        throw new Error(err.message || 'Kesalahan server.');
                    });
                }
                return res.json();
            })
            .then(data => {
                approveModal.hide();
                alert(data.message || 'Ajuan disetujui.');
                window.location.href = '{{ route('head.clearances.index') }}';
            })
            .catch(error => {
                approveModal.hide();
                alert('Gagal memproses ajuan: ' + error.message);
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitTextEl.textContent = 'Setujui & Proses';
            });
        });
    </script>
    @endpush
</x-dashboard-layout>
