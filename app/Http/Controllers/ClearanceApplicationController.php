<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ApplicationDocument;
use App\Models\ClearanceApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;

class ClearanceApplicationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        Carbon::setLocale('id');
        $applications = ClearanceApplication::where('user_id', $user->id)
            ->where('status', '!=', 'draft')
            ->latest('submitted_at')
            ->paginate(10);

        // Cek status pengajuan terakhir
        $lastApplicationStatus = $applications->first() ? $applications->first()->status : null;
    
        // Blok pengajuan baru 
        $blockingStatuses = ['submitted', 'staff_reviewed', 'head_review', 'approved'];

        // Tampilkan tombol "Ajukan Baru"
        $canSubmitNew = true;
        
        if ($lastApplicationStatus) {
            // Cek apakah status terakhir termasuk dalam status yang memblokir
            if (in_array($lastApplicationStatus, $blockingStatuses)) {
                $canSubmitNew = false;
            }
        }
    
        return view('bebaspustaka.mhs.index', [
            'applications' => $applications,
            'userRole' => $user->role,
            'lastStatus' => $lastApplicationStatus,
            'canSubmitNew' => $canSubmitNew,
        ]);
    }

    public function create()
    {
        $user = Auth::user();

        // 1. Tentukan Dokumen yang Wajib Diunggah (Dapat disesuaikan)
        $requiredDocs = [
            ['type' => 'sk_yudisium', 'label' => 'Surat Keterangan Lulus (SKL) / Tanda Yudisium', 'icon' => 'bi-file-earmark-check'],
            ['type' => 'surat_bebas_pinjam', 'label' => 'Surat Keterangan Bebas Pinjaman Buku', 'icon' => 'bi-journal-check'],
            ['type' => 'sumbangan_karya', 'label' => 'Formulir Sumbangan Karya Ilmiah', 'icon' => 'bi-file-earmark-code'],
        ];

        // Status yang memblokir pengajuan baru (sedang diproses)
        $blockingStatuses = ['submitted', 'staff_reviewed', 'head_review'];

        // Cek apakah ada aplikasi aktif yang memblokir
        $activeApplication = ClearanceApplication::where('user_id', $user->id)
            ->whereIn('status', $blockingStatuses)
            ->latest()
            ->first();

        // Inisialisasi
        $draft = null;
        $lastFinishedApplication = null;

        if (!$activeApplication) {
            // Cek Draft (jika tidak ada yang aktif)
            $draft = ClearanceApplication::where('user_id', $user->id)
                ->where('status', 'draft')
                ->with('documents') // Eager load dokumen draft jika ingin ditampilkan
                ->latest()
                ->first();

            // Ambil aplikasi terakhir yang DITOLAK/DIKEMBALIKAN untuk feedback
            $lastFinishedApplication = ClearanceApplication::where('user_id', $user->id)
                ->whereIn('status', ['rejected', 'returned'])
                ->latest()
                ->first();
        }

        // Cek status APPROVED
        $isClear = ClearanceApplication::where('user_id', $user->id)
            ->where('status', 'approved')
            ->exists();

        return view('bebaspustaka.mhs.create', [
            'user' => $user,
            'activeApplication' => $activeApplication,
            'draft' => $draft,
            'requiredDocs' => $requiredDocs,
            'isClear' => $isClear,
            'lastFinishedApplication' => $lastFinishedApplication,
            // Data lama dari draft (jika ada)
            'oldData' => $draft ?? new ClearanceApplication(),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi
        $request->validate([
            'student_name' => 'required|string|max:255',
            'student_nim' => 'required|string|max:50',
            'program_study' => 'nullable|string|max:255',

            // Memastikan dokumen yang wajib terisi:
            'documents' => 'required|array|min:1',
            'documents.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:3072', // Dikecilkan ke 3MB (Best Practice)

            'doc_types' => 'required|array',
            'doc_types.*' => 'required|string|max:50',

            // Pengecekan keamanan: Tidak boleh ada aplikasi aktif yang sedang berjalan
            'active_app_check' => 'in:0', // Hidden field yang dikirim dari form
        ], [
            'active_app_check.in' => 'Anda sudah memiliki pengajuan yang sedang diproses. Silakan cek status Anda.'
        ]);

        // Pengecekan Kuantitas Dokumen: Pastikan jumlah doc_types sama dengan dokumen
        if (count($request->file('documents')) !== count($request->input('doc_types'))) {
            return back()->withInput()->withErrors(['documents' => 'Kesalahan sistem: Jumlah dokumen dan tipe dokumen tidak cocok.']);
        }

        // 2. Proses Transaksi
        DB::beginTransaction();
        try {
            // Hapus draft lama jika ada
            ClearanceApplication::where('user_id', $user->id)->where('status', 'draft')->delete();

            // Buat record aplikasi baru
            $application = ClearanceApplication::create([
                'user_id' => $user->id,
                'student_name' => $request->input('student_name'),
                'student_nim' => $request->input('student_nim'),
                'program_study' => $request->input('program_study'),
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            // 3. Simpan dan Catat Dokumen
            foreach ($request->file('documents') as $index => $file) {
                $docType = $request->input("doc_types.$index");
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();

                // Nama file disimpan dengan timestamp dan id agar unik: ID_APL_TYPE.EXT
                $storedFilename = $application->id . '_' . $docType . '_' . time() . '.' . $extension;
                $relativePath = "clearances/{$application->id}/" . $storedFilename;

                // Simpan ke disk 'local' (storage/app)
                Storage::disk('local')->putFileAs(
                    "clearances/{$application->id}",
                    $file,
                    $storedFilename
                );

                // Simpan metadata dokumen
                ApplicationDocument::create([
                    'clearance_application_id' => $application->id,
                    'doc_type' => $docType,
                    'filename' => $originalName,
                    'disk_path' => $relativePath,
                    'mime' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ]);
            }

            DB::commit();

            return redirect()->route('clearance.index')
                ->with('success', 'Pengajuan Bebas Pustaka berhasil dikirim! Silakan tunggu proses verifikasi staf.');
        } catch (\Throwable $e) {
            DB::rollBack();

            // Log Error untuk debugging
            // Log::error("Clearance Store Failed: " . $e->getMessage());

            return back()->withInput()->withErrors([
                'error' => '❌ Gagal menyimpan pengajuan karena kesalahan server/upload. Mohon coba lagi. (' . $e->getMessage() . ')'
            ]);
        }
    }
    /**
     * Store a new clearance application (mahasiswa submit).
     */
    public function stores(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'student_name' => 'required|string|max:255',
            'student_nim' => 'required|string|max:50',
            'program_study' => 'nullable|string|max:255',
            // documents[] dan doc_types[] harus berkorespondensi
            'documents' => 'required|array|min:1',
            'documents.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5 MB
            'doc_types' => 'required|array',
            'doc_types.*' => 'required|string|max:50',
        ]);

        // Pastikan jumlah doc_types sama dengan documents
        if (count($request->file('documents')) !== count($request->input('doc_types'))) {
            return back()->withInput()->withErrors(['documents' => 'Jumlah dokumen dan tipe dokumen tidak cocok.']);
        }

        DB::beginTransaction();
        try {
            // Buat record aplikasi
            $application = ClearanceApplication::create([
                'user_id' => $user->id,
                'student_name' => $request->input('student_name'),
                'student_nim' => $request->input('student_nim'),
                'program_study' => $request->input('program_study'),
                'status' => 'submitted', // langsung submitted
                'submitted_at' => now(),
            ]);

            // Simpan tiap file ke disk 'local' agar tidak public. Path berstruktur.
            // Path contoh: clearances/{user_id}/{application_id}/{random}_{original}
            foreach ($request->file('documents') as $index => $file) {
                $docType = $request->input("doc_types.$index", 'other');
                $storedFilename = Str::random(12) . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $relativePath = "clearances/{$user->id}/{$application->id}/" . $storedFilename;

                // Disk 'local' menulis ke storage/app/
                Storage::disk('local')->putFileAs(
                    "clearances/{$user->id}/{$application->id}",
                    $file,
                    $storedFilename
                );

                // Simpan metadata dokumen
                ApplicationDocument::create([
                    'clearance_application_id' => $application->id,
                    'doc_type' => $docType,
                    'filename' => $file->getClientOriginalName(),
                    'disk_path' => $relativePath,
                    'mime' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ]);
            }

            DB::commit();

            // (Opsional) Dispatch notification ke staff
            return redirect()->route('clearance.show', ['id' => $application->id])
                ->with('success', 'Pengajuan berhasil dikirim. Tunggu verifikasi staf.');
        } catch (\Throwable $e) {
            DB::rollBack();
            // hapus file yang sempat tersimpan (best-effort)
            // karena kita menulis per file di atas, kita tidak melacaknya di variabel lokal,
            // tetap kembalikan error agar developer tahu.
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan pengajuan: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $user = Auth::user();

        // Eager loading hanya relasi 'documents'
        $application = ClearanceApplication::with('documents')->findOrFail($id);

        // 1. Otorisasi (Logika tetap sama)
        $allowedRoles = ['staf', 'pimpinan'];
        if ($application->user_id !== $user->id && ! in_array($user->role, $allowedRoles)) {
            abort(403, 'Anda tidak punya akses melihat pengajuan ini.');
        }

        // 2. Mengambil data Staf dan Pimpinan secara manual (Tanpa relasi)
        $staffName = null;
        $headName = null;

        if ($application->staff_id) {
            $staffUser = User::find($application->staff_id);
            $staffName = $staffUser ? $staffUser->name : 'N/A';
        }

        if ($application->head_id) {
            $headUser = User::find($application->head_id);
            $headName = $headUser ? $headUser->name : 'N/A';
        }

        // 3. Data Tambahan untuk View
        $canDownloadPdf = $application->status === 'approved' && !empty($application->pdf_path);
        $statusMap = $this->getStatusMap(); // Asumsi method helper ini tetap ada

        return view('bebaspustaka.mhs.show', [
            'application' => $application,
            'documents' => $application->documents,
            'canDownloadPdf' => $canDownloadPdf,
            'statusMap' => $statusMap,
            'currentUserRole' => $user->role,
            // Tambahkan nama staf dan pimpinan ke view
            'staffName' => $staffName,
            'headName' => $headName,
        ]);
    }
    private function getStatusMap()
    {
        return [
            'draft' => ['color' => 'secondary', 'icon' => 'bi-pencil'],
            'submitted' => ['color' => 'info', 'icon' => 'bi-clock'],
            'returned' => ['color' => 'warning', 'icon' => 'bi-arrow-return-left'],
            'staff_reviewed' => ['color' => 'primary', 'icon' => 'bi-person-check'],
            'head_review' => ['color' => 'indigo', 'icon' => 'bi-person-badge'], // Warna baru untuk pimpinan
            'approved' => ['color' => 'success', 'icon' => 'bi-check-circle'],
            'rejected' => ['color' => 'danger', 'icon' => 'bi-x-circle'],
        ];
    }


    /**
     * Download PDF hasil approved (hanya mahasiswa pemilik) atau head/staff yang berwenang.
     * Meng-stream file dari disk 'local' setelah verifikasi hak akses.
     */
    public function downloadPdf($id)
    {
        $user = Auth::user();
        $application = ClearanceApplication::findOrFail($id);

        // Akses: pemilik mahasiswa, staff yang memproses, atau kepala.
        $allowed = false;
        if ($application->user_id === $user->id) {
            $allowed = true;
        } elseif (in_array($user->role, ['staff', 'head'])) {
            // staff/head boleh download untuk tugas mereka; kamu bisa perketat jika mau
            $allowed = true;
        }

        if (! $allowed) {
            abort(403, 'Anda tidak berwenang mengunduh file ini.');
        }

        if (empty($application->pdf_path)) {
            abort(404, 'File PDF belum tersedia untuk aplikasi ini.');
        }

        // pdf_path disimpan relatif ke storage/app/ (karena pakai disk local storage)
        $pdfPath = $application->pdf_path;

        if (! Storage::disk('public')->exists($pdfPath)) {
            abort(404, 'File PDF tidak ditemukan di server.');
        }

        // Beri nama download yang rapi: clearance_{nim}_{id}.pdf
        $downloadName = 'clearance_' . preg_replace('/\W+/', '_', $application->student_nim) . '_' . $application->id . '.pdf';

        // StreamedResponse agar memory-efficient
        return Storage::disk('public')->download($pdfPath, $downloadName);
        // Alternatif manual streaming:
        // return new StreamedResponse(function() use ($pdfPath) {
        //     $stream = Storage::disk('local')->readStream($pdfPath);
        //     fpassthru($stream);
        //     if (is_resource($stream)) { fclose($stream); }
        // }, 200, [
        //     'Content-Type' => 'application/pdf',
        //     'Content-Disposition' => "attachment; filename=\"{$downloadName}\"",
        // ]);
    }
}
