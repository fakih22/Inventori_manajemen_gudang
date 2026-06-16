<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_log';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'aktivitas',
        'waktu',
    ];

    protected $casts = [
        'waktu' => 'datetime',
    ];

    /** Audit Log n..1 User */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper: catat aktivitas baru
     */
    public static function catat(int $userId, string $aktivitas): self
    {
        return self::create([
            'user_id' => $userId,
            'aktivitas' => $aktivitas,
            'waktu' => now(),
        ]);
    }
}
