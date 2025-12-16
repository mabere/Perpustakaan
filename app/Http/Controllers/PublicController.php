<?php

namespace App\Http\Controllers;

use App\Models\ClearanceApplication;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    /**
     * Tampilkan halaman verifikasi publik berdasarkan token.
     */
    public function verify($token)
    {
        $app = ClearanceApplication::with('documents')->where('qr_code_value', $token)->first();

        if (! $app) {
            abort(404, 'Token verifikasi tidak valid.');
        }

        return view('bebaspustaka.verifikasi', [
            'app' => $app,
        ]);
    }

    /**
     * Download PDF via token (public). Hanya jika token cocok dan status approved.
     */
    public function downloadByToken($token)
    {
        $app = ClearanceApplication::where('qr_code_value', $token)->firstOrFail();

        if ($app->status !== 'approved' || empty($app->pdf_path)) {
            abort(404, 'Dokumen tidak tersedia.');
        }

        $pdfPath = $app->pdf_path;
        if (! Storage::disk('local')->exists($pdfPath)) {
            abort(404, 'File PDF tidak ditemukan.');
        }

        // streaming download public (tidak perlu otentikasi karena token unik)
        $downloadName = 'clearance_' . preg_replace('/\W+/', '_', $app->student_nim) . '_' . $app->id . '.pdf';
        return Storage::disk('local')->download($pdfPath, $downloadName);
    }
}
