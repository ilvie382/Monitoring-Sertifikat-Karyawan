<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PelatihanKaryawan;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPelatihanController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        $search = $request->get('search');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = PelatihanKaryawan::with(['karyawan', 'jabatan', 'pelatihan', 'penerbit', 'bidangPelatihan']);

        // Filter berdasarkan rentang tanggal jika ada
        if (!empty($startDate) && !empty($endDate)) {
            $query->whereBetween('tanggal_pelatihan', [$startDate, $endDate]);
        }

        // Filter berdasarkan pencarian jika ada
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('karyawan', function ($subQuery) use ($search) {
                    $subQuery->where('nama', 'like', "%$search%");
                })
                ->orWhereHas('jabatan', function ($subQuery) use ($search) {
                    $subQuery->where('nama_jabatan', 'like', "%$search%");
                })
                ->orWhereHas('pelatihan', function ($subQuery) use ($search) {
                    $subQuery->where('judul', 'like', "%$search%");
                })
                ->orWhereHas('bidangPelatihan', function ($subQuery) use ($search) {
                    $subQuery->where('bidang_pelatihan', 'like', "%$search%");
                })
                ->orWhereHas('penerbit', function ($subQuery) use ($search) {
                    $subQuery->where('penerbit', 'like', "%$search%");
                })
                ->orWhere('tanggal_pelatihan', 'like', "%$search%");
            });
        }

        $pelatihan_karyawans = $query->orderBy('id', 'desc')->paginate($perPage)->appends(request()->query());

        return view('laporan_pelatihan.index', compact('pelatihan_karyawans', 'search', 'startDate', 'endDate'));
    }

    public function cetakPDF(Request $request)
    {
        $search = $request->get('search');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = PelatihanKaryawan::with(['karyawan', 'jabatan', 'pelatihan', 'penerbit', 'bidangPelatihan']);

        // Filter berdasarkan rentang tanggal jika ada
        if (!empty($startDate) && !empty($endDate)) {
            $query->whereBetween('tanggal_pelatihan', [$startDate, $endDate]);
        }

        // Filter berdasarkan pencarian jika ada
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('karyawan', function ($subQuery) use ($search) {
                    $subQuery->where('nama', 'like', "%$search%");
                })
                ->orWhereHas('jabatan', function ($subQuery) use ($search) {
                    $subQuery->where('nama_jabatan', 'like', "%$search%");
                })
                ->orWhereHas('pelatihan', function ($subQuery) use ($search) {
                    $subQuery->where('judul', 'like', "%$search%");
                })
                ->orWhereHas('bidangPelatihan', function ($subQuery) use ($search) {
                    $subQuery->where('bidang_pelatihan', 'like', "%$search%");
                })
                ->orWhereHas('penerbit', function ($subQuery) use ($search) {
                    $subQuery->where('penerbit', 'like', "%$search%");
                })
                ->orWhere('tanggal_pelatihan', 'like', "%$search%");
            });
        }

        $pelatihan_karyawans = $query->orderBy('id', 'desc')->get();

        // Load view untuk PDF dengan data yang telah difilter
        $pdf = Pdf::loadView('laporan_pelatihan.pdf', compact('pelatihan_karyawans', 'search', 'startDate', 'endDate'));

        // Download file PDF
        return $pdf->download('laporan_pelatihan_karyawan.pdf');
    }
}
