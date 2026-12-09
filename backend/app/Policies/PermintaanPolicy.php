<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->peran, ['admin', 'developer', 'operator'], true);
    }

    public function view(User $user, Permintaan $permintaan): bool
    {
        return match ($user->peran) {
            'admin' => true,
            'developer' => (int) $permintaan->developer_id === (int) $user->id,
            'operator' => $user->perangkat_daerah_id !== null
                && (int) $permintaan->perangkat_daerah_id === (int) $user->perangkat_daerah_id,
            default => false,
        };
    }

    public function create(User $user): bool
    {
        return $user->peran === 'operator' && $user->perangkat_daerah_id !== null;
    }

    public function update(User $user, Permintaan $permintaan): bool
    {
        return $user->peran === 'operator'
            && (int) $permintaan->pemohon_id === (int) $user->id
            && $permintaan->status === 'diajukan';
    }

    public function delete(User $user, Permintaan $permintaan): bool
    {
        return $this->update($user, $permintaan);
    }

    public function ubahStatus(User $user, Permintaan $permintaan): bool
    {
        return match ($user->peran) {
            'admin' => true,
            'developer' => (int) $permintaan->developer_id === (int) $user->id,
            default => false,
        };
    }
}
