<?php

namespace App\Http\Controllers;

use App\Models\ClearanceApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function index()
    {
        $applications = ClearanceApplication::with('user')
            ->where('status', '!=', 'draft') 
            ->orderBy('submitted_at', 'desc')
            ->paginate(15);

        return view('bebaspustaka.staff.index', [
            'applications' => $applications,
        ]);
    }

    public function show($id)
    {
        // Eager load relasi staff dan head agar namanya bisa diakses di timeline
        $application = ClearanceApplication::with(['user', 'staff', 'head', 'documents'])
            ->findOrFail($id);

        // [Otorisasi Tambahan]: Anda mungkin ingin memastikan Staf hanya bisa melihat aplikasi
        // yang relevan atau yang ada di lingkup kerjanya, tapi untuk saat ini kita biarkan semua.

        return view('bebaspustaka.staff.show', compact('application'));
    }

    public function review(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:valid,return',
            'note' => 'nullable|string|max:2000',
        ]);

        $app = ClearanceApplication::findOrFail($id);

        // Cegah staf memproses aplikasi yang sudah di-review staf sebelumnya
        if (! in_array($app->status, ['submitted'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ajuan tidak berada pada status yang dapat diperiksa staf.'
            ], 422);
        }

        if ($request->action === 'valid') {

            // Status lanjut ke kepala perpustakaan
            $app->update([
                'status'    => 'staff_reviewed',
                'staff_id'  => Auth::id(),
                'staff_note'=> $request->note,
            ]);

            return response()->json([
                'status'  => 'ok',
                'message' => 'Ajuan telah diverifikasi dan dikirim ke Kepala Perpustakaan.'
            ]);
        }

        if ($request->action === 'return') {

            // Kembalikan ke mahasiswa untuk perbaikan
            $app->update([
                'status'    => 'returned',
                'staff_id'  => Auth::id(),
                'staff_note'=> $request->note,
            ]);

            return response()->json([
                'status'  => 'ok',
                'message' => 'Ajuan telah dikembalikan kepada mahasiswa untuk diperbaiki.'
            ]);
        }
    }
}
