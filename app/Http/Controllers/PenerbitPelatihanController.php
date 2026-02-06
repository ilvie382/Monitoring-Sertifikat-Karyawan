<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenerbitPelatihan;

class PenerbitPelatihanController extends Controller
{
    public function index()
    {
        $penerbits = PenerbitPelatihan::all(); // Ambil semua data Penerbit Pelatihan
        return view('master.penerbit', compact('penerbits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penerbit' => 'required|string|max:255',
        ]);

        PenerbitPelatihan::create([
            'penerbit' => $request->penerbit,
        ]);

        return redirect()->back()->with('success', 'Penerbit Pelatihan berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $penerbit = PenerbitPelatihan::findOrFail($id); // Cari Penerbit Pelatihan berdasarkan ID
        return view('penerbit.edit', compact('penerbit'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'penerbit' => 'required|string|max:255',
        ]);

        $penerbit = PenerbitPelatihan::findOrFail($id);
        $penerbit->update([
            'penerbit' => $request->penerbit,
        ]);

        return redirect()->back()->with('success', 'Penerbit Pelatihan berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $penerbit = PenerbitPelatihan::findOrFail($id);
        // Hapus data dari database
        $penerbit->delete();
    
        return redirect()->route('master.penerbit')->with('success', 'Penerbit Pelatihan berhasil dihapus.');
    }
}

