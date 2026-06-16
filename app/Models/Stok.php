<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    use HasFactory;

    protected $table = 'stok';

    // Hanya updated_at, tidak ada created_at
    const CREATED_AT = null;

    protected $fillable = [
        'barang_id',
        'gudang_id',
        'stok_awal',
        'stok_akhir',
    ];

    /** Stok n..1 Barang */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    /** Stok n..1 Gudang */
    public function gudang()
    {
        return $this->belongsTo(Gudang::class, 'gudang_id');
    }
}
