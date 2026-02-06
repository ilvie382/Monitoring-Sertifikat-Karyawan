<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePelatihansTable extends Migration
{
    public function up()
    {
        Schema::create('pelatihans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->unsignedBigInteger('bidang_pelatihan_id')->default(1);  // default value
            $table->unsignedBigInteger('penerbit_pelatihan_id')->default(1);  // default value
            $table->string('jenis_pelatihan');
            $table->timestamps();

            // Menambahkan foreign key constraints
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
        Schema::dropIfExists('pelatihans');
    }
}
