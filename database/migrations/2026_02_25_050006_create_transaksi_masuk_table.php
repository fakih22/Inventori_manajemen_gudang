<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel transaksi_masuk - mencatat transaksi barang masuk dari supplier
     * FK: supplier_id → supplier.id, user_id → users.id (cascade)
     * Status: aktif | dibatalkan (untuk fitur cancel transaksi)
     * Relasi: transaksi_masuk 1..n detail_transaksi_masuk
     */
    public function up(): void
    {
        Schema::create('transaksi_masuk', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_masuk');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('status', ['aktif', 'dibatalkan'])->default('aktif');
            $table->text('keterangan_batal')->nullable();
            $table->timestamps();

            $table->foreign('supplier_id')
                  ->references('id')
                  ->on('supplier')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            // Index untuk filter laporan berdasarkan tanggal & status
            $table->index(['tanggal_masuk', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_masuk');
    }
};
