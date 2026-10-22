<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\TripBudget;
use App\Models\Employee;
use App\Models\User;

class DocumentController extends Controller
{
    // 1. Halaman Galeri Dokumen
    public function index()
    {
        // Ambil daftar perjadin yang sudah disetujui (ACC) lengkap dengan pos anggarannya
        $approvedTrips = Trip::with('budgets')->whereIn('status', [
            'Disetujui Bendahara',
            'Berlangsung',
            'Menunggu Persetujuan Atasan',
            'Selesai'
        ])->orderBy('id', 'desc')->get();

        return view('templates.index', compact('approvedTrips'));
    }

    // 2. Cetak Surat Tugas Gabungan (Hanya memuat personil yang ditugaskan)
    public function printSuratTugas($id = null)
    {
        $trip = $id
            ? Trip::with('user')->findOrFail($id)
            : Trip::with('user')->latest()->first();

        $personilList = collect();
        if (!empty($trip->member_ids)) {
            $memberIds = is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true);
            if (!empty($memberIds)) {
                $personilList = Employee::whereIn('id', $memberIds)->get();
            }
        }

        // Data Kakanwil Lengkap
        $kakanwil = User::where('jabatan', 'like', '%Kepala Kantor Wilayah%')->first()
            ?? (object)[
                'name'     => 'Hendrik Pagiling',
                'gelar'    => 'S.H., M.H.',
                'nip'      => '197501011999031001',
                'golongan' => 'IV/d'
            ];

