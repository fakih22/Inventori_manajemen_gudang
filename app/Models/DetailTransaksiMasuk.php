<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksiMasuk extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi_masuk';

    public $timestamps = false;

    protected $fillable = [
        'transaksi_masuk_id',
        'barang_id',
        'jumlah',
        'harga',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    /** Detail n..1 Transaksi Masuk */
    public function transaksiMasuk()
    {
        return $this->belongsTo(TransaksiMasuk::class, 'transaksi_masuk_id');
    }

    /** Detail n..1 Barang */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    /** Hitung subtotal */
    public function getSubtotalAttribute(): float
    {
        return $this->jumlah * $this->harga;
    }
}
