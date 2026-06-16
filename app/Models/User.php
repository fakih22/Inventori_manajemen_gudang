<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==================== RELASI ====================

    /** User 1..n Transaksi Masuk */
    public function transaksiMasuk()
    {
        return $this->hasMany(TransaksiMasuk::class, 'user_id');
    }

    /** User 1..n Transaksi Keluar */
    public function transaksiKeluar()
    {
        return $this->hasMany(TransaksiKeluar::class, 'user_id');
    }

    /** User 1..n Laporan */
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'dibuat_oleh');
    }

    /** User 1..n Audit Log */
    public function auditLog()
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }

    // ==================== HELPER ====================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }
}
