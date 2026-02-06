<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PelatihanKaryawan extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi secara mass-assignment
    protected $fillable = [
        'user_id',
        'karyawan_id',
        'pelatihan_id',
        'bidang_pelatihan_id',
        'penerbit_pelatihan_id',
        'tanggal_pelatihan',
        'nip',
        'jabatan_id'
    ];

    /**
     * Relasi ke model Karyawan.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id'); // Foreign key
    }

    /**
     * Relasi ke model Pelatihan.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pelatihan()
    {
        return $this->belongsTo(Pelatihan::class); // Foreign key
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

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

     public function user()
    {
        return $this->belongsTo(User::class);
    }

     
}
