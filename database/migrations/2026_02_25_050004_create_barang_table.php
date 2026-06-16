<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel barang - menyimpan data master barang
     * FK: kategori_id → kategori.id (cascade)
     * Relasi: barang 1..n stok, barang 1..n detail_transaksi_masuk, barang 1..n detail_transaksi_keluar
     */
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_barang', 150);
            $table->unsignedBigInteger('kategori_id');
            $table->string('satuan', 50);
            $table->decimal('harga_beli', 15, 2);
            $table->integer('stok_minimum');
            $table->timestamps();

            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategori')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
