<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;

    protected $fillable = ['nama_bidang'];
    public function pelatihans()
    {
        return $this->hasMany(Pelatihan::class);
    }
}
