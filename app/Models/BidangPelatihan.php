<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BidangPelatihan extends Model
{
    use HasFactory;
    protected $table = 'bidang_pelatihans';
    protected $fillable = ['bidang_pelatihan'];

    public function pelatihans()
    {
        return $this->hasMany(Pelatihan::class);
    }

    public function pelatihanKaryawans()
    {
        return $this->hasMany(PelatihanKaryawan::class);
    }

}

