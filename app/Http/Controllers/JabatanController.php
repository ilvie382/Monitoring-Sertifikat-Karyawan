<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatans = Jabatan::all(); // Ambil semua data jabatan
        return view('master.jabatan', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
        ]);

        Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan,
        ]);

        return redirect()->back()->with('success', 'Jabatan berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $bidang = Jabatan::findOrFail($id); // Cari jabatan berdasarkan ID
        return view('jabatan.edit', compact('jabatan'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:255',
        ]);

        $jabatan = Jabatan::findOrFail($id);
        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
        ]);

        return redirect()->back()->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        // Hapus data dari database
        $jabatan->delete();
    
        return redirect()->route('master.jabatan')->with('success', 'Jabatan berhasil dihapus.');
    }
}

