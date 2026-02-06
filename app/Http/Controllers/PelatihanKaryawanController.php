<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PelatihanKaryawan;
use App\Models\Karyawan;
use App\Models\Pelatihan;
use App\Models\BidangPelatihan;
use App\Models\PenerbitPelatihan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PelatihanKaryawanController extends Controller
{
    protected const ITEMS_PER_PAGE = 10;

    public function index()
    {
        try {
            $user = Auth::user(); // Ambil user yang sedang login
    
            $query = PelatihanKaryawan::with([
                'karyawan', 
                'jabatan', 
                'pelatihan:id,judul,jenis_pelatihan', 
                'penerbit',
                'bidangPelatihan'
            ]);
    
            // Jika bukan admin, hanya tampilkan data miliknya sendiri
            if ($user->role !== 'admin') {
                $query->where('user_id', $user->id);
            }
    
            $pelatihan_karyawans = $query->orderBy('id', 'desc')->paginate(self::ITEMS_PER_PAGE);
    
            $karyawans = Karyawan::select('id', 'nama', 'nip')->get();
            $pelatihans = Pelatihan::all();
            $bidang_pelatihans = BidangPelatihan::all();
            $penerbit_pelatihans = PenerbitPelatihan::all();
    
            return view('pelatihan_karyawan', compact(
                'pelatihan_karyawans', 
                'pelatihans', 
                'karyawans', 
                'penerbit_pelatihans',
                'bidang_pelatihans'
            ));
        } catch (\Exception $e) {
            Log::error('Error in index method:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
    
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data.');
        }
    }
    

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
    
            $user = Auth::user(); // Ambil user yang sedang login
    
            $validated = $request->validate([
                'karyawan' => 'required|exists:karyawans,id',
                'pelatihan' => 'required', // pelatihan wajib diisi, baik oleh admin maupun user
                'bidang_pelatihan' => 'required|exists:bidang_pelatihans,id',
                'penerbit_pelatihan' => 'required|exists:penerbit_pelatihans,id',
                'tanggal_pelatihan' => 'required|date',
                'jenis_pelatihan' => 'required',
            ]);
    
            // Jika user bukan admin, pastikan hanya bisa input data dirinya sendiri
            if ($user->role !== 'admin') {
                $karyawan = Karyawan::where('id', $request->karyawan)
                                    ->where('user_id', $user->id)
                                    ->first();
                if (!$karyawan) {
                    return redirect()->back()
                        ->with('error', 'Anda hanya dapat menambahkan pelatihan untuk diri sendiri.')
                        ->withInput();
                }
            } else {
                $karyawan = Karyawan::findOrFail($request->karyawan);
            }
    
            // Jika user bukan admin dan menginput pelatihan secara manual
            if ($user->role !== 'admin') {
                // Cek apakah pelatihan manual sudah ada (untuk mencegah duplikasi)
                $pelatihan = Pelatihan::create([
                    'judul' => $request->pelatihan,
                    'jenis_pelatihan' => $request->jenis_pelatihan, // Asumsikan pelatihan manual diinputkan lengkap
                    'bidang_pelatihan_id' => $request->bidang_pelatihan,
                    'penerbit_pelatihan_id' => $request->penerbit_pelatihan,
                ]);
            } else {
                // Jika admin, pelatihan diambil dari database
                $pelatihan = Pelatihan::findOrFail($request->pelatihan);
            }
    
            $data = [
                'karyawan_id' => $request->karyawan,
                'pelatihan_id' => $pelatihan->id, // ID pelatihan baru atau yang dipilih
                'bidang_pelatihan_id' => $request->bidang_pelatihan,
                'penerbit_pelatihan_id' => $request->penerbit_pelatihan,
                'tanggal_pelatihan' => $request->tanggal_pelatihan,
                'nip' => $karyawan->nip,
                'jabatan_id' => $karyawan->jabatan_id,
                'user_id' => $user->id // Set user_id dari user yang login
            ];
    
            Log::info('Creating record with data:', $data);
    
            PelatihanKaryawan::create($data);
    
            DB::commit();
    
            return redirect()->back()
                ->with('success', 'Data Pelatihan Karyawan berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in store method:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
    
            return redirect()->back()
                ->with('error', 'Gagal menambahkan data: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    

public function update(Request $request, $id)
{
    try {
        DB::beginTransaction();

        $user = Auth::user(); // Ambil user yang sedang login

        $validated = $request->validate([
            'karyawan' => 'required|exists:karyawans,id',
            'pelatihan' => 'required',
            'bidang_pelatihan' => 'required|exists:bidang_pelatihans,id',
            'penerbit_pelatihan' => 'required|exists:penerbit_pelatihans,id',
            'tanggal_pelatihan' => 'required|date',
        ]);

        $pelatihan_karyawan = PelatihanKaryawan::findOrFail($id);

        // Jika user bukan admin, pastikan hanya bisa mengedit data yang dia buat sendiri
        if ($user->role !== 'admin' && $pelatihan_karyawan->user_id !== $user->id) {
            return redirect()->back()
                ->with('error', 'Anda hanya dapat mengedit data yang Anda buat sendiri.')
                ->withInput();
        }

        $karyawan = Karyawan::findOrFail($request->karyawan);

        $pelatihan_karyawan->update([
            'karyawan_id' => $request->karyawan,
            'pelatihan_id' => $request->pelatihan,
            'judul' => $request->pelatihan,
            'jenis_pelatihan' => $request->jenis_pelatihan,
            'bidang_pelatihan_id' => $request->bidang_pelatihan,
            'penerbit_pelatihan_id' => $request->penerbit_pelatihan,
            'tanggal_pelatihan' => $request->tanggal_pelatihan,
            'nip' => $karyawan->nip,
            'jabatan_id' => $karyawan->jabatan_id,
            'user_id' => $user->id // Update user_id sesuai yang login
        ]);

        DB::commit();

        return redirect()->back()
            ->with('success', 'Data Pelatihan Karyawan berhasil diperbarui!');
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error in update method:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return redirect()->back()
            ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
            ->withInput();
    }
}


public function destroy($id)
{
    try {
        DB::beginTransaction();

        $user = Auth::user(); // Ambil user yang sedang login
        $pelatihan_karyawan = PelatihanKaryawan::findOrFail($id);

        // Jika user bukan admin, pastikan hanya bisa menghapus data yang dia buat sendiri
        if ($user->role !== 'admin' && $pelatihan_karyawan->user_id !== $user->id) {
            return redirect()->back()
                ->with('error', 'Anda hanya dapat menghapus data yang Anda buat sendiri.');
        }

        $pelatihan_karyawan->delete();
        
        DB::commit();

        return redirect()->route('pelatihan_karyawan')
            ->with('success', 'Data pelatihan Karyawan berhasil dihapus.');
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error in destroy method:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return redirect()->back()
            ->with('error', 'Gagal menghapus data. Silakan coba lagi.');
    }
}

}