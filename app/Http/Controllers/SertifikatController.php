<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Sertifikat;
use App\Models\Karyawan;


class SertifikatController extends Controller
{
    // Menampilkan halaman sertifikat
    public function index()
{
    if (auth()->user()->role === 'admin') {
        // Admin bisa melihat semua sertifikat
        $sertifikats = Sertifikat::with(['karyawan'])->orderBy('id', 'asc')->paginate(10);
        $karyawans = Karyawan::all(); // Admin bisa melihat semua karyawan
    } else {
        // User hanya bisa melihat sertifikat miliknya
        $sertifikats = Sertifikat::with(['karyawan'])
            ->where('user_id', auth()->id())
            ->orderBy('id', 'asc')
            ->paginate(10);
        
        $karyawans = Karyawan::where('user_id', auth()->id())->get();
    }

    return view('sertifikat', [
        'sertifikats' => $sertifikats,
        'karyawans' => $karyawans
    ]);
}

    
public function store(Request $request)
{
    $request->validate([
        'karyawan' => 'required|exists:karyawans,id',
        'nama_sertif' => 'required|string|max:255',
        'unit_kerja' => 'required|string|max:255',
        'status' => 'required|string|in:aktif,tidak_aktif,brevet',
        'file_path' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        'tanggal_sertifikat_berakhir' => 'nullable|date',
    ]);

    // Ambil data karyawan dan pastikan hanya user yang memiliki karyawan tersebut yang bisa menyimpan
    $karyawan = Karyawan::findOrFail($request->karyawan);
    
    if (auth()->user()->role !== 'admin' && $karyawan->user_id !== auth()->id()) {
        return redirect()->back()->with('error', 'Unauthorized access!');
    }

    $filePath = null;
    if ($request->hasFile('file_path')) {
        $filePath = $request->file('file_path')->store('sertifikats', 'public');
    }
    
    Sertifikat::create([
        'karyawan_id' => $request->karyawan,
        'nama_sertif' => $request->nama_sertif,
        'unit_kerja' => $request->unit_kerja,
        'status' => $request->status,
        'file_path' => $filePath,
        'tanggal_sertifikat_berakhir' => $request->tanggal_sertifikat_berakhir,
        'user_id' => auth()->id(),
    ]);

    return redirect()->back()->with('success', 'Sertifikat berhasil ditambahkan!');
}

public function edit($id)
{
    if (auth()->user()->role === 'admin') {
        $sertifikat = Sertifikat::findOrFail($id);
    } else {
        $sertifikat = Sertifikat::where('user_id', auth()->id())->findOrFail($id);
    }

    return view('sertifikat.edit', compact('sertifikat'));
}

    
public function update(Request $request, $id)
{
    $request->validate([
        'nama_sertif' => 'required|string|max:255',
        'unit_kerja' => 'required|string|max:255',
        'status' => 'required|string|in:aktif,tidak_aktif,brevet',
        'edit_file_path' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        'tanggal_sertifikat_berakhir' => 'nullable|date',
    ]);

    if (auth()->user()->role === 'admin') {
        $sertifikat = Sertifikat::findOrFail($id);
    } else {
        $sertifikat = Sertifikat::where('user_id', auth()->id())->findOrFail($id);
    }

    if ($request->hasFile('edit_file_path')) {
        if ($sertifikat->file_path && Storage::disk('public')->exists($sertifikat->file_path)) {
            Storage::disk('public')->delete($sertifikat->file_path);
        }
        $filePath = $request->file('edit_file_path')->store('sertifikats', 'public');
    } else {
        $filePath = $sertifikat->file_path;
    }
    
    $sertifikat->update([
        'nama_sertif' => $request->nama_sertif,
        'unit_kerja' => $request->unit_kerja,
        'status' => $request->status,
        'file_path' => $filePath,
        'tanggal_sertifikat_berakhir' => $request->tanggal_sertifikat_berakhir,
    ]);
    
    return redirect()->back()->with('success', 'Data Sertifikat Karyawan berhasil diperbarui!');
}

public function destroy($id)
{
    if (auth()->user()->role === 'admin') {
        $sertifikat = Sertifikat::findOrFail($id);
    } else {
        $sertifikat = Sertifikat::where('user_id', auth()->id())->findOrFail($id);
    }

    if ($sertifikat->file_path) {
        Storage::disk('public')->delete($sertifikat->file_path);
    }

    $sertifikat->delete();

    return redirect()->route('sertifikat')->with('success', 'Sertifikat berhasil dihapus.');
}

public function showNotifications() {
    $user = auth()->user();
    
    // Query dasar untuk sertifikat yang akan kedaluwarsa dalam 30 hari
    $soonExpiringQuery = Sertifikat::with('karyawan')
        ->whereBetween('tanggal_sertifikat_berakhir', [now(), now()->addDays(30)])
        ->orderBy('tanggal_sertifikat_berakhir', 'asc');
    
    // Filter berdasarkan role
    if ($user->role !== 'admin') {
        // Untuk user biasa, tambahkan filter user_id
        $soonExpiringQuery->where('user_id', $user->id);
    }
    
    // Ambil daftar sertifikat yang akan kedaluwarsa
    $soonExpiring = $soonExpiringQuery->get();
    
    return view('sertifikat', compact('soonExpiring'));
}

    public function getExpiringCertificates()
{
    $expiring30 = Sertifikat::whereBetween('tanggal_sertifikat_berakhir', [now(), now()->addDays(30)])->get();
    $expiring60 = Sertifikat::whereBetween('tanggal_sertifikat_berakhir', [now()->addDays(31), now()->addDays(60)])->get();
    $expiring90 = Sertifikat::whereBetween('tanggal_sertifikat_berakhir', [now()->addDays(61), now()->addDays(90)])->get();

    return view('laporan.expiring', compact('expiring30', 'expiring60', 'expiring90'));
}

public function dashboard()
{
    $totalSertifikat = Sertifikat::count();
    $aktif = Sertifikat::where('status', 'Aktif')->count();
    $segaraKadaluarsa = Sertifikat::whereDate('tanggal_sertifikat_berakhir', '<=', now()->addDays(30))->count();
    $kadaluarsa = Sertifikat::whereDate('tanggal_sertifikat_berakhir', '<', now())->count();

    // Menghitung persentase
    $persentaseAktif = ($aktif / $totalSertifikat) * 100;
    $persentaseSegeraKadaluarsa = ($segaraKadaluarsa / $totalSertifikat) * 100;
    $persentaseKadaluarsa = ($kadaluarsa / $totalSertifikat) * 100;

    return view('welcome', compact('totalSertifikat', 'persentaseAktif', 'persentaseSegeraKadaluarsa', 'persentaseKadaluarsa'));
}


// public function chart()
// {
//     return response()->json([
//         'labels' => ['Lulus', 'Sedang Diproses', 'Ditolak'],
//         'data' => [50, 30, 20]
//     ])->header('Content-Type', 'application/json');
// }

}

