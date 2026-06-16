<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    use HasFactory;

    protected $table = 'gudang';

    protected $fillable = [
        'nama_gudang',
        'lokasi',
    ];

    /** Gudang 1..n Stok */
    public function stok()
    {
        return $this->hasMany(Stok::class, 'gudang_id');
    }
}
