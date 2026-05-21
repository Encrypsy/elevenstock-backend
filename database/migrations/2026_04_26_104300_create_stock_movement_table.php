<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movement', function (Blueprint $table) {
            $table->id('id_movement');
            $table->unsignedBigInteger('id_barang');
            $table->enum('tipe', ['IN', 'OUT', 'TRANSFER']);
            $table->integer('jumlah');
            $table->date('tanggal');
            $table->unsignedBigInteger('referensi_id')->nullable();

            $table->foreign('id_barang')->references('id_barang')->on('barang')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movement');
    }
};
