<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\PangkatController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\PenerbitPelatihanController;
use App\Http\Controllers\BidangPelatihanController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PelatihanKaryawanController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanPelatihanController;
use App\Http\Controllers\LaporanSertifikatController;


// Route::get('/', function () {
//     return view('auth.login');
// });

// Route::get('/dashboard', function () {
//     return view('welcom');
// })->name('welcome');

// // Route untuk Login
// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::middleware(['web'])->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    });

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'handleLogin'])->name('user.login');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::middleware(['App\Http\Middleware\Authenticate', 'App\Http\Middleware\RoleMiddleware:admin'])->get('/welcome', [DashboardController::class, 'adminDashboard'])->name('welcome');
    Route::middleware(['App\Http\Middleware\Authenticate', 'App\Http\Middleware\RoleMiddleware:user'])->get('/user/dashboard', [DashboardController::class, 'userDashboard'])->name('user.dashboard');

});

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

//route untuk manage account
Route::get('/manage-account', [AuthController::class, 'editProfile'])->name('account.edit');
Route::post('/manage-account', [AuthController::class, 'updateProfile'])->name('account.update');;


// Route::get('/dashboard', [AuthController::class, 'welcome'])->name('welcome');

Route::middleware(['App\Http\Middleware\Authenticate', 'App\Http\Middleware\RoleMiddleware:admin'])->group(function () {
// Rute untuk halaman MasterBidang
Route::get('/master/bidang', [BidangController::class, 'index'])->name('master.bidang');
Route::post('/master/bidang', [BidangController::class, 'store'])->name('master.bidang.store');
Route::get('/bidang/{id}', [BidangController::class, 'edit'])->name('master.bidang.edit');
Route::put('/bidang/{id}', [BidangController::class, 'update'])->name('master.bidang.update');
Route::delete('/bidang/{id}', [BidangController::class, 'destroy'])->name('master.bidang.destroy');

// Rute untuk halaman MasterJabatan
Route::get('/master/jabatan', [JabatanController::class, 'index'])->name('master.jabatan');
Route::post('/master/jabatan', [JabatanController::class, 'store'])->name('master.jabatan.store');
Route::get('/jabatan/{id}', [JabatanController::class, 'edit'])->name('master.jabatan.edit');
Route::put('/jabatan/{id}', [JabatanController::class, 'update'])->name('master.jabatan.update');
Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy'])->name('master.jabatan.destroy');

// Rute untuk halaman MasterPangkat
Route::get('/master/pangkat', [PangkatController::class, 'index'])->name('master.pangkat');
Route::post('/master/pangkat', [PangkatController::class, 'store'])->name('master.pangkat.store');
Route::get('/pangkat/{id}', [PangkatController::class, 'edit'])->name('master.pangkat.edit');
Route::put('/pangkat/{id}', [PangkatController::class, 'update'])->name('master.pangkat.update');
Route::delete('/pangkat/{id}', [PangkatController::class, 'destroy'])->name('master.pangkat.destroy');

// Rute untuk halaman MasterPenerbitPelatihan
Route::get('/master/penerbit', [PenerbitPelatihanController::class, 'index'])->name('master.penerbit');
Route::post('/master/penerbit', [PenerbitPelatihanController::class, 'store'])->name('master.penerbit.store');
Route::get('/penerbit/{id}', [PenerbitPelatihanController::class, 'edit'])->name('master.penerbit.edit');
Route::put('/penerbit/{id}', [PenerbitPelatihanController::class, 'update'])->name('master.penerbit.update');
Route::delete('/penerbit/{id}', [PenerbitPelatihanController::class, 'destroy'])->name('master.penerbit.destroy');

// Rute untuk halaman MasterBidangPelatihan
Route::get('/master/bidang_pelatihan', [BidangPelatihanController::class, 'index'])->name('master.bidang_pelatihan');
Route::post('/master/bidang_pelatihan', [BidangPelatihanController::class, 'store'])->name('master.bidang_pelatihan.store');
Route::get('/bidang_pelatihan/{id}', [BidangPelatihanController::class, 'edit'])->name('master.bidang_pelatihan.edit');
Route::put('/bidang_pelatihan/{id}', [BidangPelatihanController::class, 'update'])->name('master.bidang_pelatihan.update');
Route::delete('/bidang_pelatihan/{id}', [BidangPelatihanController::class, 'destroy'])->name('master.bidang_pelatihan.destroy');
Route::delete('/bidang_pelatihan/{id}', [BidangPelatihanController::class, 'destroy'])->name('master.bidang_pelatihan.destroy');

// Rute untuk halaman MasterPelatihan
Route::get('/master/pelatihan', [PelatihanController::class, 'index'])->name('master.pelatihan');
Route::post('/master/pelatihan', [PelatihanController::class, 'store'])->name('master.pelatihan.store');
Route::get('/pelatihan/{id}', [PelatihanController::class, 'edit'])->name('master.pelatihan.edit');
Route::put('/pelatihan/{id}', [PelatihanController::class, 'update'])->name('master.pelatihan.update');
Route::delete('/pelatihan/{id}', [PelatihanController::class, 'destroy'])->name('master.pelatihan.destroy');
});

