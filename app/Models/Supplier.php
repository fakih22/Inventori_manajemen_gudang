<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier';

    protected $fillable = [
        'nama_supplier',
        'alamat',
        'no_telepon',
        'email',
    ];

    /** Supplier 1..n Transaksi Masuk */
    public function transaksiMasuk()
    {
        return $this->hasMany(TransaksiMasuk::class, 'supplier_id');
    }
}
