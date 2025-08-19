<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori', ['kesehatan', 'pendidikan', 'peribadatan', 'olahraga', 'sosial', 'industri', 'pariwisata', 'perdagangan']);
            $table->string('nama_fasilitas');
            $table->integer('jumlah');
            $table->string('satuan')->default('unit');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('facilities');
    }
};
