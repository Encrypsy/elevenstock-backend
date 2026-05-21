<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang_keluar', function (Blueprint $table) {
            $table->id('id_keluar');
            $table->date('tanggal');
            $table->enum('jenis_keluar', ['PENJUALAN', 'RUSAK', 'TRANSFER', 'LAINNYA'])->default('LAINNYA');
            $table->unsignedBigInteger('id_user');

            $table->foreign('id_user')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_keluar');
    }
};
