<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->enum('tingkat', ['kecamatan', 'kabupaten', 'provinsi', 'nasional']);
            $table->string('nama_lomba');
            $table->string('prestasi'); // Juara 1, Juara 2, dst
            $table->year('tahun');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('achievements');
    }
};
