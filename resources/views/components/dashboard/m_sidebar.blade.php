<div class="p-4">
    <div class="mb-6">
        <a href="{{ url('/') }}" class="block text-xl font-bold">Mahasiswa</a>
    </div>

    <nav class="space-y-1 text-sm">
        <a href="{{ url('/student/dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Dashboard</a>
        <a href="{{ url('/clearance/create') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Ajukan Bebas Pustaka</a>
        <a href="{{ url('/clearances') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Riwayat Pengajuan</a>
        <a href="{{ url('/profile') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Profil</a>
    </nav>
</div>
