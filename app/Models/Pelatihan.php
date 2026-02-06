<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    use HasFactory;
    protected $fillable = [
        'judul',
        'bidang_pelatihan_id',
        'penerbit_pelatihan_id',
        'jenis_pelatihan',
    ];

    // Relasi ke BidangPelatihan
    public function bidangPelatihan()
    {
        return $this->belongsTo(BidangPelatihan::class, 'bidang_pelatihan_id');
    }

    // Relasi ke PenerbitPelatihan
    public function penerbit()
    {
        return $this->belongsTo(PenerbitPelatihan::class, 'penerbit_pelatihan_id');
    }
    public function PelatihanKaryawan()
    {
        return $this->belongsTo(PelatihanKaryawan::class);
    }
}
