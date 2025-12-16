<?php

namespace App\Http\Controllers;

use BaconQrCode\Writer;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with('items')->latest()->paginate(10);
        return view('donasi.index', compact('donations'));
    }

    public function create()
    {
        $donation = new Donation();

        $items = old('items');

        if (!is_array($items) || empty($items)) {
            $items = [
                [
                    'book_title' => '',
                    'author'     => '',
                    'publisher'  => '',
                    'year'       => null,
                    'quantity'   => 1,
                    'condition'  => '',
                    'notes'      => ''
                ]
            ];
        }

        return view('donasi.create', compact('donation','items'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'penyumbang' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',

            // validasi multi item
            'items' => 'required|array|min:1',
            'items.*.book_title' => 'required|string|max:255',
            'items.*.author' => 'nullable|string|max:255',
            'items.*.publisher' => 'nullable|string|max:255',
            'items.*.year' => 'nullable|integer|min:1900|max:2099',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.condition' => 'nullable|string',
            'items.*.note' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {

            // SIMPAN HEADER
            $donation = Donation::create([
                'penyumbang' => $request->penyumbang,
                'institusi'  => $request->instansi,
                'alamat'     => $request->alamat,
                'keterangan' => $request->keterangan,
                'serial_number' => 0,
                'nomor_surat'   => null
            ]);

            // SIMPAN DETAIL ITEM
            foreach ($request->items as $item) {
                $donation->items()->create([
                    'book_title'     => $item['book_title'],
                    'author' => $item['author'] ?? null,
                    'publisher'  => $item['publisher'] ?? null,
                    'year'     => $item['year'] ?? null,
                    'quantity'    => $item['quantity'],
                    'condition'    => $item['condition'] ?? null,
                    'notes'=> $item['notes'] ?? null,
                ]);
            }
            
            // -- GENERATE NOMOR SURAT --
            $createdAt = $donation->created_at;
            $kodeInstansi = '021/UPT-PERPUS';
            $bulanRomawi = $this->romanNumerals($createdAt->month);
            $tahun = $createdAt->year;

            // nomor urut per bulan
            $last = Donation::whereYear('created_at', $tahun)
                            ->whereMonth('created_at', $createdAt->month)
                            ->whereNotNull('serial_number')
                            ->orderBy('serial_number', 'desc')
                            ->lockForUpdate()
                            ->first();

            $newSerial = $last ? $last->serial_number + 1 : 1;
            $formattedSerial = str_pad($newSerial, 3, '0', STR_PAD_LEFT);

            $nomorFull = "{$formattedSerial}/{$kodeInstansi}/{$bulanRomawi}/{$tahun}";

            $donation->update([
                'serial_number' => $newSerial,
                'nomor_surat'   => $nomorFull
            ]);

            DB::commit();

            return redirect()->route('donations.index')
                            ->with('success', 'Sumbangan Buku Berhasil Disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['msg' => $e->getMessage()]);
        }
    }


    public function edit(Donation $donation)
    {
        // jika ada old input (validasi gagal), gunakan itu
        $items = old('items');

        if (!is_array($items)) {
            // ambil dari database
            $items = $donation->items->map(function($it){
                return [
                    'book_title' => $it->book_title,
                    'author'     => $it->author,
                    'publisher'  => $it->publisher,
                    'year'       => $it->year,
                    'quantity'   => $it->quantity,
                    'condition'  => $it->condition,
                    'notes'      => $it->notes,
                ];
            })->toArray();
        }

        // jika item kosong (tidak mungkin, tapi antisipasi)
        if (empty($items)) {
            $items = [[
                'book_title' => '',
                'author' => '',
                'publisher' => '',
                'year' => null,
                'quantity' => 1,
                'condition' => '',
                'notes' => ''
            ]];
        }

        return view('donasi.edit', compact('donation','items'));
    }


    public function update(Request $request, Donation $donation)
    {
        $request->validate([
            'penyumbang' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.book_title' => 'required|string|max:255',
            'items.*.author' => 'nullable|string|max:255',
            'items.*.publisher' => 'nullable|string|max:255',
            'items.*.year' => 'nullable|integer|min:1900|max:2099',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.condition' => 'nullable|string|max:255',
            'items.*.notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {

            // UPDATE HEADER
            $donation->update([
                'penyumbang' => $request->penyumbang,
                'institusi'  => $request->instansi,
                'alamat'     => $request->alamat,
                'keterangan' => $request->keterangan,
            ]);

            // RESET DETAIL ITEM
            $donation->items()->delete();

            foreach ($request->items as $item) {
                $donation->items()->create([
                    'book_title' => $item['book_title'],
                    'author'     => $item['author'] ?? null,
                    'publisher'  => $item['publisher'] ?? null,
                    'year'       => $item['year'] ?? null,
                    'quantity'   => $item['quantity'],
                    'condition'  => $item['condition'] ?? null,
                    'notes'      => $item['notes'] ?? null,
                ]);
            }

            DB::commit();
            return redirect()->route('donations.index')->with('success', 'Data sumbangan berhasil diperbarui.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['msg' => $e->getMessage()]);
        }
    }


    public function destroy(Donation $donation)
    {
        $donation->delete();

        return redirect()->route('donations.index')->with('success', 'Data buku sumbangan berhasil dihapus.');
    }

    public function shows($id)
    {
        $data = Donation::findOrFail($id);

        // Nomor surat unik per donasi (contoh format)
        $nomorSurat = $data->nomor_surat;

        // QR Code
        $qrContent =    "Bukti Penerimaan Buku Sumbangan\n" .
                        "Tanggal: " . now()->format('Y-m-d H:i:s') . "\n" .
                        "Nomor:" . $nomorSurat . "\n" .
                        "Kepala Perpustakaan: Dr. Ramli, M.Pd";

        try {
            $renderer = new ImageRenderer(
                new RendererStyle(200),
                new SvgImageBackEnd()
            );

            $writer = new Writer($renderer);
            $svgString = $writer->writeString($qrContent);

            // Base64 encode untuk DOMPDF
            $qrBase64 = base64_encode($svgString);

        } catch (\Throwable $e) {
            $qrBase64 = null; // fallback supaya PDF tetap bisa dibuat
        }

        // kirim data ke view PDF
        $pdf = \PDF::loadView('donasi.surat', [
            'data' => $data,
            'nomorSurat' => $nomorSurat,
            'qrBase64' => $qrBase64,
        ]);

        return $pdf->stream("surat-sumbangan-{$data->id}.pdf");
    }

    public function show($id)
    {
        $data = Donation::with('items')->findOrFail($id);

        // Nomor surat unik per donasi
        $nomorSurat = $data->nomor_surat ?? '-';

        // QR Content (pakai info donasi)
        $qrContent = "Bukti Penerimaan Buku Sumbangan\n"
                . "Nomor: " . $nomorSurat . "\n"
                . "Penyumbang: " . ($data->penyumbang ?? '-') . "\n"
                . "Tanggal: " . ($data->created_at ? $data->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s'));

        try {
            $renderer = new ImageRenderer(
                new RendererStyle(200),
                new SvgImageBackEnd()
            );

            $writer = new Writer($renderer);
            $svgString = $writer->writeString($qrContent);

            // Base64 encode untuk embedding di DOMPDF
            $qrBase64 = base64_encode($svgString);

        } catch (\Throwable $e) {
            \Log::error('QR generation failed: '.$e->getMessage());
            $qrBase64 = null; // fallback
        }

        // load view PDF dan stream
        $pdf = \PDF::loadView('donasi.surat', [
            'data' => $data,
            'nomorSurat' => $nomorSurat,
            'qrBase64' => $qrBase64,
        ])->setPaper('A4', 'portrait');

        return $pdf->stream("surat-sumbangan-{$data->id}.pdf");
    }

    private function romanNumerals($month) 
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $map[(int)$month] ?? '';
    }


}
