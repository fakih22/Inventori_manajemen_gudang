<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    protected $fillable = [
        'jenis_laporan',
        'periode_awal',
        'periode_akhir',
        'total_barang_masuk',
        'total_barang_keluar',
        'dibuat_oleh',
    ];

    protected $casts = [
        'periode_awal' => 'date',
        'periode_akhir' => 'date',
    ];

    /** Laporan n..1 User (dibuat oleh) */
    public function pembuatLaporan()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    /** Scope: filter berdasarkan jenis */
    public function scopeJenis($query, string $jenis)
    {
        return $query->where('jenis_laporan', $jenis);
    }

    /** Scope: harian */
    public function scopeHarian($query)
    {
        return $query->where('jenis_laporan', 'harian');
    }

    /** Scope: mingguan */
    public function scopeMingguan($query)
    {
        return $query->where('jenis_laporan', 'mingguan');
    }

    /** Scope: bulanan */
    public function scopeBulanan($query)
    {
        return $query->where('jenis_laporan', 'bulanan');
    }

    /** Scope: tahunan */
    public function scopeTahunan($query)
    {
        return $query->where('jenis_laporan', 'tahunan');
    }

    /** Hitung selisih masuk - keluar */
    public function getSelisihAttribute(): int
    {
        return $this->total_barang_masuk - $this->total_barang_keluar;
    }
}
