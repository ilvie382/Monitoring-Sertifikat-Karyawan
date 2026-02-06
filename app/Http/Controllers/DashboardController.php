<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use Illuminate\Support\Facades\Auth; 

use Illuminate\Support\Facades\View; 

// use App\Http\Controllers\SertifikatController;

class DashboardController extends Controller

{
    public function adminDashboard()
{
    $totalSertifikat = Sertifikat::count();
    $aktif = Sertifikat::whereDate('tanggal_sertifikat_berakhir', '>=', now()) 
    ->count();
    $segaraKadaluarsa = Sertifikat::whereDate('tanggal_sertifikat_berakhir', '>', now()) 
    ->whereDate('tanggal_sertifikat_berakhir', '<=', now()->addDays(30)) 
    ->count();
    $kadaluarsa = Sertifikat::whereDate('tanggal_sertifikat_berakhir', '<', now()) 
    ->count();
    // Menghitung persentase
    if ($totalSertifikat > 0) {
        $persentaseAktif = ($aktif / $totalSertifikat) * 100;
        $persentaseSegeraKadaluarsa = ($segaraKadaluarsa / $totalSertifikat) * 100;
        $persentaseKadaluarsa = ($kadaluarsa / $totalSertifikat) * 100;
    } else {
        $persentaseAktif = 0;
        $persentaseSegeraKadaluarsa = 0;
        $persentaseKadaluarsa = 0;
        // Atau Anda bisa menampilkan pesan kesalahan jika perlu
        echo "Total Sertifikat adalah 0, tidak dapat menghitung persentase.";
    }
    

    return view('welcome', compact('totalSertifikat', 'persentaseAktif', 'persentaseSegeraKadaluarsa', 'persentaseKadaluarsa'));
    
}
public function userDashboard()
{
    $user = Auth::user();
    $totalSertifikat = Sertifikat::where('user_id', $user->id)->count(); // Hitung total sertifikat
    $sertifikat = Sertifikat::where('user_id', $user->id)->paginate(10); // Ambil data sertifikat user

    return view('user.dashboard', compact('sertifikat', 'totalSertifikat'));
}


}

    