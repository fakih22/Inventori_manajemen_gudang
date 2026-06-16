<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'satuan',
        'harga_beli',
        'stok_minimum',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
    ];

    /** Barang n..1 Kategori */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /** Barang 1..n Stok */
    public function stok()
    {
        return $this->hasMany(Stok::class, 'barang_id');
    }

    /** Barang 1..n Detail Transaksi Masuk */
    public function detailTransaksiMasuk()
    {
        return $this->hasMany(DetailTransaksiMasuk::class, 'barang_id');
    }

    /** Barang 1..n Detail Transaksi Keluar */
    public function detailTransaksiKeluar()
    {
        return $this->hasMany(DetailTransaksiKeluar::class, 'barang_id');
    }

    /** Total stok di semua gudang */
    public function getTotalStokAttribute(): int
    {
        return $this->stok()->sum('stok_akhir');
    }

    /** Cek apakah stok mendekati minimum */
    public function getIsHampirHabisAttribute(): bool
    {
        return $this->total_stok <= $this->stok_minimum;
    }
}
