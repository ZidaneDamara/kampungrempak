<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('demographics', function (Blueprint $table) {
            $table->id();
            $table->integer('penduduk_laki_laki');
            $table->integer('penduduk_perempuan');
            $table->integer('jumlah_penduduk');
            $table->integer('jumlah_kk');
            $table->integer('penduduk_miskin');
            $table->integer('jumlah_kk_miskin');
            $table->decimal('umr_kabupaten', 15, 2);
            $table->integer('wni_laki_laki');
            $table->integer('wni_perempuan');
            $table->integer('wna_laki_laki')->default(0);
            $table->integer('wna_perempuan')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('demographics');
    }
};
