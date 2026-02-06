<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sertifikat extends Model
{
    use HasFactory;

    // Kolom yang dapat diisi secara mass-assignment
    protected $fillable = [
        'karyawan_id', 
        'nama_sertif', 
        'unit_kerja', 
        'status', 
        'tanggal_sertifikat_berakhir', 
        'file_path',
        'user_id',
    ];

    /**
     * Relasi ke model Karyawan.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
   // Sertifikat.php (Model)
public function karyawan()
{
    return $this->belongsTo(Karyawan::class);
}


    /**
     * Custom accessor untuk format tanggal sertifikat berakhir.
     * 
     * @return string
     */
    public function getFormattedTanggalSertifikatBerakhirAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal_sertifikat_berakhir)->format('d-m-Y');
    }
    protected $casts = [
        'tanggal_sertifikat_berakhir' => 'date', 
    ];

    public function getStatusFormattedAttribute()
{
    return ucfirst(str_replace('_', ' ', $this->status));
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
