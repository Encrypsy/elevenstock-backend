<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_barang_keluar', function (Blueprint $table) {
            $table->id('id_detail_keluar');
            $table->unsignedBigInteger('id_keluar');
            $table->unsignedBigInteger('id_barang');
            $table->integer('jumlah');
            $table->string('keterangan')->nullable();

            $table->foreign('id_keluar')->references('id_keluar')->on('barang_keluar')->cascadeOnDelete();
            $table->foreign('id_barang')->references('id_barang')->on('barang')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_barang_keluar');
    }
};
