<x-dashboard-layout>

    @section('title', 'Riwayat Pengajuan Bebas Pustaka')

    <div class="max-w-6xl mx-auto py-6">

        <h3 class="text-2xl font-bold mb-4">Riwayat Pengajuan Bebas Pustaka</h3>

        {{-- ALERT STATUS (dari redirect store) --}}
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                <div>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="d-flex justify-content-end mb-4">
            @if ($canSubmitNew)
                <a href="{{ route('student.clearance.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Ajukan Bebas Pustaka Baru
                </a>
            @else
                
                @php
                    $buttonText = 'Pengajuan Sedang Diproses';
                    $buttonClass = 'btn-warning';
        
                    if ($lastStatus === 'approved') {
                        $buttonText = 'Ajuan Selesai';
                        $buttonClass = 'btn-secondary';
                    } elseif ($lastStatus === 'head_review' || $lastStatus === 'staff_reviewed') {
                        $buttonText = 'Menunggu Persetujuan Pimpinan';
                        $buttonClass = 'btn-info';
                    }
                @endphp
        
                <span class="btn {{ $buttonClass }}">
                    <i class="bi bi-info-circle me-1"></i> {{ $buttonText }}
                </span>
            @endif
        </div>

        @if ($applications->isEmpty())
            <div class="alert alert-info text-center">
                Belum ada riwayat pengajuan Bebas Pustaka yang dikirimkan.
            </div>
        @else
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col"># ID</th>
                                    <th scope="col">Tanggal Pengajuan</th>
                                    <th scope="col">NIM</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($applications as $app)
                                    @php
                                        // Helper untuk status visual
                                        $statusClass = [
                                            'submitted' => 'badge bg-info',
                                            'returned' => 'badge bg-warning',
                                            'staff_reviewed' => 'badge bg-primary',
                                            'head_review' => 'badge bg-indigo', // Misal, indigo
                                            'approved' => 'badge bg-success',
                                            'rejected' => 'badge bg-danger',
                                        ][$app->status] ?? 'badge bg-secondary';
                                    @endphp
                                    <tr>
                                        <td>{{ $app->id }}</td>
                                        <td>{{ $app->submitted_at ? $app->submitted_at->format('d M Y') : '-' }}</td>
                                        <td>{{ $app->student_nim }}</td>
                                        <td>
                                            <span class="{{ $statusClass }} text-uppercase">
                                                {{ str_replace('_', ' ', $app->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('student.clearance.show', $app->id) }}" class="btn btn-sm btn-outline-info me-2">
                                                Detail
                                            </a>
                                            {{-- Tambahan: Jika status returned, berikan opsi edit/delete jika diperlukan --}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    {{ $applications->links() }}
                </div>
            </div>
        @endif

    </div>
</x-dashboard-layout>
