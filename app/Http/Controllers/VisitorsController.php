<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use PDF;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;


class VisitorsController extends Controller
{
    public function index()
    {
        $recent = Visitor::latest()->take(5)->get();

        $bulan = [];
        $jumlah = [];

        // Mengambil data untuk 12 bulan terakhir (atau 12 bulan penuh dalam setahun)
        foreach (range(1, 12) as $m) {
            $bulan[] = date('F', mktime(0, 0, 0, $m, 1));
            $jumlah[] = Visitor::whereYear('created_at', date('Y'))->whereMonth('created_at', $m)->count();
        }

        // --- Statistik Mingguan (Data untuk Chart 2) ---
        $weeklyLabels = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4', 'Minggu 5'];
        $weeklyData = [0, 0, 0, 0, 0];

        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // Query data untuk bulan saat ini
        $monthlyVisitors = Visitor::whereYear('created_at', $now->year)
                                ->whereMonth('created_at', $now->month)
                                ->get();

        // Iterasi melalui pengunjung dan tentukan minggunya
        foreach ($monthlyVisitors as $visitor) {
            $weekNumber = $visitor->created_at->weekOfMonth;

            // Memastikan weekNumber berada dalam range index 1-5
            if ($weekNumber >= 1 && $weekNumber <= 5) {
                $weeklyData[$weekNumber - 1]++; // Kurangi 1 karena array mulai dari index 0
            }
        }

        return view('visitor.create', compact('recent', 'bulan', 'jumlah', 'weeklyLabels', 'weeklyData'));
    }
    
