<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel laporan - menyimpan laporan yang dibuat oleh user
     * Mendukung CRUD laporan (harian, mingguan, bulanan, tahunan)
     * FK: dibuat_oleh → users.id (cascade)
     * Struktur siap untuk export Excel & PDF
     */
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_laporan', ['harian', 'mingguan', 'bulanan', 'tahunan']);
            $table->date('periode_awal');
            $table->date('periode_akhir');
            $table->integer('total_barang_masuk')->default(0);
            $table->integer('total_barang_keluar')->default(0);
            $table->unsignedBigInteger('dibuat_oleh');
            $table->timestamps();

            $table->foreign('dibuat_oleh')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            // Index untuk filter laporan berdasarkan jenis dan periode
            $table->index(['jenis_laporan', 'periode_awal', 'periode_akhir']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
