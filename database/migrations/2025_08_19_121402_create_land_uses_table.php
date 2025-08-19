<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('land_uses', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori', ['status', 'pengalokasian', 'penggunaan']);
            $table->string('jenis_penggunaan');
            $table->decimal('luas', 10, 2); // dalam Ha
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('land_uses');
    }
};
