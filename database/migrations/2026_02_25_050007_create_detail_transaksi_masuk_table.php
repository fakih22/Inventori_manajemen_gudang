<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel detail_transaksi_masuk - detail item per transaksi masuk
     * FK: transaksi_masuk_id → transaksi_masuk.id, barang_id → barang.id (cascade)
     * Data TIDAK dihapus saat transaksi dibatalkan (hanya status berubah)
     */
    public function up(): void
    {
        Schema::create('detail_transaksi_masuk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaksi_masuk_id');
            $table->unsignedBigInteger('barang_id');
            $table->integer('jumlah');
            $table->decimal('harga', 15, 2);

            $table->foreign('transaksi_masuk_id')
                  ->references('id')
                  ->on('transaksi_masuk')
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
        Schema::dropIfExists('detail_transaksi_masuk');
    }
};
