<x-dashboard-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold">Halo Kepala, {{ auth()->user()->name }}</h1>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-widgets.stat-card label="Menunggu Persetujuan" :value="$pendingCount ?? 0" />
            <x-widgets.stat-card label="Disetujui Bulan Ini" :value="$approvedThisMonth ?? 0" />
            <x-widgets.stat-card label="Total" :value="$totalCount ?? 0" />
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="font-bold mb-3">Ajuan Menunggu</h2>
            <table class="w-full text-left">
                <thead>
                    <tr class="text-sm text-gray-600">
                        <th class="p-2">Nama</th>
                        <th class="p-2">NIM</th>
                        <th class="p-2">Tanggal</th>
                        <th class="p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications ?? [] as $app)
                        <tr class="border-t">
                            <td class="p-2">{{ $app->student_name }}</td>
                            <td class="p-2">{{ $app->student_nim }}</td>
                            <td class="p-2">{{ $app->submitted_at }}</td>
                            <td class="p-2">
                                <a href="{{ url('/clearance/'.$app->id) }}" class="text-blue-600">Lihat</a>
                                <button onclick="openApproveModal({{ $app->id }})" class="ml-2 px-2 py-1 bg-green-600 text-white rounded">Setujui</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-3 text-gray-500">Tidak ada ajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- approve modal minimal (script memanggil route yang sudah ada) --}}
    <script>
        let targetId = null;
        function openApproveModal(id) {
            targetId = id;
            const note = prompt('Catatan (opsional) untuk persetujuan:');
            if (note === null) return; // batal

            fetch(`/head/clearances/${id}/approve`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ note })
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message || 'Selesai');
                window.location.reload();
            }).catch(() => alert('Terjadi kesalahan'));
        }
    </script>
</x-dashboard-layout>