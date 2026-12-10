<?php

namespace App\Services;

use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Pembuatan permintaan baru (nomor, data, riwayat awal, lampiran), dipakai bersama oleh web dan API. */
class PengajuanPermintaan
{
    /** Kolom yang boleh diisi operator; status, pemohon, dan perangkat daerah tidak pernah diambil dari input. */
    public const KOLOM_ISIAN = ['judul', 'jenis', 'deskripsi', 'target_tanggal'];

    public const PESAN = [
        'judul.required' => 'Judul wajib diisi.',
        'judul.string' => 'Judul harus berupa teks.',
        'judul.max' => 'Judul maksimal 200 karakter.',
        'jenis.required' => 'Jenis permintaan wajib dipilih.',
        'jenis.in' => 'Jenis permintaan tidak valid.',
        'deskripsi.required' => 'Deskripsi wajib diisi.',
        'deskripsi.string' => 'Deskripsi harus berupa teks.',
        'deskripsi.max' => 'Deskripsi maksimal 5000 karakter.',
        'target_tanggal.date' => 'Target tanggal tidak valid.',
        'target_tanggal.after_or_equal' => 'Target tanggal tidak boleh sebelum hari ini.',
        'lampiran.file' => 'Lampiran harus berupa berkas.',
        'lampiran.uploaded' => 'Lampiran gagal diunggah. Pastikan ukurannya tidak melebihi 2 MB.',
        'lampiran.mimes' => 'Lampiran harus berformat PDF, JPG, JPEG, atau PNG.',
        'lampiran.max' => 'Ukuran lampiran maksimal 2 MB.',
    ];

    public static function aturan(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'jenis' => ['required', Rule::in(Permintaan::JENIS)],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'target_tanggal' => ['nullable', 'date', 'after_or_equal:today'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    /** $data harus sudah divalidasi dengan aturan(). */
    public function ajukan(User $pemohon, array $data, ?UploadedFile $lampiran = null): Permintaan
    {
        return DB::transaction(function () use ($pemohon, $data, $lampiran) {
            $awalan = 'REQ-'.now()->year.'-';
            // Kunci baris bernomor tahun ini agar dua pengajuan bersamaan tidak mendapat nomor yang sama.
            $terakhir = Permintaan::where('nomor', 'like', $awalan.'%')->orderByDesc('nomor')->lockForUpdate()->value('nomor');
            $urut = $terakhir ? (int) substr($terakhir, strlen($awalan)) + 1 : 1;

            $permintaan = Permintaan::create([
                ...Arr::only($data, self::KOLOM_ISIAN),
                'nomor' => $awalan.str_pad((string) $urut, 4, '0', STR_PAD_LEFT),
                'status' => 'diajukan',
                'perangkat_daerah_id' => $pemohon->perangkat_daerah_id,
                'pemohon_id' => $pemohon->id,
            ]);

            RiwayatStatus::create([
                'permintaan_id' => $permintaan->id,
                'status_dari' => null,
                'status_ke' => 'diajukan',
                'user_id' => $pemohon->id,
                'catatan' => 'Permintaan diajukan.',
                'waktu' => now(),
            ]);

            if ($lampiran) {
                $this->simpanLampiran($permintaan, $lampiran);
            }

            return $permintaan;
        });
    }

    /** Disimpan di disk 'local' (storage/app/private) dengan nama acak, tidak bisa diakses langsung dari web. */
    public function simpanLampiran(Permintaan $permintaan, UploadedFile $berkas): void
    {
        $path = $berkas->store("lampiran/{$permintaan->id}", 'local');

        $permintaan->lampiran()->create([
            'nama_file' => mb_substr($berkas->getClientOriginalName(), 0, 255),
            'path' => $path,
            'ukuran' => $berkas->getSize(),
            'tipe' => mb_substr((string) $berkas->getMimeType(), 0, 100),
        ]);
    }
}
