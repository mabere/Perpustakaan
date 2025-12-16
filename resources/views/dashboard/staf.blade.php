<x-dashboard-layout>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}</h1>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            {{-- <x-widgets.stat-card label="Menunggu Review" :value="$pendingCount ?? 0" />
            <x-widgets.stat-card label="Dikembalikan" :value="$returnedCount ?? 0" />
            <x-widgets.stat-card label="Rata-rata Waktu" :value="$avgTime ?? '—'" /> --}}
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="font-bold mb-3">Pengajuan Masuk</h2>
            {{-- table --}}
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
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-3 text-gray-500">Tidak ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dashboard-layout>
