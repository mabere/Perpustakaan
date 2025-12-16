<x-dashboard-layout>
    @section('title', 'Pengajuan Bebas Pustaka')
    <div class="max-w-7xl mx-auto py-6">

        <h1 class="text-3xl font-bold mb-6 text-gray-800">Daftar Pengajuan Bebas Pustaka</h1>
        
        {{-- Pesan Status (Jika ada notifikasi sukses dari aksi lain) --}}
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if ($applications->isEmpty())
            <div class="p-4 bg-yellow-100 text-yellow-800 rounded">
                Belum ada pengajuan bebas pustaka yang tercatat.
            </div>
        @else
            <div class="card shadow border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-gray-100">
                                <tr class="text-left text-sm text-gray-600 uppercase tracking-wider">
                                    <th class="p-3 border">ID</th>
                                    <th class="p-3 border">Nama Mahasiswa</th>
                                    <th class="p-3 border">NIM</th>
                                    <th class="p-3 border">Tanggal Ajuan</th>
                                    <th class="p-3 border">Status</th> 
                                    <th class="p-3 border">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($applications as $app)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-3 border">{{ $app->id }}</td>
                                        <td class="p-3 border font-semibold">{{ $app->student_name }}</td>
                                        <td class="p-3 border">{{ $app->student_nim }}</td>
                                        <td class="p-3 border text-sm">
                                            {{ $app->submitted_at }}
                                        </td>
                                        <td class="p-3 border">
                                            @php
                                                $statusClass = [
                                                    'submitted' => 'bg-info text-info-emphasis',
                                                    'returned' => 'bg-danger text-danger-emphasis',
                                                    'staff_reviewed' => 'bg-primary text-primary-emphasis',
                                                    'head_review' => 'bg-warning text-warning-emphasis',
                                                    'approved' => 'bg-success text-success-emphasis',
                                                    'rejected' => 'bg-dark text-white',
                                                ][$app->status] ?? 'bg-secondary text-secondary-emphasis';
                                            @endphp
                                            <span class="badge {{ $statusClass }} text-uppercase">
                                                {{ str_replace('_', ' ', $app->status) }}
                                            </span>
                                        </td>
                                        <td class="p-3 border">
                                            {{-- Ganti tombol aksi dengan link detail --}}
                                            <a href="{{ route('staff.clearances.show', $app->id) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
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
