<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PejabatUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::query()->delete();
        DB::statement('ALTER TABLE users AUTO_INCREMENT = 1;');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Akun Pejabat Pembuat Komitmen (PPK)
        User::create([
            'nip'        => '198104052005011001',
            'name'       => 'Abraham Haryanto',
            'gelar'      => 'S.H., M.H.',
            'email'      => 'ppk@kemenkum.go.id',
            'password'   => Hash::make('password123'),
            'role'       => 'ppk',
            'jabatan'    => 'Pejabat Pembuat Komitmen',
            'unit_kerja' => 'Kepegawaian',
            'golongan'   => 'IV/a',
        ]);

        // 2. Akun Bendahara Pengeluaran (Keuangan)
        User::create([
            'nip'        => '199304092012121001',
            'name'       => 'Apriantor R.',
            'gelar'      => 'S.H.',
            'email'      => 'bendahara@kemenkum.go.id',
            'password'   => Hash::make('password123'),
            'role'       => 'bendahara',
            'jabatan'    => 'Bendahara Pengeluaran',
            'unit_kerja' => 'Bagian Keuangan',
            'golongan'   => 'III/c',
        ]);
    }
}