        return view('templates.print_st', compact('trip', 'personilList', 'kakanwil'));
    }

    // 3. Cetak SPD Depan (1 Pegawai 1 SPD Terpisah)
    public function printSpdDepan(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with('user')->findOrFail($id)
            : Trip::with('user')->latest()->first();

        $employeeId = $request->input('employee_id');
        $employee = null;

        if ($employeeId) {
            $employee = Employee::find($employeeId);
        } else {
            $memberIds = $trip->member_ids ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true)) : [];
            if (!empty($memberIds)) {
                $employee = Employee::find($memberIds[0]);
            }
        }

        $ppk = User::where('role', 'ppk')->first() ?? $trip->user;

        return view('templates.print_spd_depan', compact('trip', 'employee', 'ppk'));
    }

    // 4. Cetak SPD Visum / Belakang (1 Pegawai 1 Visum Terpisah)
    public function printVisum(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with('user')->findOrFail($id)
            : Trip::with('user')->latest()->first();

        $employeeId = $request->input('employee_id');
        $employee = null;

        if ($employeeId) {
            $employee = Employee::find($employeeId);
        } else {
            $memberIds = $trip->member_ids ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true)) : [];
            if (!empty($memberIds)) {
                $employee = Employee::find($memberIds[0]);
            }
        }

        $ppk = User::where('role', 'ppk')->first() ?? $trip->user;

        $kakanwil = User::where('jabatan', 'like', '%Kepala Kantor Wilayah%')->first()
            ?? (object)[
                'name'  => 'Hendrik Pagiling, S.H., M.H.',
                'nip'   => '197501011999031001'
            ];

        return view('templates.print_visum', compact('trip', 'employee', 'ppk', 'kakanwil'));
    }

    // 5. Cetak Kuitansi Pembayaran
    public function printKuitansi($id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user'])->findOrFail($id)
            : Trip::with(['budgets', 'user'])->latest()->first();

        return view('templates.print_kuitansi', compact('trip'));
    }

    // 6. Cetak Daftar Nominatif
    public function printNominatif($id = null)
    {
        $trip = $id
            ? Trip::with(['members.user', 'budgets', 'user'])->findOrFail($id)
            : Trip::with(['members.user', 'budgets', 'user'])->latest()->first();

        return view('templates.print_nominatif', compact('trip'));
    }

    // 7. Cetak SPTJM
    public function printSptjm($id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user'])->findOrFail($id)
            : Trip::with(['budgets', 'user'])->latest()->first();

        return view('templates.print_sptjm', compact('trip'));
    }

    // 8. Cetak Rincian Biaya & SPD Rampung (RAB Hasil Input Bendahara)
    public function printRincian($id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user'])->findOrFail($id)
            : Trip::with(['budgets', 'user'])->whereIn('status', ['Disetujui Bendahara', 'Berlangsung', 'Selesai'])->latest()->first();

        if (!$trip) {
            return redirect()->route('templates.index')->with('error', 'Belum ada perjalanan dinas yang disetujui untuk dicetak RAB-nya.');
        }

        $budgets = $trip->budgets;
        $totalBiaya = $budgets->sum('estimasi_biaya');

        $bendahara = User::where('role', 'bendahara')->first()
            ?? (object)['name' => 'Apriantor R.', 'gelar' => 'S.H.', 'nip' => '199304092012121001'];
        $ppk = User::where('role', 'ppk')->first()
            ?? (object)['name' => 'Abraham Haryanto', 'gelar' => 'S.H., M.H.', 'nip' => '198104052005011001'];

        $penerima = null;
        if (!empty($trip->member_ids)) {
            $memberIds = is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true);
            if (!empty($memberIds)) {
                $penerima = Employee::find($memberIds[0]);
            }
        }

        $terbilang = $this->terbilangRupiah($totalBiaya);

        return view('templates.print_rincian', compact('trip', 'budgets', 'totalBiaya', 'bendahara', 'ppk', 'penerima', 'terbilang'));
    }

    // 9. Form Input DPR
    public function createDpr($id)
    {
        $trip = Trip::with('user')->findOrFail($id);

        $expenses = TripBudget::where('trip_id', $trip->id)
            ->where('keterangan', 'like', '[DPR]%')
            ->get()
            ->map(function ($b) {
                return (object) [
                    'uraian'  => str_replace('[DPR] ', '', $b->keterangan),
                    'nominal' => $b->realisasi_biaya > 0 ? $b->realisasi_biaya : $b->estimasi_biaya,
                ];
            });

        return view('trips.create_dpr', compact('trip', 'expenses'));
    }

    // 10. Simpan DPR
    public function storeDpr(Request $request, $id)
    {
        $request->validate([
            'uraian'    => 'required|array',
            'uraian.*'  => 'required|string',
            'nominal'   => 'required|array',
            'nominal.*' => 'required|numeric|min:0',
        ]);

        $trip = Trip::findOrFail($id);

        TripBudget::where('trip_id', $trip->id)
            ->where('keterangan', 'like', '[DPR]%')
            ->delete();

        foreach ($request->uraian as $index => $itemUraian) {
            $jumlah = (float) $request->nominal[$index];
            if ($jumlah > 0) {
                TripBudget::create([
                    'trip_id'         => $trip->id,
                    'kategori'        => 'Lainnya',
                    'keterangan'      => '[DPR] ' . trim($itemUraian),
                    'estimasi_biaya'  => $jumlah,
                    'realisasi_biaya' => $jumlah,
                ]);
            }
        }

        return redirect()->route('templates.print.dpr', $trip->id)
            ->with('success', 'Daftar Pengeluaran Riil berhasil disimpan. Dokumen siap dicetak.');
    }

    // 11. Cetak Dokumen DPR
    public function printDpr(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with(['user', 'budgets'])->findOrFail($id)
            : Trip::with(['user', 'budgets'])->whereIn('status', ['Disetujui Bendahara', 'Berlangsung', 'Selesai'])->latest()->first();

        if (!$trip) {
            return redirect()->route('templates.index')->with('error', 'Belum ada perjalanan dinas yang disetujui.');
        }

        // 1. Ambil Pegawai Pelaksana (Yang Menandatangani Pernyataan di Sisi Kanan)
        $employeeId = $request->input('employee_id');
        $pelaksana = null;
        $memberIds = $trip->member_ids ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true)) : [];

        if ($employeeId) {
            $pelaksana = Employee::find($employeeId);
        } elseif (!empty($memberIds)) {
            $pelaksana = Employee::find($memberIds[0]);
        }

        // PPK Resmi (Abraham Haryanto)
        $ppk = User::where('role', 'ppk')->first() ?? $trip->user;

        // 2. Filter Pos Anggaran yang Dikeluarkan DPR-nya
        // Jika ada filter checkbox yang dikirimkan, gunakan filter tersebut. Jika pertama kali buka, default centang Uang Harian & Lainnya/Representasi
        $selectedPos = $request->input('pos', null);

        $posBudgets = [];
        $totalDpr = 0;

        foreach ($trip->budgets as $b) {
            $nominal = $b->estimasi_biaya;
            if ($nominal > 0) {
                $isChecked = false;
                if ($selectedPos !== null) {
                    $isChecked = in_array((string)$b->id, (array)$selectedPos);
                } else {
                    // Default pos tanpa kuitansi: Uang Harian & Lainnya
                    $isChecked = in_array(strtolower($b->kategori), ['uang harian', 'lainnya']);
                }

                if ($isChecked) {
                    $totalDpr += $nominal;
                }

                $posBudgets[] = (object) [
                    'id'         => $b->id,
                    'kategori'   => $b->kategori,
                    'keterangan' => $b->keterangan ?: $b->kategori,
                    'nominal'    => $nominal,
                    'is_checked' => $isChecked,
                ];
            }
        }

        // Terbilang
        $terbilang = $this->terbilangRupiah($totalDpr);

        return view('templates.print_dpr', compact('trip', 'posBudgets', 'totalDpr', 'pelaksana', 'ppk', 'terbilang'));
    }

    // 12. Cetak Laporan Kegiatan
    public function printLaporan($id = null)
    {
        $trip = $id
            ? Trip::with(['members.user', 'user'])->findOrFail($id)
            : Trip::with(['members.user', 'user'])->latest()->first();

        return view('templates.print_laporan', compact('trip'));
    }

    // 13. Form Persiapan Nota Dinas (Mengambil dari tabel Employee)
    public function createNotaDinas($id = null)
    {
        $trip = $id
            ? Trip::with(['members.user', 'user'])->findOrFail($id)
            : Trip::with(['members.user', 'user'])->latest()->first();

        $pegawai = Employee::orderBy('name', 'asc')->get();

        return view('templates.create_nota_dinas', compact('trip', 'pegawai'));
    }

    // 14. Cetak Dokumen Nota Dinas
    public function printNotaDinas(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with(['members.user', 'user'])->findOrFail($id)
            : Trip::with(['members.user', 'user'])->latest()->first();

        $nomorNota            = $request->input('nomor_nota', 'W.24-UM.01.01-');
        $tanggalNota          = $request->input('tanggal_nota', '');
        $kegiatan             = $request->input('kegiatan', '');
        $pejabatPenandatangan = $request->input('pejabat_penandatangan', '');
        $jabatanPengirim      = $request->input('jabatan_pengirim', '');
        $bidang               = $request->input('bidang', '');

        $selectedPersonil = [];
        if ($request->has('personil_ids') && is_array($request->personil_ids)) {
            $selectedEmployees = Employee::whereIn('id', $request->personil_ids)->get();
            foreach ($selectedEmployees as $emp) {
                $pangkatDisplay = $emp->pangkat ? $emp->pangkat : 'Penata';
                if ($emp->golongan) {
                    $pangkatDisplay .= ' (' . $emp->golongan . ')';
                }

                $selectedPersonil[] = (object)[
                    'name'    => $emp->name . ($emp->gelar ? ', ' . $emp->gelar : ''),
                    'nip'     => $emp->nip ?? '-',
                    'pangkat' => $pangkatDisplay,
                    'jabatan' => $emp->jabatan ?? '-',
                ];
            }
        }

        return view('templates.print_nota_dinas', compact(
            'trip',
            'nomorNota',
            'tanggalNota',
            'kegiatan',
            'selectedPersonil',
            'pejabatPenandatangan',
            'jabatanPengirim',
            'bidang'
        ));
    }

    // 15. Tambah Pegawai Cepat ke Master Employee
    public function storeEmployeeQuick(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'nip'      => 'required|string|max:30|unique:employees,nip',
            'jabatan'  => 'required|string|max:255',
            'golongan' => 'nullable|string|max:20',
            'pangkat'  => 'nullable|string|max:50',
        ]);

        Employee::create([
            'nip'        => $request->nip,
            'name'       => $request->name,
            'gelar'      => $request->gelar,
            'pangkat'    => $request->pangkat,
            'golongan'   => $request->golongan,
            'jabatan'    => $request->jabatan,
            'unit_kerja' => $request->unit_kerja ?? 'Kanwil Kementerian Hukum Sulteng',
        ]);

        return back()->with('success', 'Pegawai baru berhasil ditambahkan ke daftar personil.');
    }

    // Helper Konversi Terbilang Angka Rupiah Tunggal & Baku
    private function terbilangRupiah($angka)
    {
        $angka = abs((float)$angka);
        $baca = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
        $terbilang = "";

        if ($angka < 12) {
            $terbilang = " " . $baca[(int)$angka];
        } elseif ($angka < 20) {
            $terbilang = $this->terbilangRupiah($angka - 10) . " Belas";
        } elseif ($angka < 100) {
            $terbilang = $this->terbilangRupiah((int)($angka / 10)) . " Puluh" . $this->terbilangRupiah($angka % 10);
        } elseif ($angka < 200) {
            $terbilang = " Seratus" . $this->terbilangRupiah($angka - 100);
        } elseif ($angka < 1000) {
            $terbilang = $this->terbilangRupiah((int)($angka / 100)) . " Ratus" . $this->terbilangRupiah($angka % 100);
        } elseif ($angka < 2000) {
            $terbilang = " Seribu" . $this->terbilangRupiah($angka - 1000);
        } elseif ($angka < 1000000) {
            $terbilang = $this->terbilangRupiah((int)($angka / 1000)) . " Ribu" . $this->terbilangRupiah($angka % 1000);
        } elseif ($angka < 1000000000) {
            $terbilang = $this->terbilangRupiah((int)($angka / 1000000)) . " Juta" . $this->terbilangRupiah($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            $terbilang = $this->terbilangRupiah((int)($angka / 1000000000)) . " Miliar" . $this->terbilangRupiah(fmod($angka, 1000000000));
        }

        return trim(str_replace('  ', ' ', $terbilang)) . " Rupiah";
    }
}
