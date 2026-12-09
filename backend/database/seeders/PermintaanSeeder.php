<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermintaanSeeder extends Seeder
{
    /** Jalur status dari pengajuan sampai status akhir, sesuai aturan transisi. */
    private const JALUR = [
        'diajukan' => ['diajukan'],
        'diverifikasi' => ['diajukan', 'diverifikasi'],
        'ditolak' => ['diajukan', 'ditolak'],
        'disetujui' => ['diajukan', 'diverifikasi', 'disetujui'],
        'dikerjakan' => ['diajukan', 'diverifikasi', 'disetujui', 'dikerjakan'],
        'selesai' => ['diajukan', 'diverifikasi', 'disetujui', 'dikerjakan', 'selesai'],
    ];

    private const CATATAN = [
        'diajukan' => 'Permintaan diajukan oleh operator perangkat daerah.',
        'diverifikasi' => 'Kelengkapan dokumen telah diverifikasi.',
        'ditolak' => 'Permintaan ditolak setelah ditelaah.',
        'disetujui' => 'Permintaan disetujui dan developer ditugaskan.',
        'dikerjakan' => 'Pengerjaan dimulai oleh developer.',
        'selesai' => 'Pengerjaan selesai dan siap digunakan.',
    ];

    public function run(): void
    {
        $user = DB::table('users')->get()->keyBy('username');
        $operator = [$user['operator.dinas'], $user['operator.kecamatan']];
        $developer = [$user['dev1']->id, $user['dev2']->id];
        $adminId = $user['admin']->id;

        $daftar = [
            ['diajukan', 'aplikasi_baru', 'Aplikasi Antrean Pelayanan Publik'],
            ['diajukan', 'pengembangan_fitur', 'Fitur Notifikasi Surat Masuk'],
            ['diajukan', 'perbaikan_bug', 'Perbaikan Login Sistem Kepegawaian'],
            ['diverifikasi', 'aplikasi_baru', 'Aplikasi Pendataan Aset Desa'],
            ['diverifikasi', 'pengembangan_fitur', 'Ekspor Laporan Bulanan ke Excel'],
            ['diverifikasi', 'perbaikan_bug', 'Perbaikan Tampilan Dasbor Mobile'],
            ['ditolak', 'aplikasi_baru', 'Aplikasi Media Sosial Internal'],
            ['ditolak', 'pengembangan_fitur', 'Integrasi Pembayaran Kripto'],
            ['disetujui', 'aplikasi_baru', 'Aplikasi Pengaduan Masyarakat'],
            ['disetujui', 'pengembangan_fitur', 'Fitur Tanda Tangan Elektronik'],
            ['disetujui', 'perbaikan_bug', 'Perbaikan Unggah Berkas Lampiran'],
            ['dikerjakan', 'aplikasi_baru', 'Aplikasi Monitoring Kegiatan'],
            ['dikerjakan', 'pengembangan_fitur', 'Fitur Pencarian Arsip Digital'],
            ['dikerjakan', 'perbaikan_bug', 'Perbaikan Perhitungan Rekap Absensi'],
            ['dikerjakan', 'pengembangan_fitur', 'Fitur Jadwal Rapat Daring'],
            ['selesai', 'aplikasi_baru', 'Aplikasi Informasi Layanan Kecamatan'],
            ['selesai', 'perbaikan_bug', 'Perbaikan Cetak Surat Keterangan'],
            ['selesai', 'pengembangan_fitur', 'Fitur Statistik Kunjungan Website'],
        ];

        $prioritas = ['rendah', 'sedang', 'tinggi'];
        $p = 0; // indeks untuk permintaan yang sudah disetujui ke atas

        foreach ($daftar as $i => [$status, $jenis, $judul]) {
            $pemohon = $operator[$i % 2];
            $jalur = self::JALUR[$status];
            $sudahDisetujui = in_array('disetujui', $jalur, true);
            $devId = $sudahDisetujui ? $developer[$p % 2] : null;

            // Diajukan mulai 1 November 2026, langkah berikutnya selang 1 hari.
            $waktu = Carbon::create(2026, 11, 1 + $i, 8 + $i % 6, 15);
            $waktuAkhir = $waktu->copy()->addDays(count($jalur) - 1)->addHours(count($jalur) - 1);

            $permintaanId = DB::table('permintaan')->insertGetId([
                'nomor' => sprintf('REQ-2026-%04d', $i + 1),
                'judul' => $judul,
                'jenis' => $jenis,
                'deskripsi' => "Permintaan fiktif: {$judul}. Diajukan untuk meningkatkan layanan perangkat daerah.",
                'target_tanggal' => $waktu->copy()->addMonths(2)->toDateString(),
                'prioritas' => $sudahDisetujui ? $prioritas[$p % 3] : null,
                'status' => $status,
                'alasan_penolakan' => $status === 'ditolak' ? 'Kebutuhan belum sesuai prioritas program dan anggaran tahun berjalan.' : null,
                'perangkat_daerah_id' => $pemohon->perangkat_daerah_id,
                'pemohon_id' => $pemohon->id,
                'developer_id' => $devId,
                'created_at' => $waktu,
                'updated_at' => $waktuAkhir,
            ]);

            $riwayat = [];
            $dari = null;
            foreach ($jalur as $langkah => $ke) {
                $riwayat[] = [
                    'permintaan_id' => $permintaanId,
                    'status_dari' => $dari,
                    'status_ke' => $ke,
                    'user_id' => match ($ke) {
                        'diajukan' => $pemohon->id,
                        'diverifikasi', 'ditolak', 'disetujui' => $adminId,
                        'dikerjakan', 'selesai' => $devId,
                    },
                    'catatan' => self::CATATAN[$ke],
                    'waktu' => $waktu->copy()->addDays($langkah)->addHours($langkah),
                ];
                $dari = $ke;
            }
            DB::table('riwayat_status')->insert($riwayat);

            if ($sudahDisetujui) {
                $p++;
            }
        }
    }
}
