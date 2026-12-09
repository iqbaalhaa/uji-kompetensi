<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    public $timestamps = false;

    protected $fillable = [
        'permintaan_id',
        'status_dari',
        'status_ke',
        'user_id',
        'catatan',
        'waktu',
    ];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    /** Riwayat bersifat append-only: jejak audit tidak boleh diubah atau dihapus lewat model. */
    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Riwayat status tidak boleh diubah.'));
        static::deleting(fn () => throw new LogicException('Riwayat status tidak boleh dihapus.'));
    }

    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(Permintaan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
