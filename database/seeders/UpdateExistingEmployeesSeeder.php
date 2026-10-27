<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class UpdateExistingEmployeesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seragamkan semua unit kerja dan divisi
        Employee::query()->update([
            'unit_kerja' => 'Kantor Wilayah Kementerian Hukum Sulawesi Tengah',
            'divisi'     => 'Pelayanan Hukum dan P3H',
        ]);

        // 2. Pemetaan detail masing-masing pegawai berdasarkan NIP eksisting
        $dataMap = [
            // Herry Kresnawan
            '197812222006041001' => [
                'bidang'    => 'Bidang Kekayaan Intelektual',
                'subbidang' => 'Subbidang Pelayanan Kekayaan Intelektual (KI)',
                'jabatan'   => 'Analis Hukum'
            ],
            // I Ketut Sebeldi
            '198701102006041001' => [
                'bidang'    => 'Bidang Kekayaan Intelektual',
                'subbidang' => 'Subbidang Pelayanan Kekayaan Intelektual (KI)',
                'jabatan'   => 'Analis Hukum'
            ],
            // Clarita Deviani Dadi
            '199801172024212002' => [
                'bidang'    => 'Bidang Kekayaan Intelektual',
                'subbidang' => 'Subbidang Pelayanan Kekayaan Intelektual (KI)',
                'jabatan'   => 'Analis Hukum'
            ],
            // Rita Sari Magdalena Pardosi
            '199401102025062014' => [
                'bidang'    => 'Bidang Kekayaan Intelektual',
                'subbidang' => 'Subbidang Pelayanan Kekayaan Intelektual (KI)',
                'jabatan'   => 'Analis Hukum'
            ],
            // Andi Pratama
            '198705152010011005' => [
                'bidang'    => 'Bidang Administrasi Hukum Umum',
                'subbidang' => 'Subbidang Pelayanan Administrasi Hukum Umum (AHU)',
                'jabatan'   => 'Analis Hukum'
            ],
            // Budi Pangestu
            '199204152015031002' => [
                'bidang'    => 'Bagian Umum',
                'subbidang' => 'Subbagian Pengelolaan Keuangan dan Barang Milik Negara (BMN)',
                'jabatan'   => 'Bendahara'
            ],
            // Abraham Haryanto (PPK)
            '198104052005011001' => [
                'bidang'    => 'Bagian Umum',
                'subbidang' => 'Subbagian Kepegawaian, Tata Usaha, dan Rumah Tangga',
                'jabatan'   => 'Kepala Subbagian / Kepala Subbidang (Kasubbag / Kasubbid)'
            ],
            // Apriantor R (Bendahara Pengeluaran)
            '199304092012121001' => [
                'bidang'    => 'Bagian Umum',
                'subbidang' => 'Subbagian Pengelolaan Keuangan dan Barang Milik Negara (BMN)',
                'jabatan'   => 'Bendahara'
            ],
            // Suwadi
            '19650403205011003' => [
                'bidang'    => 'Bagian Umum',
                'subbidang' => 'Subbagian Program, Humas, dan Hubungan Antar Lembaga',
                'jabatan'   => 'Pranata Humas'
            ],
            // Azmi
            '19830405030231250001' => [
                'bidang'    => 'Bagian Umum',
                'subbidang' => 'Subbagian Program, Humas, dan Hubungan Antar Lembaga',
                'jabatan'   => 'Pranata Komputer'
            ],
        ];

        foreach ($dataMap as $nip => $updateData) {
            Employee::where('nip', $nip)->update($updateData);
        }
    }
}
