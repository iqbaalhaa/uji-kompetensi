<?php

namespace App\Services;

use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PerpindahanStatus
{
    /** status asal => [status tujuan => peran yang berhak] */
    public const ATURAN = [
        'diajukan' => ['diverifikasi' => 'admin', 'ditolak' => 'admin'],
        'diverifikasi' => ['disetujui' => 'admin'],
        'disetujui' => ['dikerjakan' => 'developer'],
        'dikerjakan' => ['selesai' => 'developer'],
    ];

    private const PESAN = [
        'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
        'alasan_penolakan.string' => 'Alasan penolakan harus berupa teks.',
        'alasan_penolakan.max' => 'Alasan penolakan maksimal 5000 karakter.',
        'prioritas.required' => 'Prioritas wajib dipilih saat menyetujui permintaan.',
        'prioritas.in' => 'Prioritas harus rendah, sedang, atau tinggi.',
        'developer_id.required' => 'Developer wajib dipilih saat menyetujui permintaan.',
        'developer_id.integer' => 'Developer tidak valid.',
        'developer_id.exists' => 'Pengguna yang dipilih bukan developer.',
        'catatan.required' => 'Catatan wajib diisi.',
        'catatan.string' => 'Catatan harus berupa teks.',
        'catatan.max' => 'Catatan maksimal 5000 karakter.',
    ];

    public function ubah(Permintaan $permintaan, User $user, string $ke, array $input = []): Permintaan
    {
        return DB::transaction(function () use ($permintaan, $user, $ke, $input) {
            $p = Permintaan::whereKey($permintaan->getKey())->lockForUpdate()->firstOrFail();
            $dari = $p->status;
            $peranBerhak = self::ATURAN[$dari][$ke] ?? null;

            if ($peranBerhak === null) {
                throw ValidationException::withMessages([
                    'status' => "Perpindahan status dari '{$dari}' ke '{$ke}' tidak diizinkan.",
                ]);
            }
            if ($user->peran !== $peranBerhak) {
                throw new AuthorizationException("Hanya {$peranBerhak} yang dapat mengubah status ke '{$ke}'.");
            }
            if ($peranBerhak === 'developer') {
                $this->pastikanDeveloperDitugaskan($p, $user);
            }

            $aturan = ['catatan' => [$ke === 'selesai' ? 'required' : 'nullable', 'string', 'max:5000']];
            if ($ke === 'ditolak') {
                $aturan['alasan_penolakan'] = ['required', 'string', 'max:5000'];
            }
            if ($ke === 'disetujui') {
                $aturan['prioritas'] = ['required', Rule::in(Permintaan::PRIORITAS)];
                $aturan['developer_id'] = ['required', 'integer', Rule::exists('users', 'id')->where('peran', 'developer')];
            }
            $data = Validator::make($input, $aturan, self::PESAN)->validate();

            $catatan = $data['catatan'] ?? null;
            if ($ke === 'ditolak') {
                $p->alasan_penolakan = $data['alasan_penolakan'];
                $catatan = $data['alasan_penolakan'];
            }
            if ($ke === 'disetujui') {
                $p->prioritas = $data['prioritas'];
                $p->developer_id = (int) $data['developer_id'];
            }

            $p->status = $ke;
            $p->save();

            RiwayatStatus::create([
                'permintaan_id' => $p->id,
                'status_dari' => $dari,
                'status_ke' => $ke,
                'user_id' => $user->id,
                'catatan' => $catatan,
                'waktu' => now(),
            ]);

            return $p;
        });
    }

    public function catatProgres(Permintaan $permintaan, User $user, string $catatan): Permintaan
    {
        return DB::transaction(function () use ($permintaan, $user, $catatan) {
            $p = Permintaan::whereKey($permintaan->getKey())->lockForUpdate()->firstOrFail();

            if ($user->peran !== 'developer') {
                throw new AuthorizationException('Hanya developer yang ditugaskan yang dapat mencatat progres.');
            }
            $this->pastikanDeveloperDitugaskan($p, $user);
            if ($p->status !== 'dikerjakan') {
                throw ValidationException::withMessages([
                    'catatan' => 'Progres hanya dapat dicatat saat permintaan berstatus dikerjakan.',
                ]);
            }
            $data = Validator::make(['catatan' => $catatan], ['catatan' => ['required', 'string', 'max:5000']], self::PESAN)->validate();

            RiwayatStatus::create([
                'permintaan_id' => $p->id,
                'status_dari' => 'dikerjakan',
                'status_ke' => 'dikerjakan',
                'user_id' => $user->id,
                'catatan' => $data['catatan'],
                'waktu' => now(),
            ]);
            $p->touch();

            return $p;
        });
    }

    private function pastikanDeveloperDitugaskan(Permintaan $p, User $user): void
    {
        if ((int) $p->developer_id !== (int) $user->id) {
            throw new AuthorizationException('Hanya developer yang ditugaskan yang dapat memproses permintaan ini.');
        }
    }
}
