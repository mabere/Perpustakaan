<div class="p-4">
    <div class="mb-6">
        <a href="{{ url('/admin/dashboard') }}" class="block text-xl font-bold">Administrator</a>
    </div>

    <nav class="space-y-1 text-sm">
        <a href="{{ url('/admin/dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Dashboard</a>
        <a href="{{ url('/admin/users') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Manajemen User</a>
        <a href="{{ url('/admin/settings') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Pengaturan</a>
        <a href="{{ url('/admin/visitors') }}" class="block px-3 py-2 rounded hover:bg-gray-50">Pengunjung</a>
    </nav>
</div>