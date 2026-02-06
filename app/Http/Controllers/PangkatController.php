<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pangkat;

class PangkatController extends Controller
{
    public function index()
    {
        $pangkats = Pangkat::all(); // Ambil semua data portofolio
        return view('master.pangkat', compact('pangkats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pangkat' => 'required|string|max:255',
        ]);

        Pangkat::create([
            'nama_pangkat' => $request->nama_pangkat,
        ]);

        return redirect()->back()->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pangkat = Pangkat::findOrFail($id); // Cari pangkat berdasarkan ID
        return view('pangkat.edit', compact('pangkat'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pangkat' => 'required|string|max:255',
        ]);

        $pangkat = Pangkat::findOrFail($id);
        $pangkat->update([
            'nama_pangkat' => $request->nama_pangkat,
        ]);

        return redirect()->back()->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pangkat = Pangkat::findOrFail($id);
        // Hapus data dari database
        $pangkat->delete();
    
        return redirect()->route('master.pangkat')->with('success', 'Portofolio berhasil dihapus.');
    }
}

