<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $jumlah = Permintaan::terlihatOleh($user)
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $data = [
            'perStatus' => collect(Permintaan::STATUS)->mapWithKeys(fn ($s) => [$s => (int) ($jumlah[$s] ?? 0)]),
            'terbaru' => Permintaan::terlihatOleh($user)->latest('id')->limit(5)->get(),
        ];

        if ($user->peran === 'admin') {
            $data['perPerangkatDaerah'] = PerangkatDaerah::withCount('permintaan')
                ->orderByDesc('permintaan_count')->orderBy('nama')->get();

            // Baris tanpa prioritas (NULL) menjadi kunci ''.
            $hitung = Permintaan::selectRaw('prioritas, count(*) as jumlah')->groupBy('prioritas')->pluck('jumlah', 'prioritas');
            $data['perPrioritas'] = collect(Permintaan::PRIORITAS)
                ->mapWithKeys(fn ($p) => [ucfirst($p) => (int) ($hitung[$p] ?? 0)])
                ->put('Belum ditetapkan', (int) ($hitung[''] ?? 0));
        }

        return view('dashboard.index', $data);
    }
}
