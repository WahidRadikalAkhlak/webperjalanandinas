<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PejabatUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // 1. Akun Administrator Sistem
            [
                'nip'        => '199001012015011001',
                'name'       => 'Administrator SIM-PERJADIN',
                'gelar'      => null,
                'email'      => 'admin@kemenkum.go.id',
                'password'   => Hash::make('password123'),
                'role'       => 'admin',
                'jabatan'    => 'Administrator Sistem',
                'unit_kerja' => 'Kantor Wilayah Kementerian Hukum Sulawesi Tengah',
                'golongan'   => 'III/c',
            ],
            // 2. Akun Pejabat Pembuat Komitmen (PPK)
            [
                'nip'        => '198104052005011001',
                'name'       => 'Abraham Haryanto',
                'gelar'      => 'S.H., M.H.',
                'email'      => 'ppk@kemenkum.go.id',
                'password'   => Hash::make('password123'),
                'role'       => 'ppk',
                'jabatan'    => 'Pejabat Pembuat Komitmen',
                'unit_kerja' => 'Kepegawaian',
                'golongan'   => 'IV/a',
            ],
            // 3. Akun Bendahara Pengeluaran (Keuangan)
            [
                'nip'        => '199304092012121001',
                'name'       => 'Apriantor R.',
                'gelar'      => 'S.H.',
                'email'      => 'bendahara@kemenkum.go.id',
                'password'   => Hash::make('password123'),
                'role'       => 'bendahara',
                'jabatan'    => 'Bendahara Pengeluaran',
                'unit_kerja' => 'Bagian Keuangan',
                'golongan'   => 'III/c',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['nip' => $user['nip']],
                $user
            );
        }
    }
}
