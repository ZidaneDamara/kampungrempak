<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('village_finances', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->decimal('sisa_anggaran_tahun_lalu', 15, 2)->default(0);
            $table->decimal('penerimaan_rutin', 15, 2)->default(0);
            $table->decimal('pengeluaran_rutin', 15, 2)->default(0);
            $table->decimal('penerimaan_pembangunan', 15, 2)->default(0);
            $table->decimal('pengeluaran_pembangunan', 15, 2)->default(0);
            $table->decimal('pendapatan_asli_desa', 15, 2)->default(0);
            $table->decimal('bantuan_pusat', 15, 2)->default(0);
            $table->decimal('bantuan_provinsi', 15, 2)->default(0);
            $table->decimal('bantuan_kabupaten', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('village_finances');
    }
};
