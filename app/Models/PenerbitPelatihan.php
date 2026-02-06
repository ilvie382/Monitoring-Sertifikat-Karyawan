<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerbitPelatihan extends Model
{
    use HasFactory;
    protected $table = 'penerbit_pelatihans';
    protected $fillable = ['penerbit'];
    public function pelatihans()
    {
        return $this->hasMany(Pelatihan::class);
    }

    public function pelatihanKaryawans()
    {
        return $this->hasMany(PelatihanKaryawan::class);
    }

}