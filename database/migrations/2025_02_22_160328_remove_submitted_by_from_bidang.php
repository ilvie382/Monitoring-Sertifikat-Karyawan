<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('bidangs', function (Blueprint $table) {
            // Hapus foreign key
            $table->dropForeign(['submitted_by']);
            // Hapus kolom
            $table->dropColumn('submitted_by');
        });
    }

    public function down()
    {
        Schema::table('bidangs', function (Blueprint $table) {
            // Tambahkan kembali kolom jika rollback
            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->foreign('submitted_by')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
