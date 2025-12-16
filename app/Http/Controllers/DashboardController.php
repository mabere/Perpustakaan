<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClearanceApplication;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function indexMhs()
    {
        $userId = Auth::id();

        // jumlah total ajuan milik mahasiswa
        $myCount = ClearanceApplication::where('user_id', $userId)->count();

        // jumlah yang menunggu verifikasi (submitted)
        $pendingCount = ClearanceApplication::where('user_id', $userId)
            ->where('status', 'submitted')
            ->count();

        // jumlah yang disetujui
        $approvedCount = ClearanceApplication::where('user_id', $userId)
            ->where('status', 'approved')
            ->count();

        // recent 5 pengajuan milik mahasiswa
        $recent = ClearanceApplication::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.mhs', compact('myCount','pendingCount','approvedCount','recent'));
    }

    public function indexStaf(Request $request)
    {
        // hitungan ringkas
        $pendingCount = ClearanceApplication::where('status', 'submitted')->count();
        $returnedCount = ClearanceApplication::where('status', 'returned')->count();

        // rata-rata waktu proses dari submitted -> staff_reviewed (dalam jam)
        $avgTime = ClearanceApplication::whereNotNull('submitted_at')
            ->whereNotNull('updated_at') // we approximate; better track audit timestamps in real project
            ->where('status', '!=', 'draft')
            ->selectRaw('avg(strftime(\'%s\', coalesce(updated_at, created_at)) - strftime(\'%s\', submitted_at))/3600.0 as avg_hours')
            ->value('avg_hours');

        // recent pengajuan yang perlu staf cek (paginate agar tidak overload)
        $applications = ClearanceApplication::where('status', 'submitted')
            ->orderBy('submitted_at', 'asc')
            ->paginate(15);

        // ensure numeric/pretty avgTime
        $avgTimePretty = $avgTime ? round($avgTime, 2) . ' jam' : '—';

        return view('dashboard.staf', [
            'pendingCount' => $pendingCount,
            'returnedCount' => $returnedCount,
            'avgTime' => $avgTimePretty,
            'applications' => $applications,
        ]);
    }


    public function indexKepala()
    {
        // jumlah ajuan yang menunggu persetujuan kepala (sudah di-review staf)
        $pendingCount = ClearanceApplication::where('status','staff_reviewed')->count();

        // approved this month (based on approved_at)
        $approvedThisMonth = ClearanceApplication::where('status','approved')
            ->whereNotNull('approved_at')
            ->whereRaw("strftime('%Y-%m', approved_at) = strftime('%Y-%m', 'now')") // sqlite-friendly
            ->count();

        // total ajuan
        $totalCount = ClearanceApplication::count();

        // list ajuan menunggu (paginate)
        $applications = ClearanceApplication::where('status', 'staff_reviewed')
            ->orderBy('submitted_at', 'asc')
            ->paginate(15);

        return view('dashboard.kepala', compact('pendingCount','approvedThisMonth','totalCount','applications'));
    }

    public function indexAdmin()
    {
        $userCount = User::count();
        $totalCount = ClearanceApplication::count();

        // active this month: users who created clearance this month
        $activeThisMonth = ClearanceApplication::whereRaw("strftime('%Y-%m', created_at) = strftime('%Y-%m', 'now')")->distinct('user_id')->count('user_id');

        return view('dashboard.admin', compact('userCount','totalCount','activeThisMonth'));
    }
}

