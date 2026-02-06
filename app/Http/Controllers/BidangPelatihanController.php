<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BidangPelatihan;

class BidangPelatihanController extends Controller
{
    public function index()
    {
        $bidang_pelatihans = BidangPelatihan::all(); // Ambil semua data Bidang Pelatihan
        return view('master.bidang_pelatihan', compact('bidang_pelatihans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bidang_pelatihan' => 'required|string|max:255',
        ]);

        BidangPelatihan::create([
            'bidang_pelatihan' => $request->bidang_pelatihan,
        ]);

        return redirect()->back()->with('success', 'Bidang Pelatihan berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $bidang_pelatihan = BidangPelatihan::findOrFail($id); // Cari Bidang Pelatihan berdasarkan ID
        return view('bidang_pelatihan.edit', compact('bidang_pelatihan'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'bidang_pelatihan' => 'required|string|max:255',
        ]);

        $bidang_pelatihan = BidangPelatihan::findOrFail($id);
        $bidang_pelatihan->update([
            'bidang_pelatihan' => $request->bidang_pelatihan,
        ]);

        return redirect()->back()->with('success', 'Bidang Pelatihan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bidang_pelatihan = BidangPelatihan::findOrFail($id);
        // Hapus data dari database
        $bidang_pelatihan->delete();
    
        return redirect()->route('master.bidang_pelatihan')->with('success', 'Bidang pelatihan berhasil dihapus.');
    }
}


