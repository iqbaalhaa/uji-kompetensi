<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PerangkatDaerahSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $data = [
            ['Diskominfo', 'DISKOMINFO', 'dinas'],
            ['Dinas Contoh A', 'DINAS-A', 'dinas'],
            ['Dinas Contoh B', 'DINAS-B', 'dinas'],
            ['Badan Contoh C', 'BADAN-C', 'badan'],
            ['Kecamatan Contoh B', 'KEC-B', 'kecamatan'],
            ['Kecamatan Contoh D', 'KEC-D', 'kecamatan'],
        ];

        DB::table('perangkat_daerah')->insert(array_map(fn ($d) => [
            'nama' => $d[0],
            'kode' => $d[1],
            'jenis' => $d[2],
            'created_at' => $now,
            'updated_at' => $now,
        ], $data));
    }
}
