<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiKeluar extends Model
{
    use HasFactory;

    protected $table = 'transaksi_keluar';

    protected $fillable = [
        'tanggal_keluar',
        'tujuan',
        'user_id',
        'status',
        'keterangan_batal',
    ];

    protected $casts = [
        'tanggal_keluar' => 'date',
    ];

    /** Transaksi Keluar n..1 User */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Transaksi Keluar 1..n Detail */
    public function detail()
    {
        return $this->hasMany(DetailTransaksiKeluar::class, 'transaksi_keluar_id');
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
