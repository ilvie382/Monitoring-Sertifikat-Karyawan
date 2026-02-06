<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKaryawansTable extends Migration
{
    public function up()
    {
        Schema::create('karyawans', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('nama');
            $table->unsignedBigInteger('bidang_id');
            $table->unsignedBigInteger('jabatan_id');
            $table->unsignedBigInteger('pangkat_id');
            $table->timestamps();

            $table->foreign('bidang_id')->references('id')->on('bidangs')->onDelete('cascade');
            $table->foreign('jabatan_id')->references('id')->on('jabatans')->onDelete('cascade');
            $table->foreign('pangkat_id')->references('id')->on('pangkats')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('karyawans');
    }
}
