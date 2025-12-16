<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Perpustakaan Kampus') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    {{-- @include('layouts.navbar') --}}

    <main>
        {{ $slot }}
    </main>

   

    {{-- Footer Fixed Bottom --}}
    <footer class="w-full bg-white text-center text-sm py-3 border-t shadow-inner fixed bottom-0 left-0">
        <p class="text-gray-600">© {{ date('Y') }} Perpustakaan. All rights reserved.</p>
    </footer>

 <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>