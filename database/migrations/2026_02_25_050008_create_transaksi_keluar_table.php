<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel transaksi_keluar - mencatat transaksi barang keluar
     * FK: user_id → users.id (cascade)
     * Status: aktif | dibatalkan (untuk fitur cancel transaksi)
     * Relasi: transaksi_keluar 1..n detail_transaksi_keluar
     */
    public function up(): void
    {
        Schema::create('transaksi_keluar', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_keluar');
            $table->string('tujuan', 150);
            $table->unsignedBigInteger('user_id');
            $table->enum('status', ['aktif', 'dibatalkan'])->default('aktif');
            $table->text('keterangan_batal')->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            // Index untuk filter laporan berdasarkan tanggal & status
            $table->index(['tanggal_keluar', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_keluar');
    }
};
