<?php

namespace App\Http\Controllers;

use PDF;
use BaconQrCode\Writer;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ClearanceApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use BaconQrCode\Renderer\ImageRenderer;
use Illuminate\Support\Facades\Storage;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;

class HeadController extends Controller
{
    public function index()
    {
            $applications = ClearanceApplication::with('user', 'documents')
                ->orderBy('submitted_at', 'asc')
                ->get();

            return view('bebaspustaka.kepala.index', [
                'applications' => $applications,
            ]);
    }
    public function show($id)
    {
        $app = ClearanceApplication::with(['user', 'documents', 'staff'])
            ->findOrFail($id);

        return view('bebaspustaka.kepala.show', [
            'application' => $app,
        ]);
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'note' => 'nullable|string|max:2000',
        ]);
        
        // Menggunakan Transaksi Database untuk menjamin Atomicity (Nomor tidak ganda)
        return DB::transaction(function () use ($request, $id) {
            
            // 1. Inisialisasi Data Dasar
            $app = ClearanceApplication::with('documents', 'user', 'head')->findOrFail($id);
            $headUser = Auth::user();
            $approvedAt = now();
            
            // 2. Cek Status
            if ($app->status !== 'staff_reviewed') {
                return response()->json(['message'=>'Status tidak valid'],422);
            }

            // 3. OTOMASI PENOMORAN SURAT DENGAN LOCKING (serial_number)            
            $kodeInstansi = '021/UPT-PERPUS';
            $bulanRomawi = $this->romanNumerals($approvedAt->month); 
            $tahun = $approvedAt->year;
            
            // Pengurutan berdasarkan serial_number terakhir
            $lastApp = ClearanceApplication::whereYear('approved_at', $tahun)
                                            ->whereMonth('approved_at', $approvedAt->month)
                                            ->whereNotNull('serial_number')
                                            ->orderBy('serial_number', 'desc')
                                            ->lockForUpdate()
                                            ->first();

            // Tentukan Nomor Urut Baru
            $newSerialNumber = $lastApp ? $lastApp->serial_number + 1 : 1;
            $serialNumberFormatted = str_pad($newSerialNumber, 3, '0', STR_PAD_LEFT); 
            $fullClearanceNumber = "{$serialNumberFormatted}/{$kodeInstansi}/{$bulanRomawi}/{$tahun}";
            
            // -----------------------------------------------------------------
            // 4. GENERATE TOKEN & QR
            // -----------------------------------------------------------------
            $token = Str::uuid()->toString();
            $qrValue = url('/verify/clearance/'.$token);
            
            try {
                $renderer = new ImageRenderer(
                    new RendererStyle(300),
                    new SvgImageBackEnd()
                );
                $writer = new Writer($renderer);
                $svgString = $writer->writeString($qrValue);

                // Simpan ke storage (opsional)
                $svgPath = "clearances_qr/qr_{$app->id}_" . time() . ".svg";
                Storage::disk('public')->put($svgPath,$svgString);

            } catch (\Throwable $e){
                return response()->json(['message'=>'QR gagal dibuat: '.$e->getMessage()],500);
            }

            $qrBase64 = base64_encode($svgString); 
            
            // -----------------------------------------------------------------
            // 5. GENERATE PDF
            // -----------------------------------------------------------------
            $pdfViewData = [
                'app'               => $app,
                'headUser'          => $headUser,
                'qrBase64'          => $qrBase64,
                'qrCodeValue'       => $qrValue,
                'approvedDate'      => $approvedAt->format('d F Y'),
                'clearanceNumber'   => $fullClearanceNumber,
            ];

            try{
                $pdf = PDF::loadView('bebaspustaka.pdf',$pdfViewData)->setPaper('a4','portrait');
                $pdfPath = "clearances_pdf/clearance_{$app->id}_" . time() . ".pdf";
                Storage::disk('public')->put($pdfPath,$pdf->output());

            } catch(\Throwable $e){
                return response()->json(['message'=>'Gagal generate PDF → '.$e->getMessage()],500);
            }

            // -----------------------------------------------------------------
            // 6. UPDATE DATABASE (Final Save)
            // -----------------------------------------------------------------
            $app->update([
                'status'             => 'approved',
                'head_id'            => Auth::id(),
                'head_note'          => $request->note,
                'approved_at'        => $approvedAt,
                'pdf_path'           => $pdfPath,
                'qr_code_value'      => $token,
                'serial_number'      => $newSerialNumber,
                'clearance_number'   => $fullClearanceNumber,
            ]);

            // 7. Respon Sukses
            return response()->json([
                'message' => 'Berhasil disetujui & PDF dibuat. Nomor surat: ' . $fullClearanceNumber,
                'pdf'     => $pdfPath,
                'verify'  => $qrValue,
            ]);
            
        }); // End DB::transaction
    }
    private function romanNumerals($month) 
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $map[$month] ?? '';
    }

}
