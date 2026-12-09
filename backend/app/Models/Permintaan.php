<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permintaan extends Model
{
    protected $table = 'permintaan';

    public const STATUS = ['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'];

    public const JENIS = ['aplikasi_baru', 'pengembangan_fitur', 'perbaikan_bug'];

    public const PRIORITAS = ['rendah', 'sedang', 'tinggi'];

    protected $fillable = [
        'nomor',
        'judul',
        'jenis',
        'deskripsi',
        'target_tanggal',
        'prioritas',
        'status',
        'alasan_penolakan',
        'perangkat_daerah_id',
        'pemohon_id',
        'developer_id',
    ];

    protected function casts(): array
    {
        return [
            'target_tanggal' => 'date',
        ];
    }

    public function perangkatDaerah(): BelongsTo
    {
        return $this->belongsTo(PerangkatDaerah::class);
    }

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemohon_id');
    }

    public function developer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'developer_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->orderBy('waktu')->orderBy('id');
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(Lampiran::class);
    }

    /** Batasi data sesuai peran: admin semua, developer yang ditugaskan, operator satu perangkat daerah. */
    public function scopeTerlihatOleh(Builder $query, User $user): Builder
    {
        return match (true) {
            $user->peran === 'admin' => $query,
            $user->peran === 'developer' => $query->where('developer_id', $user->id),
            // where(kolom, null) akan menjadi IS NULL, jadi operator tanpa perangkat daerah ditolak eksplisit.
            $user->peran === 'operator' && $user->perangkat_daerah_id !== null => $query->where('perangkat_daerah_id', $user->perangkat_daerah_id),
            default => $query->whereRaw('1 = 0'),
        };
    }
}
