<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSertifikatsTable extends Migration
{
    public function up()
    {
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('karyawan_id'); // Foreign key to 'karyawans' table
            $table->string('nama_sertif'); // Sertifikat name
            $table->string('unit_kerja'); // Unit kerja
            $table->enum('status', ['aktif', 'tidak_aktif', 'brevet']); // Status with limited values
            $table->string('file_path')->nullable(); // File path (optional)
            $table->date('tanggal_sertifikat_berakhir')->nullable(); // End date of sertifikat
            $table->timestamps(); // Created_at and updated_at

            // Define the foreign key relationship
            $table->foreign('karyawan_id')
                  ->references('id')
                  ->on('karyawans')
                  ->onDelete('cascade'); // Cascade delete to remove related records
        });
    }

    public function down()
    {
        Schema::dropIfExists('sertifikats');
    }
}