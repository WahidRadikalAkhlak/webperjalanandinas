<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nip'        => '197812222006041001',
                'name'       => 'Herry Kresnawan',
                'gelar'      => null,
                'golongan'   => 'III/d',
                'pangkat'    => 'Penata Tk.I',
                'jabatan'    => 'Analis Kekayaan Intelektual Ahli Muda',
                'unit_kerja' => 'Divisi Pelayanan Hukum',
            ],
            [
                'nip'        => '198701102006041001',
                'name'       => 'I Ketut Sebeldi',
                'gelar'      => 'S.E',
                'golongan'   => 'III/d',
                'pangkat'    => 'Penata Tk.I',
                'jabatan'    => 'Analis Kekayaan Intelektual Ahli Pertama',
                'unit_kerja' => 'Divisi Pelayanan Hukum',
            ],
            [
                'nip'        => '199801172024212002',
                'name'       => 'Clarita Deviani Dadi',
                'gelar'      => null,
                'golongan'   => 'IX',
                'pangkat'    => 'Penata Pertama',
                'jabatan'    => 'Analis Kekayaan Intelektual Ahli Pertama',
                'unit_kerja' => 'Divisi Pelayanan Hukum',
            ],
            [
                'nip'        => '199401102025062014',
                'name'       => 'Rita Sari Magdalena Pardosi',
                'gelar'      => null,
                'golongan'   => 'III/a',
                'pangkat'    => 'Penata Muda',
                'jabatan'    => 'Analis Kekayaan Intelektual Ahli Pertama',
                'unit_kerja' => 'Divisi Pelayanan Hukum',
            ],
            [
                'nip'        => '198705152010011005',
                'name'       => 'Andi Pratama',
                'gelar'      => 'S.H.',
                'golongan'   => 'III/b',
                'pangkat'    => 'Penata Muda Tk.I',
                'jabatan'    => 'Analis Kebijakan Pertama',
                'unit_kerja' => 'Divisi P3H',
            ],
            [
                'nip'        => '199204152015031002',
                'name'       => 'Budi Pangestu',
                'gelar'      => 'S.H.',
                'golongan'   => 'III/b',
                'pangkat'    => 'Penata Muda Tk.I',
                'jabatan'    => 'Penyusun Laporan Keuangan',
                'unit_kerja' => 'Bagian Keuangan',
            ],
            [
                'nip'        => '198104052005011001',
                'name'       => 'Abraham Haryanto',
                'gelar'      => 'S.H., M.H.',
                'golongan'   => 'IV/a',
                'pangkat'    => 'Pembina',
                'jabatan'    => 'Pejabat Pembuat Komitmen',
                'unit_kerja' => 'Kepegawaian',
            ],
            [
                'nip'        => '199304092012121001',
                'name'       => 'Apriantor R.',
                'gelar'      => 'S.H.',
                'golongan'   => 'III/c',
                'pangkat'    => 'Penata',
                'jabatan'    => 'Bendahara Pengeluaran',
                'unit_kerja' => 'Bagian Keuangan',
            ],
            [
                'nip'        => '19650403205011003',
                'name'       => 'Suwadi',
                'gelar'      => null,
                'golongan'   => 'III/c',
                'pangkat'    => 'Penata',
                'jabatan'    => 'Pranata Humas',
                'unit_kerja' => 'Bagian Umum',
            ],
            [
                'nip'        => '19830405030231250001',
                'name'       => 'Azmi',
                'gelar'      => null,
                'golongan'   => 'III/a',
                'pangkat'    => 'Penata Muda',
                'jabatan'    => 'Pranata Komputer',
                'unit_kerja' => 'Bagian Umum',
            ],
        ];

        foreach ($data as $item) {
            Employee::updateOrCreate(
                ['nip' => $item['nip']],
                $item
            );
        }
    }
}
