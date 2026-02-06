<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelatihan;
use App\Models\BidangPelatihan;
use App\Models\PenerbitPelatihan;

class PelatihanController extends Controller
{
    public function index()
    {
        $pelatihans = Pelatihan::with(['bidangPelatihan', 'penerbit'])->get();
        $bidang_pelatihans = BidangPelatihan::all();
        $penerbit_pelatihans = PenerbitPelatihan::all();
    
        return view('master.pelatihan', compact('pelatihans', 'bidang_pelatihans', 'penerbit_pelatihans'));
    }
    

    public function store(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'bidang_pelatihan' => 'required',
        'penerbit_pelatihan' => 'required',
        'jenis_pelatihan' => 'required',
    ]);

    Pelatihan::create([
        'judul' => $request->judul,
        'bidang_pelatihan_id' => $request->bidang_pelatihan, 
        'penerbit_pelatihan_id' => $request->penerbit_pelatihan, 
        'jenis_pelatihan' => $request->jenis_pelatihan,
    ]);

    return redirect()->back()->with('success', 'Pelatihan berhasil ditambahkan!');
}


    public function edit($id)
        {
            $pelatihan = Pelatihan::findOrFail($id); 
            return view('pelatihan.edit', compact('pelatihan'));
        }
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'bidang_pelatihan' => 'required',
            'penerbit' => 'required',
            'jenis_pelatihan' => 'required',
        ]);

        $pelatihan = Pelatihan::findOrFail($id);
        $pelatihan->update([
            'judul' => $request->judul,
            'bidang_pelatihan_id' => $request->bidang_pelatihan,
            'penerbit_pelatihan_id' => $request->penerbit,
            'jenis_pelatihan_id' => $request->jenis_pelatihan,
        ]);

        return redirect()->back()->with('success', 'Data Pelatihan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pelatihan = Pelatihan::findOrFail($id);
        // Hapus data dari database
        $pelatihan->delete();
    
        return redirect()->route('master.pelatihan')->with('success', 'pelatihan berhasil dihapus.');
    }
}