Route::middleware(['App\Http\Middleware\Authenticate'])->group(function () {
    // Route untuk menampilkan daftar karyawan (admin lihat semua, user lihat data sendiri)
    Route::get('master/karyawan', [KaryawanController::class, 'index'])->name('master.karyawan');

    // Route untuk menyimpan data karyawan (bisa diakses admin & user)
    Route::post('master/karyawan', [KaryawanController::class, 'store'])->name('master.karyawan.store');

    // Route untuk edit dan update data karyawan (hanya untuk pemilik data atau admin)
    Route::get('/karyawan/{id}', [KaryawanController::class, 'edit'])->name('master.karyawan.edit');
    Route::put('/karyawan/{id}', [KaryawanController::class, 'update'])->name('master.karyawan.update');

    // Route untuk hapus data karyawan (hanya admin)
    Route::delete('/karyawan/{id}', [KaryawanController::class, 'destroy'])->name('master.karyawan.destroy')->middleware('admin');
});

// Rute untuk halaman PelatihanKaryawan
Route::get('/pelatihan_karyawan', [PelatihanKaryawanController::class, 'index'])->name('pelatihan_karyawan');
Route::post('/pelatihan_karyawan', [PelatihanKaryawanController::class, 'store'])->name('pelatihan_karyawan.store');
Route::get('/pelatihan_karyawan/{id}', [PelatihanKaryawanController::class, 'edit'])->name('pelatihan_karyawan.edit');
Route::put('/pelatihan_karyawan/{id}', [PelatihanKaryawanController::class, 'update'])->name('pelatihan_karyawan.update');
Route::delete('/pelatihan_karyawan/{id}', [PelatihanKaryawanController::class, 'destroy'])->name('pelatihan_karyawan.destroy');

// Rute untuk halaman Sertifikat
Route::get('/sertifikat', [SertifikatController::class, 'index'])->name('sertifikat');
Route::post('/sertifikat', [SertifikatController::class, 'store'])->name('sertifikat.store');
Route::get('/sertifikat/{id}', [SertifikatController::class, 'edit'])->name('sertifikat.edit');
Route::put('/sertifikat/{id}', [SertifikatController::class, 'update'])->name('sertifikat.update');
Route::delete('/sertifikat/{id}', [SertifikatController::class, 'destroy'])->name('sertifikat.destroy');

//Route untuk notification
Route::get('/notifications', [SertifikatController::class, 'showNotifications']);

//Route untuk halaman Expiring Laporan
Route::get('/laporan/expiring', [SertifikatController::class, 'getExpiringCertificates'])->name('laporan.expiring');

//Laporan cetak Pelatihan Karyawan
Route::get('/laporan_pelatihan', [LaporanPelatihanController::class, 'index'])->name('laporan_pelatihan.index');
Route::get('/laporan_pelatihan/pdf', [LaporanPelatihanController::class, 'cetakPDF'])->name('laporan_pelatihan.pdf');

//Laporan cetak Sertifikat Karyawan
Route::get('/laporan_sertifikat', [LaporanSertifikatController::class, 'index'])->name('laporan_sertifikat.index');
Route::get('/laporan_sertifikat/pdf', [LaporanSertifikatController::class, 'cetakPDF'])->name('laporan_sertifikat.pdf');

//Route untuk PieChart

// Route::get('/sertifikat/chart', [SertifikatController::class, 'chart'])->name('sertifikat.chart');

// routes/web.php
Route::get('/debug-notifikasi', function() {
    // Data user
    $userData = auth()->check() ? 
        ['id' => auth()->id(), 'role' => auth()->user()->role] : 
        'Not logged in';
    
    // Query dasar
    $query = Sertifikat::whereDate('tanggal_sertifikat_berakhir', '<=', now()->addDays(30))
                      ->whereDate('tanggal_sertifikat_berakhir', '>=', now());
    
    // Jika user login dan bukan admin
    if (auth()->check() && auth()->user()->role !== 'admin') {
        $query->where('user_id', auth()->id());
    }
    
    // Ambil data
    $sertifikat = $query->get();
    
    // Tampilkan debug info
    return [
        'user' => $userData,
        'sql' => $query->toSql(),
        'bindings' => $query->getBindings(),
        'count' => $sertifikat->count(),
        'data' => $sertifikat->take(5)->toArray()
    ];
});