    public function create() { return redirect()->route('tamu.index'); }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'visitor_id' => 'nullable|string|max:255',
            'jenis_kelamin' => 'nullable|string',
            'tujuan' => 'nullable|string',
            'instansi' => 'nullable|string',
            'type' => 'nullable|string'
        ]);

        Visitor::create([
            'nama' => $request->nama,
            'visitor_id' => $request->visitor_id,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tujuan' => $request->tujuan,
            'instansi' => $request->instansi,
            'type' => $request->type ?? 'mahasiswa',
        ]);

        return redirect()->route('tamu.index')->with('success', 'Pengunjung berhasil dicatat!');
    }


    public function dashboard()
    {
        // Total hari ini
        $today = Visitor::whereDate('created_at', today())->count();

        // Total bulan ini
        $month = Visitor::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Total keseluruhan
        $total = Visitor::count();

        // Statistik bulanan (SQLite)
        $bulan = Visitor::selectRaw("strftime('%m', created_at) as bulan")
            ->selectRaw("COUNT(*) as jumlah")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan');

            // Statistik jenis kelamin
        $gender = Visitor::selectRaw("jenis_kelamin, COUNT(*) as jumlah")
            ->groupBy('jenis_kelamin')
            ->pluck('jumlah', 'jenis_kelamin');

        // Jika data kosong, pastikan tetap ada default 0
        $genderData = [
            'L' => $gender['L'] ?? 0,
            'P' => $gender['P'] ?? 0,
        ];

        // Pengunjung terbaru
        $recent = Visitor::latest()->take(5)->get();

        return view('dashboard.dashboard', [
            'today'  => $today,
            'month'  => $month,
            'total'  => $total,
            'bulan'  => $bulan->keys(),
            'jumlah' => $bulan->values(),
            'recent' => $recent,
            'gender' => $genderData,
        ]);
    }

    public function laporan(Request $request)
    {
        // Periode (default bulan ini)
        $month = $request->month ?? now()->format('m');
        $year  = $request->year ?? now()->format('Y');

        // Statistik berdasarkan instansi
        $instansi = Visitor::selectRaw("instansi, COUNT(*) as jumlah")
            ->groupBy('instansi')
            ->pluck('jumlah', 'instansi');

        // Statistik jenis kelamin
        $gender = Visitor::selectRaw("jenis_kelamin, COUNT(*) as jumlah")
            ->groupBy('jenis_kelamin')
            ->pluck('jumlah', 'jenis_kelamin');

        $genderData = [
            'L' => $gender['L'] ?? 0,
            'P' => $gender['P'] ?? 0,
        ];

        // Statistik bulanan SQLite
        $bulanan = Visitor::selectRaw("strftime('%m', created_at) as bulan, COUNT(*) as jumlah")
            ->whereYear('created_at', $year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan');

        // Rata-rata pengunjung harian
        $totalPengunjung = Visitor::count();
        $hariAktif = Visitor::selectRaw("DATE(created_at) as tgl")
            ->groupBy('tgl')
            ->count();
        $rataHarian = $hariAktif > 0 ? round($totalPengunjung / $hariAktif, 2) : 0;

        $nomorSurat = '001/021/UPT-PERPUS/X/' . date('Y');

        // QR-CODE
        $qrContent =
            "Laporan Perpustakaan\n" .
            "Tanggal: " . now()->format('Y-m-d H:i:s') . "\n" .
            "Kepala Perpustakaan: Dr. Ramli, M.Pd";

        // Renderer BaconQrCode berbasis GD (bukan Imagick)
        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        // Output QR dalam bentuk binary PNG
        $qrBinary = $writer->writeString($qrContent);

        // Convert ke base64 agar bisa ditampilkan di DOMPDF
        $qrBase64 = base64_encode($qrBinary);

        // PDF
        $pdf = PDF::loadView('dashboard.laporan', [
            'instansi'   => $instansi,
            'gender'     => $genderData,
            'bulanan'    => $bulanan,
            'rataHarian' => $rataHarian,
            'nomorSurat' => $nomorSurat,
            'date'       => now(),
            'qrBase64'   => $qrBase64,
        ]);

        return $pdf->stream('laporan-pengunjung.pdf');
    }

   public function stats()
    {    
        // Total hari ini
        $today = Visitor::whereDate('created_at', today())->count();

        // Total bulan ini
        $month = Visitor::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Total keseluruhan
        $total = Visitor::count();

        // Statistik bulanan (SQLite)
        $rawBulanan = Visitor::selectRaw("strftime('%m', created_at) as bulan")
            ->selectRaw("COUNT(*) as jumlah")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan');

        $bulanLabels = []; // Label untuk X-Axis (Nama Bulan)
        $bulanData = []; // Data untuk Y-Axis (Jumlah Kunjungan)
        
        // Mapping bulan (1=Januari, 2=Februari, dst.) ke data yang sudah di-query
        for ($i = 1; $i <= 12; $i++) {
            $monthName = date('M', mktime(0, 0, 0, $i, 1));
            $bulanLabels[] = $monthName; // Jan, Feb, Mar...
            $bulanData[] = $rawBulanan->get(str_pad($i, 2, '0', STR_PAD_LEFT)) ?? 0;
        }
        
        $gender = Visitor::selectRaw("jenis_kelamin, COUNT(*) as jumlah")
            ->groupBy('jenis_kelamin')
            ->pluck('jumlah', 'jenis_kelamin');

        $genderData = [
            'L' => $gender['L'] ?? 0,
            'P' => $gender['P'] ?? 0,
        ];

        $recent = Visitor::latest()->take(5)->get();

        return view('dashboard.stats', [  
            'today' => $today,
            'month' => $month,
            'total' => $total,
            'bulanLabels' => $bulanLabels,
            'bulanData' => $bulanData,
            'recent' => $recent,
            'gender' => $genderData,
        ]);
    }


    public function allVisitors(Request $request)
    {
        $query = Visitor::query();

        // 1. Filter Tanggal (Wajib dipertahankan)
        if ($request->filled('from')) {
            // Menggunakan whereDate >= untuk tanggal mulai
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            // Menggunakan whereDate <= untuk tanggal akhir
            $query->whereDate('created_at', '<=', $request->to);
        }

        // 2. Pencarian Teks Global (Peningkatan UI/UX)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                ->orWhere('visitor_id', 'like', '%' . $search . '%');
            });
        }

        // 3. Filter Tipe Pengunjung
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }
        
        // Ambil data dengan paginasi, urutkan terbaru, dan pertahankan query string.
        $visitors = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('visitor.index', compact('visitors'));
    }

    // Export CSV
    public function exportCsv(Request $request)
    {
        $filename = 'visitors_'.now()->format('Ymd_His').'.csv';
        $response = new StreamedResponse(function () use ($request) {
            $handle = fopen('php://output', 'w');
            // head
            fputcsv($handle, ['id', 'name', 'number_id', 'gender', 'purpose', 'faculty', 'created_at']);
            $query = Visitor::query();
            if ($request->filled('from')) {
                $query->whereDate('created_at', '>=', $request->from);
            }
            if ($request->filled('to')) {
                $query->whereDate('created_at', '<=', $request->to);
            }
            $query->orderBy('created_at', 'desc')->chunk(1000, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->id,
                        $row->name,
                        $row->number_id,
                        $row->gender,
                        $row->purpose,
                        $row->faculty,
                        $row->created_at->toDateTimeString(),
                    ]);
                }
            });
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="'.$filename.'"');

        return $response;
    }

}
