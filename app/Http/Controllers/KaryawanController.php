<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Bidang;
use App\Models\Jabatan;
use App\Models\Pangkat;

class KaryawanController extends Controller
{
    public function index()
{
    $user = auth()->user();

    if ($user->role == 'admin') {
        // Admin bisa melihat semua data karyawan beserta sertifikatnya
        $karyawans = Karyawan::with(['bidang', 'jabatan', 'pangkat', 'sertifikats'])->get();
    } else {
        // User hanya bisa melihat data dirinya sendiri beserta sertifikatnya
        $karyawans = Karyawan::with(['bidang', 'jabatan', 'pangkat', 'sertifikats'])
            ->where('user_id', $user->id)
            ->get();
    }

    // Ambil master data untuk dropdown
    $bidangs = Bidang::all();
    $jabatans = Jabatan::all();
    $pangkats = Pangkat::all();

    return view('master.karyawan', compact('karyawans', 'bidangs', 'jabatans', 'pangkats'));
}

// Memastikan user hanya bisa menambahkan satu data karyawan
public function store(Request $request)
{
    $user = auth()->user();

    // Cek apakah user sudah memiliki data
    if ($user->role == 'user' && Karyawan::where('user_id', $user->id)->exists()) {
        return redirect()->back()->with('error', 'Anda hanya bisa memiliki satu data karyawan.');
    }

    // Validasi input
    $request->validate([
        'nip' => 'required|unique:karyawans,nip',
        'nama' => 'required|string|max:255',
        'bidang' => 'required|exists:bidangs,id',
        'jabatan' => 'required|exists:jabatans,id',
        'pangkat' => 'required|exists:pangkats,id',
    ]);

    // Simpan data dengan user_id untuk user biasa
    Karyawan::create([
        'nip' => $request->nip,
        'nama' => $request->nama,
        'bidang_id' => $request->bidang,
        'jabatan_id' => $request->jabatan,
        'pangkat_id' => $request->pangkat,
        'user_id' => auth()->id(), // User yang sedang login
    ]);

    return redirect()->route('master.karyawan')->with('success', 'Karyawan berhasil ditambahkan!');
}

    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id); 
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'nip' => 'required',
        'nama' => 'required',
        'bidang' => 'required',
        'jabatan' => 'required',
        'pangkat' => 'required',
    ]);

    $karyawan = Karyawan::findOrFail($id);
    $user = auth()->user();

    // Cegah user biasa mengedit data karyawan lain
    if ($user->role !== 'admin' && $karyawan->user_id !== $user->id) {
        return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk mengedit data ini.');
    }

    $karyawan->update([
        'nip' => $request->nip,
        'nama' => $request->nama,
        'bidang_id' => $request->bidang,
        'jabatan_id' => $request->jabatan,
        'pangkat_id' => $request->pangkat,
    ]);

    return redirect()->back()->with('success', 'Data karyawan berhasil diperbarui!');
}


    public function destroy($id)
{
    $karyawan = Karyawan::findOrFail($id);
    $user = auth()->user();

    // Hanya admin atau pemilik data yang bisa menghapus
    if ($user->role !== 'admin' && $karyawan->user_id !== $user->id) {
        return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menghapus data ini.');
    }

    $karyawan->delete();
    
    return redirect()->route('master.karyawan')->with('success', 'Karyawan berhasil dihapus.');
}


}

