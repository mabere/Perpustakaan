<x-dashboard-layout>
    @section('title', 'Daftar Ajuan Bebas Pustaka (Kepala)')

    <div class="max-w-6xl mx-auto py-6">
        <h1 class="text-3xl font-bold mb-4 text-gray-800">Daftar Ajuan Menunggu Persetujuan</h1>
        <p class="text-muted mb-3">Hanya menampilkan ajuan dengan status <strong>staff_reviewed</strong>.</p>

        @if (session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger mb-3">{{ session('error') }}</div>
        @endif

        @if ($applications->isEmpty())
            <div class="alert alert-info">
                Tidak ada ajuan yang menunggu persetujuan.
            </div>
        @else
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold">
                    Ajuan Menunggu Persetujuan Kepala
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Mahasiswa</th>
                                    <th>NIM</th>
                                    <th>Program Studi</th>
                                    <th>Diajukan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($applications as $app)
                                    <tr>
                                        <td>{{ $app->id }}</td>
                                        <td>{{ $app->student_name ?? $app->user->name ?? '-' }}</td>
                                        <td>{{ $app->student_nim ?? '-' }}</td>
                                        <td>{{ $app->program_study ?? '-' }}</td>
                                        <td>{{ $app->submitted_at }}</td>
                                        <td>
                                            <a href="{{ route('head.clearances.show', $app->id) }}"
                                               class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye"></i> Lihat & Proses
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-dashboard-layout>
