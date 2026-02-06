<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $fillable = ['nip', 'nama', 'bidang_id', 'jabatan_id', 'pangkat_id','user_id'];

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function pangkat()
    {
        return $this->belongsTo(Pangkat::class);
    }

    
    public function PelatihanKaryawan()
    {
        return $this->belongsTo(PelatihanKaryawan::class);
    }

    public function sertifikats()
{
    return $this->hasMany(Sertifikat::class, 'karyawan_id');
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
