<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VisitorsController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\HeadController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClearanceApplicationController;
use App\Http\Controllers\DonationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// mahasiswa
Route::middleware(['auth','role:mahasiswa'])->group(function(){
    Route::get('/mhs/dashboard', [DashboardController::class, 'indexMhs'])->name('student.dashboard');
    Route::get('/mhs/clearance',[ClearanceApplicationController::class, 'index'])->name('student.clearance.index');
    Route::get('/mhs/clearance/create',[ClearanceApplicationController::class, 'create'])->name('student.clearance.create');
    Route::post('/mhs/clearance',[ClearanceApplicationController::class, 'store'])->name('student.clearance.store');
    Route::get('/mhs/clearance/{id}',[ClearanceApplicationController::class, 'show'])->name('student.clearance.show');
    Route::get('/mhs/clearance/{id}/download',[ClearanceApplicationController::class,'downloadPdf'])->name('clearance.download');

});

// staf
Route::middleware(['auth','role:staf'])->group(function(){
    Route::get('/staff/dashboard', [DashboardController::class, 'indexStaf'])->name('staff.dashboard');
    Route::get('/staff/clearances', [StaffController::class, 'index'])->name('staff.clearances.index');
    Route::get('/staff/clearances/{id}', [StaffController::class, 'show'])->name('staff.clearances.show');
    Route::post('/staff/clearances/{id}/review',[StaffController::class, 'review'])->name('staff.clearances.review');
});

// kepala
Route::middleware(['auth','role:pimpinan'])->group(function(){
    Route::get('/head/dashboard', [DashboardController::class, 'indexKepala'])->name('head.dashboard');
    Route::get('/head/clearances', [HeadController::class, 'index'])->name('head.clearances.index');
    Route::get('/head/clearances/{id}', [HeadController::class, 'show'])->name('head.clearances.show');
    Route::post('/head/clearances/{id}/approve', [HeadController::class, 'approve'])->name('head.clearances.approve');
    
});

// Admin
Route::middleware(['auth','role:admin'])->group(function(){
    Route::get('/admin/dashboard', [DashboardController::class, 'indexAdmin'])->name('admin.dashboard');
    // Route::get('/admin/dashboards', [VisitorsController::class, 'dashboard'])->name('admin.dashboards');
});

Route::middleware(['auth','role:admin,pimpinan,staf'])->group(function () {
    //Admin dan Pimpinan
    Route::get('/visitors/stats', [VisitorsController::class, 'stats'])->name('visitors.stats');
    Route::get('/visitors', [VisitorsController::class, 'allVisitors'])->name('visitors');
    Route::get('/laporan/pengunjung', [VisitorsController::class, 'laporan'])->name('laporan.pengunjung');
    Route::get('/export/csv', [VisitorsController::class, 'exportCsv'])->name('admin.export.csv');
    Route::resource('donations', DonationController::class);

});

// Halaman Form Pengunjung
Route::resource('/tamu', VisitorsController::class);
Route::get('/', [VisitorsController::class, 'index'])->name('tamu.index');

// public verification link (QR)
Route::get('/verify/clearance/{token}', [PublicController::class, 'verify']);
Route::get('/verify/clearance/{token}/download', [PublicController::class, 'downloadByToken']);

require __DIR__.'/auth.php';
