<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use App\Models\Bidang;

class BidangController extends Controller
{
    public function index()
    {
        $bidangs = Bidang::all(); 
        return view('master.bidang', compact('bidangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
        ]);

        Bidang::create([
            'nama_bidang' => $request->nama_bidang,
        ]);

        return redirect()->back()->with('success', 'Bidang berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $bidang = Bidang::findOrFail($id); // Cari bidang berdasarkan ID
        return view('bidang.edit', compact('bidang'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:255',
        ]);

        $bidang = Bidang::findOrFail($id);
        $bidang->update([
            'nama_bidang' => $request->nama_bidang,
        ]);

        return redirect()->back()->with('success', 'Bidang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bidang = Bidang::findOrFail($id);
        // Hapus data dari database
        $bidang->delete();
    
        return redirect()->route('master.bidang')->with('success', 'Bidang berhasil dihapus.');
    }
}

