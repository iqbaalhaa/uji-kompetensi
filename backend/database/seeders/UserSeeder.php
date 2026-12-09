<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $pd = DB::table('perangkat_daerah')->pluck('id', 'kode');

        $data = [
            ['Administrator', 'admin', 'Admin#2026', 'admin', 'DISKOMINFO'],
            ['Developer Satu', 'dev1', 'Dev#2026', 'developer', 'DISKOMINFO'],
            ['Developer Dua', 'dev2', 'Dev#2026', 'developer', 'DISKOMINFO'],
            ['Operator Dinas', 'operator.dinas', 'Operator#2026', 'operator', 'DINAS-A'],
            ['Operator Kecamatan', 'operator.kecamatan', 'Operator#2026', 'operator', 'KEC-B'],
        ];

        DB::table('users')->insert(array_map(fn ($u) => [
            'nama' => $u[0],
            'username' => $u[1],
            'email' => $u[1].'@contoh.test',
            'password' => Hash::make($u[2]),
            'peran' => $u[3],
            'perangkat_daerah_id' => $pd[$u[4]],
            'created_at' => $now,
            'updated_at' => $now,
        ], $data));
    }
}
