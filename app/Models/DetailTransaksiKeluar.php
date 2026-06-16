<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksiKeluar extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi_keluar';

    public $timestamps = false;

    protected $fillable = [
        'transaksi_keluar_id',
        'barang_id',
        'jumlah',
        'harga',
    ];

    /** Detail n..1 Transaksi Keluar */
    public function transaksiKeluar()
    {
        return $this->belongsTo(TransaksiKeluar::class, 'transaksi_keluar_id');
    }

    /** Detail n..1 Barang */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
