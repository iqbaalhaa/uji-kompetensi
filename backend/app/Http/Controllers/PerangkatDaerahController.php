<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDaerah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Data master, hanya admin (middleware 'peran:admin' di route). */
class PerangkatDaerahController extends Controller
{
    public function index(): View
    {
        return view('perangkat-daerah.index', ['daftar' => PerangkatDaerah::orderBy('nama')->get()]);
    }

    public function create(): View
    {
        return view('perangkat-daerah.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $pd = PerangkatDaerah::create($this->validasi($request));

        return redirect()->route('perangkat-daerah.index')->with('success', "Perangkat daerah {$pd->nama} berhasil ditambahkan.");
    }

    public function edit(PerangkatDaerah $perangkatDaerah): View
    {
        return view('perangkat-daerah.edit', ['pd' => $perangkatDaerah]);
    }

    public function update(Request $request, PerangkatDaerah $perangkatDaerah): RedirectResponse
    {
        $perangkatDaerah->update($this->validasi($request, $perangkatDaerah));

        return redirect()->route('perangkat-daerah.index')->with('success', "Perangkat daerah {$perangkatDaerah->nama} berhasil diperbarui.");
    }

    public function destroy(PerangkatDaerah $perangkatDaerah): RedirectResponse
    {
        $pengguna = $perangkatDaerah->users()->count();
        $permintaan = $perangkatDaerah->permintaan()->count();
        if ($pengguna || $permintaan) {
            return back()->with('error', "{$perangkatDaerah->nama} tidak dapat dihapus karena masih dipakai oleh {$pengguna} pengguna dan {$permintaan} permintaan.");
        }

        $perangkatDaerah->delete();

        return redirect()->route('perangkat-daerah.index')->with('success', "Perangkat daerah {$perangkatDaerah->nama} berhasil dihapus.");
    }

    private function validasi(Request $request, ?PerangkatDaerah $pd = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kode' => ['required', 'string', 'max:30', Rule::unique('perangkat_daerah', 'kode')->ignore($pd)],
            'jenis' => ['required', Rule::in(PerangkatDaerah::JENIS)],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 150 karakter.',
            'kode.required' => 'Kode wajib diisi.',
            'kode.max' => 'Kode maksimal 30 karakter.',
            'kode.unique' => 'Kode sudah dipakai perangkat daerah lain.',
            'jenis.required' => 'Jenis wajib dipilih.',
            'jenis.in' => 'Jenis tidak valid.',
        ]);
    }
}
