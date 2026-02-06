<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sertifikat;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanSertifikatController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->get('perPage', 10);
    $search = $request->get('search');
    $startDate = $request->get('start_date');
    $endDate = $request->get('end_date');

    $query = Sertifikat::with(['karyawan']);

    if ($search) {
        $query->whereHas('karyawan', function ($q) use ($search) {
            $q->where('nama', 'like', "%$search%");
        })
        ->orWhere('nama_sertif', 'like', "%$search%")
        ->orWhere('unit_kerja', 'like', "%$search%")
        ->orWhere('status', 'like', "%$search%");
    }

    if ($startDate && $endDate) {
        $query->whereBetween('tanggal_sertifikat_berakhir', [$startDate, $endDate]);
    }

    $sertifikats = $query->orderBy('id', 'desc')->paginate($perPage);

    return view('laporan_sertifikat.index', compact('sertifikats', 'search', 'startDate', 'endDate'));
}


public function cetakPDF(Request $request)
{
    $search = $request->get('search');
    $startDate = $request->get('start_date');
    $endDate = $request->get('end_date');

    $query = Sertifikat::with(['karyawan']);

    if ($search) {
        $query->whereHas('karyawan', function ($q) use ($search) {
            $q->where('nama', 'like', "%$search%");
        })
        ->orWhere('nama_sertif', 'like', "%$search%")
        ->orWhere('unit_kerja', 'like', "%$search%")
        ->orWhere('status', 'like', "%$search%");
    }

    if ($startDate && $endDate) {
        $query->whereBetween('tanggal_sertifikat_berakhir', [$startDate, $endDate]);
    }

    $sertifikats = $query->get();

    $pdf = Pdf::loadView('laporan_sertifikat.pdf', compact('sertifikats', 'search', 'startDate', 'endDate'));

    return $pdf->download('laporan_sertifikat_karyawan.pdf');
}

}
