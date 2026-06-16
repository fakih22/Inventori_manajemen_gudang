<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel detail_transaksi_keluar - detail item per transaksi keluar
     * FK: transaksi_keluar_id → transaksi_keluar.id, barang_id → barang.id (cascade)
     * Data TIDAK dihapus saat transaksi dibatalkan (hanya status berubah)
     */
    public function up(): void
    {
        Schema::create('detail_transaksi_keluar', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaksi_keluar_id');
            $table->unsignedBigInteger('barang_id');
            $table->integer('jumlah');
            $table->decimal('harga', 15, 2)->default(0);

            $table->foreign('transaksi_keluar_id')
                  ->references('id')
                  ->on('transaksi_keluar')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('barang_id')
                  ->references('id')
                  ->on('barang')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi_keluar');
    }
};
