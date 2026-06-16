<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel stok - menyimpan data stok barang per gudang
     * FK: barang_id → barang.id, gudang_id → gudang.id (cascade)
     * Unique constraint: satu barang hanya boleh 1 record per gudang
     */
    public function up(): void
    {
        Schema::create('stok', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_id');
            $table->unsignedBigInteger('gudang_id');
            $table->integer('stok_awal')->default(0);
            $table->integer('stok_akhir')->default(0);
            $table->timestamp('updated_at')->nullable();

            $table->foreign('barang_id')
                  ->references('id')
                  ->on('barang')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('gudang_id')
                  ->references('id')
                  ->on('gudang')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            // Satu barang hanya 1 record stok per gudang
            $table->unique(['barang_id', 'gudang_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok');
    }
};
