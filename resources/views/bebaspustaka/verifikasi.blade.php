<x-app-layout>
    <div class="max-w-3xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Verifikasi Surat Bebas Pustaka</h1>

        <div class="bg-white p-4 rounded shadow mb-4">
            <p><strong>Nama:</strong> {{ $app->student_name }}</p>
            <p><strong>NIM:</strong> {{ $app->student_nim }}</p>
            <p><strong>Program Studi:</strong> {{ $app->program_study }}</p>
            <p><strong>Status:</strong> {{ $app->status }}</p>

            @if ($app->status === 'approved' && $app->pdf_path)
                <div class="mt-4">
                    <a href="{{ url('/verify/clearance/'.$app->qr_code_value.'/download') }}"
                        class="px-4 py-2 bg-green-600 text-white rounded">Download PDF</a>
                </div>
            @endif
        </div>

        <a href="{{ url()->previous() }}" class="text-blue-600">← Kembali</a>
    </div>
</x-app-layout>
