<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Permintaan;
use App\Services\PengajuanPermintaan;
use App\Services\PerpindahanStatus;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PermintaanController extends Controller
{
    private const TIDAK_DITEMUKAN = 'Data permintaan tidak ditemukan.';

    public function index(Request $request): JsonResponse
    {
        $filter = $request->validate([
            'status' => ['nullable', Rule::in(Permintaan::STATUS)],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'between:1,100'],
        ], [
            'status.in' => 'Status tidak valid.',
            'page.integer' => 'Halaman harus berupa angka.',
            'page.min' => 'Halaman minimal 1.',
            'per_page.integer' => 'Jumlah per halaman harus berupa angka.',
            'per_page.between' => 'Jumlah per halaman harus antara 1 dan 100.',
        ]);

        $halaman = Permintaan::terlihatOleh($request->user())
            ->with('perangkatDaerah')
            ->when($filter['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('id')
            ->paginate((int) ($filter['per_page'] ?? 10), ['*'], 'page', (int) ($filter['page'] ?? 1));

        return ApiResponse::sukses(
            'Daftar permintaan.',
            array_map($this->ringkas(...), $halaman->items()),
            meta: ['page' => $halaman->currentPage(), 'per_page' => $halaman->perPage(), 'total' => $halaman->total()],
        );
    }

    public function show(string $id): JsonResponse
    {
        $permintaan = Permintaan::find($id);
        if (! $permintaan) {
            return ApiResponse::galat(self::TIDAK_DITEMUKAN, 404);
        }
        Gate::authorize('view', $permintaan);

        return ApiResponse::sukses('Detail permintaan.', $this->detail($permintaan));
    }

    public function store(Request $request, PengajuanPermintaan $pengajuan): JsonResponse
    {
        Gate::authorize('create', Permintaan::class);
        $data = $request->validate(PengajuanPermintaan::aturan(), PengajuanPermintaan::PESAN);

        $permintaan = $pengajuan->ajukan($request->user(), $data, $request->file('lampiran'));

        return ApiResponse::sukses("Permintaan {$permintaan->nomor} berhasil diajukan.", $this->detail($permintaan->refresh()), 201);
    }

    public function ubahStatus(Request $request, string $id, PerpindahanStatus $perpindahan): JsonResponse
    {
        $permintaan = Permintaan::find($id);
        if (! $permintaan) {
            return ApiResponse::galat(self::TIDAK_DITEMUKAN, 404);
        }
        Gate::authorize('ubahStatus', $permintaan);
        $request->validate(
            ['status' => ['required', Rule::in(Permintaan::STATUS)]],
            ['status.required' => 'Status tujuan wajib diisi.', 'status.in' => 'Status tujuan tidak valid.'],
        );

        $p = $perpindahan->ubah(
            $permintaan,
            $request->user(),
            $request->input('status'),
            $request->only(['alasan_penolakan', 'prioritas', 'developer_id', 'catatan']),
        );

        return ApiResponse::sukses("Status permintaan {$p->nomor} berhasil diubah menjadi '{$p->status}'.", $this->detail($p));
    }

    private function ringkas(Permintaan $p): array
    {
        return [
            'id' => $p->id,
            'nomor' => $p->nomor,
            'judul' => $p->judul,
            'jenis' => $p->jenis,
            'status' => $p->status,
            'prioritas' => $p->prioritas,
            'perangkat_daerah' => $p->perangkatDaerah->nama,
            'target_tanggal' => $p->target_tanggal?->format('Y-m-d'),
            'updated_at' => $this->waktu($p->updated_at),
        ];
    }

    private function detail(Permintaan $p): array
    {
        $p->load(['perangkatDaerah', 'pemohon', 'developer', 'lampiran', 'riwayat.user']);

        return [
            ...$this->ringkas($p),
            'deskripsi' => $p->deskripsi,
            'alasan_penolakan' => $p->alasan_penolakan,
            'pemohon' => $p->pemohon->only(['id', 'nama']),
            'developer' => $p->developer?->only(['id', 'nama']),
            'created_at' => $this->waktu($p->created_at),
            'lampiran' => $p->lampiran->map->only(['id', 'nama_file', 'ukuran', 'tipe'])->all(),
            'riwayat' => $p->riwayat->map(fn ($r) => [
                'id' => $r->id,
                'status_dari' => $r->status_dari,
                'status_ke' => $r->status_ke,
                'oleh' => $r->user->only(['id', 'nama', 'peran']),
                'catatan' => $r->catatan,
                'waktu' => $this->waktu($r->waktu),
            ])->all(),
        ];
    }

    /** ISO 8601 ber-offset +07:00, juga bila APP_TIMEZONE server bukan Asia/Jakarta. */
    private function waktu(?CarbonInterface $waktu): ?string
    {
        return $waktu?->copy()->setTimezone('Asia/Jakarta')->toIso8601String();
    }
}
