<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePelatihanKaryawansTable extends Migration
{
    public function up()
    {
        Schema::create('pelatihan_karyawans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('karyawan_id');
            $table->unsignedBigInteger('nip');
            $table->unsignedBigInteger('jabatan_id');
            $table->unsignedBigInteger('pelatihan_id');
            $table->unsignedBigInteger('bidang_pelatihan_id');
            $table->unsignedBigInteger('penerbit_pelatihan_id');
            $table->date('tanggal_pelatihan');
            $table->timestamps();
            
            $table->foreign('jabatan_id')->references('id')->on('jabatans')->onDelete('cascade');
            $table->foreign('karyawan_id')->references('id')->on('karyawans')->onDelete('cascade');
            $table->foreign('pelatihan_id')->references('id')->on('pelatihans')->onDelete('cascade');
            $table->foreign('bidang_pelatihan_id')
            ->references('id')->on('bidang_pelatihans')
            ->onDelete('cascade');
            $table->foreign('penerbit_pelatihan_id')
            ->references('id')->on('penerbit_pelatihans')
            ->onDelete('cascade');
        });
        
    }

    public function down()
    {
        Schema::dropIfExists('pelatihan_karyawans');
    }
}

