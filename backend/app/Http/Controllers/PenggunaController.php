<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Data master, hanya admin (middleware 'peran:admin' di route). */
class PenggunaController extends Controller
{
    public const PERAN = ['admin', 'developer', 'operator'];

    public function index(): View
    {
        return view('pengguna.index', ['daftar' => User::with('perangkatDaerah:id,nama')->orderBy('nama')->get()]);
    }

    public function create(): View
    {
        return view('pengguna.create', $this->pilihan());
    }

    public function store(Request $request): RedirectResponse
    {
        $user = User::create($this->validasi($request)); // password di-hash oleh cast model

        return redirect()->route('pengguna.index')->with('success', "Pengguna {$user->username} berhasil ditambahkan.");
    }

    public function edit(User $pengguna): View
    {
        return view('pengguna.edit', ['pengguna' => $pengguna] + $this->pilihan());
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $data = $this->validasi($request, $pengguna);

        if ($data['peran'] !== $pengguna->peran) {
            // Admin yang menurunkan perannya sendiri akan terkunci dari data master.
            if ($pengguna->is($request->user())) {
                throw ValidationException::withMessages(['peran' => 'Anda tidak dapat mengubah peran akun sendiri.']);
            }
            // Pekerjaan yang masih berjalan hanya bisa dilanjutkan oleh akun berperan developer.
            if (Permintaan::where('developer_id', $pengguna->id)->whereIn('status', ['disetujui', 'dikerjakan'])->exists()) {
                throw ValidationException::withMessages(['peran' => 'Pengguna ini masih menangani permintaan yang belum selesai.']);
            }
        }

        $gantiPassword = ! empty($data['password']);
        if (! $gantiPassword) {
            unset($data['password']);
        }
        $pengguna->update($data);
        if ($gantiPassword) {
            $pengguna->tokens()->delete(); // token aplikasi mobile ikut dicabut
        }

        return redirect()->route('pengguna.index')->with('success', "Pengguna {$pengguna->username} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        if (Permintaan::where('pemohon_id', $pengguna->id)->orWhere('developer_id', $pengguna->id)->exists()) {
            return back()->with('error', "{$pengguna->username} tidak dapat dihapus karena masih memiliki permintaan sebagai pemohon atau developer.");
        }
        // riwayat_status adalah jejak audit; FK-nya melarang pelakunya dihapus.
        if (RiwayatStatus::where('user_id', $pengguna->id)->exists()) {
            return back()->with('error', "{$pengguna->username} tidak dapat dihapus karena tercatat dalam riwayat status permintaan.");
        }

        $pengguna->tokens()->delete();
        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('success', "Pengguna {$pengguna->username} berhasil dihapus.");
    }

    private function pilihan(): array
    {
        return ['daftarPeran' => self::PERAN, 'daftarPd' => PerangkatDaerah::orderBy('nama')->get(['id', 'nama'])];
    }

    private function validasi(Request $request, ?User $pengguna = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9._]+$/', Rule::unique('users')->ignore($pengguna)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users')->ignore($pengguna)],
            // 72 = batas bcrypt.
            'password' => [$pengguna ? 'nullable' : 'required', 'string', 'min:8', 'max:72', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/'],
            'peran' => ['required', Rule::in(self::PERAN)],
            'perangkat_daerah_id' => ['nullable', 'required_if:peran,operator', 'integer', 'exists:perangkat_daerah,id'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 150 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 60 karakter.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, dan garis bawah.',
            'username.unique' => 'Username sudah dipakai.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'email.unique' => 'Email sudah dipakai.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.max' => 'Kata sandi maksimal 72 karakter.',
            'password.regex' => 'Kata sandi harus mengandung huruf besar, angka, dan simbol.',
            'peran.required' => 'Peran wajib dipilih.',
            'peran.in' => 'Peran tidak valid.',
            'perangkat_daerah_id.required_if' => 'Perangkat daerah wajib dipilih untuk operator.',
            'perangkat_daerah_id.exists' => 'Perangkat daerah tidak ditemukan.',
        ]);
    }
}
