<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('village_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('kelurahan');
            $table->string('kecamatan');
            $table->string('kabupaten');
            $table->string('provinsi');
            $table->decimal('luas_wilayah', 10, 2); // dalam Ha
            $table->string('batas_utara');
            $table->string('batas_selatan');
            $table->string('batas_timur');
            $table->string('batas_barat');
            $table->integer('jarak_kecamatan'); // dalam KM
            $table->integer('jarak_kabupaten'); // dalam KM
            $table->integer('jarak_provinsi'); // dalam KM
            $table->integer('jarak_negara')->nullable(); // dalam KM
            $table->decimal('ketinggian_tanah', 8, 2)->nullable(); // dalam M
            $table->decimal('curah_hujan', 8, 2)->nullable(); // dalam MM/HM
            $table->decimal('suhu_rata_rata', 5, 2)->nullable(); // dalam Celsius
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('village_profiles');
    }
};
