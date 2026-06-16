<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiMasuk extends Model
{
    use HasFactory;

    protected $table = 'transaksi_masuk';

    protected $fillable = [
        'tanggal_masuk',
        'supplier_id',
        'user_id',
        'status',
        'keterangan_batal',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    /** Transaksi Masuk n..1 Supplier */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /** Transaksi Masuk n..1 User */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Transaksi Masuk 1..n Detail */
    public function detail()
    {
        return $this->hasMany(DetailTransaksiMasuk::class, 'transaksi_masuk_id');
    }

    /** Scope: hanya transaksi aktif */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /** Scope: hanya transaksi dibatalkan */
    public function scopeDibatalkan($query)
    {
        return $query->where('status', 'dibatalkan');
    }

    /** Cek apakah transaksi masih aktif */
    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
