<?php

namespace App\Http\Controllers;

use App\Models\Lampiran;
use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use App\Services\PerpindahanStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PermintaanController extends Controller
{
    /** Kolom yang boleh diisi operator; status, pemohon, dan perangkat daerah tidak pernah diambil dari input. */
    private const KOLOM_ISIAN = ['judul', 'jenis', 'deskripsi', 'target_tanggal'];

    public function __construct(private PerpindahanStatus $perpindahan)
    {
    }

    public function index(): View
    {
        Gate::authorize('viewAny', Permintaan::class);

        return view('permintaan.index', ['daftarStatus' => Permintaan::STATUS]);
    }

    public function data(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Permintaan::class);

        $filter = $request->validate(
            ['status' => ['nullable', Rule::in(Permintaan::STATUS)]],
            ['status.in' => 'Filter status tidak valid.'],
        );

        // shortcut: semua baris dikirim sekaligus tanpa paging server; tambah paging bila data mencapai ribuan.
        $data = Permintaan::terlihatOleh($request->user())
            ->with('perangkatDaerah:id,nama')
            ->when($filter['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->latest('id')
            ->get()
            ->map(fn (Permintaan $p) => [
                'nomor' => $p->nomor,
                'judul' => $p->judul,
                'perangkat_daerah' => $p->perangkatDaerah->nama,
                'prioritas' => $p->prioritas,
                'status' => $p->status,
                'url_detail' => route('permintaan.show', $p),
            ]);

        return response()->json(['data' => $data]);
    }

    public function create(): View
    {
        Gate::authorize('create', Permintaan::class);

        return view('permintaan.create', ['daftarJenis' => Permintaan::JENIS]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Permintaan::class);
        $data = $this->validasi($request);
        $user = $request->user();

        $permintaan = DB::transaction(function () use ($data, $user, $request) {
            $awalan = 'REQ-'.now()->year.'-';
            // Kunci baris bernomor tahun ini agar dua pengajuan bersamaan tidak mendapat nomor yang sama.
            $terakhir = Permintaan::where('nomor', 'like', $awalan.'%')->orderByDesc('nomor')->lockForUpdate()->value('nomor');
            $urut = $terakhir ? (int) substr($terakhir, strlen($awalan)) + 1 : 1;

            $permintaan = Permintaan::create([
                ...Arr::only($data, self::KOLOM_ISIAN),
                'nomor' => $awalan.str_pad((string) $urut, 4, '0', STR_PAD_LEFT),
                'status' => 'diajukan',
                'perangkat_daerah_id' => $user->perangkat_daerah_id,
                'pemohon_id' => $user->id,
            ]);

            RiwayatStatus::create([
                'permintaan_id' => $permintaan->id,
                'status_dari' => null,
                'status_ke' => 'diajukan',
                'user_id' => $user->id,
                'catatan' => 'Permintaan diajukan.',
                'waktu' => now(),
            ]);

            if ($request->hasFile('lampiran')) {
                $this->simpanLampiran($permintaan, $request->file('lampiran'));
            }

            return $permintaan;
        });

        return redirect()->route('permintaan.show', $permintaan)
            ->with('success', "Permintaan {$permintaan->nomor} berhasil diajukan.");
    }

    public function show(Request $request, Permintaan $permintaan): View
    {
        Gate::authorize('view', $permintaan);

        $permintaan->load(['perangkatDaerah', 'pemohon', 'developer', 'lampiran', 'riwayat.user']);
        $daftarDeveloper = $request->user()->peran === 'admin'
            ? User::where('peran', 'developer')->orderBy('nama')->get(['id', 'nama'])
            : collect();

        return view('permintaan.show', compact('permintaan', 'daftarDeveloper'));
    }

    public function edit(Permintaan $permintaan): View
    {
        Gate::authorize('update', $permintaan);

        return view('permintaan.edit', ['permintaan' => $permintaan, 'daftarJenis' => Permintaan::JENIS]);
    }

    public function update(Request $request, Permintaan $permintaan): RedirectResponse
    {
        Gate::authorize('update', $permintaan);
        $data = $this->validasi($request);

        $berkasLama = DB::transaction(function () use ($request, $permintaan, $data) {
            // Cek ulang dengan baris terkunci: admin bisa saja memverifikasi di antara cek awal dan penyimpanan.
            $p = Permintaan::whereKey($permintaan->id)->lockForUpdate()->firstOrFail();
            Gate::authorize('update', $p);

            $p->update(Arr::only($data, self::KOLOM_ISIAN));

            if (! $request->hasFile('lampiran')) {
                return [];
            }
            $lama = $p->lampiran()->get();
            $this->simpanLampiran($p, $request->file('lampiran'));
            Lampiran::whereKey($lama->modelKeys())->delete();

            return $lama->pluck('path')->all();
        });

        // Berkas lama dihapus setelah commit, supaya tidak hilang bila transaksi gagal.
        Storage::disk('local')->delete($berkasLama);

        return redirect()->route('permintaan.show', $permintaan)
            ->with('success', "Permintaan {$permintaan->nomor} berhasil diperbarui.");
    }

    public function destroy(Permintaan $permintaan): RedirectResponse
    {
        Gate::authorize('delete', $permintaan);

        DB::transaction(function () use ($permintaan) {
            $p = Permintaan::whereKey($permintaan->id)->lockForUpdate()->firstOrFail();
            Gate::authorize('delete', $p);
            $p->delete(); // riwayat_status dan lampiran ikut terhapus lewat FK cascade
        });

        Storage::disk('local')->deleteDirectory("lampiran/{$permintaan->id}");

        return redirect()->route('permintaan.index')
            ->with('success', "Permintaan {$permintaan->nomor} berhasil dihapus.");
    }

    public function ubahStatus(Request $request, Permintaan $permintaan): JsonResponse|RedirectResponse
    {
        Gate::authorize('ubahStatus', $permintaan);
        $request->validate(
            ['status' => ['required', Rule::in(Permintaan::STATUS)]],
            ['status.required' => 'Status tujuan wajib diisi.', 'status.in' => 'Status tujuan tidak valid.'],
        );

        $p = $this->perpindahan->ubah(
            $permintaan,
            $request->user(),
            $request->input('status'),
            $request->only(['alasan_penolakan', 'prioritas', 'developer_id', 'catatan']),
        );

        return $this->berhasil($request, "Status permintaan {$p->nomor} berhasil diubah menjadi '{$p->status}'.", ['status' => $p->status]);
    }

    public function catatProgres(Request $request, Permintaan $permintaan): JsonResponse|RedirectResponse
    {
        Gate::authorize('ubahStatus', $permintaan);
        $data = $request->validate(
            ['catatan' => ['required', 'string', 'max:5000']],
            ['catatan.required' => 'Catatan progres wajib diisi.', 'catatan.max' => 'Catatan maksimal 5000 karakter.'],
        );

        $p = $this->perpindahan->catatProgres($permintaan, $request->user(), $data['catatan']);

        return $this->berhasil($request, "Progres permintaan {$p->nomor} berhasil dicatat.");
    }

    public function unduh(Lampiran $lampiran): StreamedResponse
    {
        Gate::authorize('view', $lampiran->permintaan);
        abort_unless(Storage::disk('local')->exists($lampiran->path), 404, 'Berkas lampiran tidak ditemukan.');

        return Storage::disk('local')->download($lampiran->path, $lampiran->nama_file);
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'jenis' => ['required', Rule::in(Permintaan::JENIS)],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'target_tanggal' => ['nullable', 'date', 'after_or_equal:today'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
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
        ]);
    }

    /** Disimpan di disk 'local' (storage/app/private) dengan nama acak, tidak bisa diakses langsung dari web. */
    private function simpanLampiran(Permintaan $permintaan, UploadedFile $berkas): void
    {
        $path = $berkas->store("lampiran/{$permintaan->id}", 'local');

        $permintaan->lampiran()->create([
            'nama_file' => mb_substr($berkas->getClientOriginalName(), 0, 255),
            'path' => $path,
            'ukuran' => $berkas->getSize(),
            'tipe' => mb_substr((string) $berkas->getMimeType(), 0, 100),
        ]);
    }

    private function berhasil(Request $request, string $pesan, array $tambahan = []): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json(['pesan' => $pesan, ...$tambahan])
            : back()->with('success', $pesan);
    }
}
