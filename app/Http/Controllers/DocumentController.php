<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\TripBudget;
use App\Models\Employee;
use App\Models\User;
use App\Models\TripDocument;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // Helper: Ambil pos RAB utama saja (mengecualikan item [DPR])
    private function getMainBudgets($trip)
    {
        return $trip->budgets->filter(function ($b) {
            return !str_starts_with((string) $b->keterangan, '[DPR]');
        });
    }

    // Helper: Ambil PPK sesuai pilihan pada Perjadin (fallback ke PPK default)
    private function getPpk($trip)
    {
        if (!empty($trip->ppk_id)) {
            $selectedPpk = User::find($trip->ppk_id);
            if ($selectedPpk) {
                return $selectedPpk;
            }
        }

        return User::where('role', 'ppk')->first()
            ?? (object)[
                'name'  => 'Abraham Haryanto',
                'gelar' => 'S.H., M.H.',
                'nip'   => '198104052005011001'
            ];
    }

    // 1. Halaman Galeri Dokumen
    public function index()
    {
        $approvedTrips = Trip::with('budgets')->whereIn('status', [
            'Disetujui Bendahara',
            'Berlangsung',
            'Menunggu Persetujuan Atasan',
            'Selesai'
        ])->orderBy('id', 'desc')->get();

        return view('templates.index', compact('approvedTrips'));
    }

    // 2. Cetak Surat Tugas Gabungan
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

        $kakanwil = User::where('jabatan', 'like', '%Kepala Kantor Wilayah%')->first()
            ?? (object)[
                'name'     => 'Hendrik Pagiling',
                'gelar'    => 'S.H., M.H.',
                'nip'      => '197501011999031001',
                'golongan' => 'IV/d'
            ];

        return view('templates.print_st', compact('trip', 'personilList', 'kakanwil'));
    }

    // 3. Cetak SPD Depan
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

        $ppk = $this->getPpk($trip);

        return view('templates.print_spd_depan', compact('trip', 'employee', 'ppk'));
    }

    // 4. Cetak SPD Visum / Belakang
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

        $ppk = $this->getPpk($trip);

        $kakanwil = User::where('jabatan', 'like', '%Kepala Kantor Wilayah%')->first()
            ?? (object)[
                'name'  => 'Hendrik Pagiling, S.H., M.H.',
                'nip'   => '197501011999031001'
            ];

        return view('templates.print_visum', compact('trip', 'employee', 'ppk', 'kakanwil'));
    }

    // 5. Cetak Kuitansi Pembayaran Lunas (Mendukung Pilih Perjadin, Personil Penerima & PPK)
    public function printKuitansi(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user'])->findOrFail($id)
            : Trip::with(['budgets', 'user'])->latest()->first();

        $memberIds = $trip->member_ids
            ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true))
            : [];

        $personilList = !empty($memberIds) ? Employee::whereIn('id', $memberIds)->get() : collect();

        $employeeId = $request->input('employee_id');
        $pelaksana = null;

        if ($employeeId) {
            $pelaksana = $personilList->firstWhere('id', $employeeId) ?? Employee::find($employeeId);
        } elseif ($personilList->isNotEmpty()) {
            $pelaksana = $personilList->first();
        }

        $nominal = $this->getMainBudgets($trip)->sum('estimasi_biaya');
        $terbilang = $this->terbilangRupiah($nominal);

        $bendahara = User::where('role', 'bendahara')->first()
            ?? (object)['name' => 'Apriantor R.', 'gelar' => 'S.H.', 'nip' => '199304092012121001'];

        // Daftar semua PPK dari Manajemen User untuk dropdown
        $ppkList = User::where('role', 'ppk')
            ->orWhere('jabatan', 'like', '%Pejabat Pembuat Komitmen%')
            ->orderBy('name', 'asc')
            ->get();

        // Jika ada pilihan ppk_id di URL, gunakan PPK tersebut; jika tidak, ambil dari trip
        if ($request->filled('ppk_id')) {
            $ppk = User::find($request->input('ppk_id')) ?? $this->getPpk($trip);
        } else {
            $ppk = $this->getPpk($trip);
        }

        return view('templates.print_kuitansi', compact(
            'trip',
            'nominal',
            'terbilang',
            'pelaksana',
            'personilList',
            'bendahara',
            'ppk',
            'ppkList'
        ));
    }

    // 6. Cetak Daftar Nominatif Perjadin
    public function printNominatif(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user'])->findOrFail($id)
            : Trip::with(['budgets', 'user'])->latest()->first();

        $memberIds = $trip->member_ids ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true)) : [];
        $personilList = !empty($memberIds) ? Employee::whereIn('id', $memberIds)->get() : collect();

        $mainBudgets     = $this->getMainBudgets($trip);
        $transportBudget = $mainBudgets->first(fn($b) => strtolower(trim($b->kategori)) === 'transportasi');
        $hotelBudget     = $mainBudgets->first(fn($b) => strtolower(trim($b->kategori)) === 'penginapan');
        $harianBudget    = $mainBudgets->first(fn($b) => in_array(strtolower(trim($b->kategori)), ['uang harian', 'uang_harian', 'harian']));
        $lainnyaBudget   = $mainBudgets->first(fn($b) => strtolower(trim($b->kategori)) === 'lainnya');

        $transport = $transportBudget->estimasi_biaya ?? 0;
        $hotel     = $hotelBudget->estimasi_biaya ?? 0;
        $harian    = $harianBudget->estimasi_biaya ?? 0;
        $lainnya   = $lainnyaBudget->estimasi_biaya ?? 0;
        $totalPerOrang = $transport + $hotel + $harian + $lainnya;

        $totalPersonil = count($personilList) > 0 ? count($personilList) : 1;
        $grandTotal = $totalPerOrang * $totalPersonil;

        $inputBank = $request->input('bank', []);
        $inputNamaRek = $request->input('nama_rekening', []);
        $inputNoRek = $request->input('no_rekening', []);

        $ppk = $this->getPpk($trip);
        $bendahara = User::where('role', 'bendahara')->first()
            ?? (object)['name' => 'Apriantor R.', 'gelar' => 'S.H.', 'nip' => '199304092012121001'];

        return view('templates.print_nominatif', compact(
            'trip',
            'personilList',
            'transport',
            'hotel',
            'harian',
            'lainnya',
            'totalPerOrang',
            'grandTotal',
            'inputBank',
            'inputNamaRek',
            'inputNoRek',
            'ppk',
            'bendahara'
        ));
    }

    // 7. Cetak SPTJM
    public function printSptjm(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user'])->findOrFail($id)
            : Trip::with(['budgets', 'user'])->latest()->first();

        $totalBiaya = $this->getMainBudgets($trip)->sum('estimasi_biaya');

        $angkaHari = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh"];
        $durasiHari = (int) ($trip->jumlah_hari ?: 1);
        $terbilangHari = $angkaHari[$durasiHari] ?? (string)$durasiHari;

        $memberIds = $trip->member_ids
            ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true))
            : [];

        $personilList = !empty($memberIds) ? Employee::whereIn('id', $memberIds)->get() : collect();

        $employeeId = $request->input('employee_id');
        $pelaksana = null;

        if ($employeeId && $employeeId !== 'all') {
            $pelaksana = $personilList->firstWhere('id', $employeeId) ?? Employee::find($employeeId);
        } elseif ($personilList->isNotEmpty()) {
            $pelaksana = $personilList->first();
        }

        return view('templates.print_sptjm', compact(
            'trip',
            'totalBiaya',
            'terbilangHari',
            'pelaksana',
            'personilList'
        ));
    }

    // 8. Cetak Rincian Biaya & SPD Rampung
    public function printRincian(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user'])->findOrFail($id)
            : Trip::with(['budgets', 'user'])->whereIn('status', ['Disetujui Bendahara', 'Berlangsung', 'Selesai'])->latest()->first();

        if (!$trip) {
            return redirect()->route('templates.index')->with('error', 'Belum ada perjalanan dinas.');
        }

        $budgets = $this->getMainBudgets($trip);
        $totalBiaya = $budgets->sum('estimasi_biaya');

        $bendahara = User::where('role', 'bendahara')->first()
            ?? (object)['name' => 'Apriantor R.', 'gelar' => 'S.H.', 'nip' => '199304092012121001'];
        $ppk = $this->getPpk($trip);

        $employeeId = $request->input('employee_id');
        $penerima = null;
        $memberIds = $trip->member_ids ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true)) : [];

        if ($employeeId) {
            $penerima = Employee::find($employeeId);
        } elseif (!empty($memberIds)) {
            $penerima = Employee::find($memberIds[0]);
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
            : Trip::with(['user', 'budgets'])->latest()->first();

        $employeeId = $request->input('employee_id');
        $pelaksana = null;
        $memberIds = $trip->member_ids ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true)) : [];

        if ($employeeId) {
            $pelaksana = Employee::find($employeeId);
        } elseif (!empty($memberIds)) {
            $pelaksana = Employee::find($memberIds[0]);
        }

        $ppk = $this->getPpk($trip);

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
                    $isChecked = in_array(strtolower($b->kategori), ['uang harian', 'lainnya'])
                        || str_starts_with((string) $b->keterangan, '[DPR]');
                }

                if ($isChecked) {
                    $totalDpr += $nominal;
                }

                $posBudgets[] = (object) [
                    'id'         => $b->id,
                    'kategori'   => $b->kategori,
                    'keterangan' => str_replace('[DPR] ', '', $b->keterangan ?: $b->kategori),
                    'nominal'    => $nominal,
                    'is_checked' => $isChecked,
                ];
            }
        }

        return view('templates.print_dpr', compact('trip', 'posBudgets', 'totalDpr', 'pelaksana', 'ppk'));
    }

    // 12. Cetak Laporan Hasil Pelaksanaan (Dukungan Input Manual Bab A-E & Unggah Foto)
    public function printLaporan(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user', 'documents'])->findOrFail($id)
            : Trip::with(['budgets', 'user', 'documents'])->latest()->first();

        $memberIds = $trip->member_ids ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true)) : [];
        $personilList = !empty($memberIds) ? Employee::whereIn('id', $memberIds)->get() : collect();

        $umum = $request->input('umum', 'Pelayanan publik yang prima merupakan amanat konstitusi yang wajib diselenggarakan oleh negara untuk memenuhi kebutuhan dasar dan hak sipil setiap warga negara. Dalam mewujudkan tata kelola kepemerintahan yang berintegritas dan profesional, Kantor Wilayah Kementerian Hukum Sulawesi Tengah senantiasa melaksanakan fungsi pembinaan, pengawasan, dan koordinasi teknis di seluruh wilayah kabupaten/kota se-Sulawesi Tengah.');

        $maksudTujuan = $request->input('maksud_tujuan', "1. Melaksanakan " . strtolower($trip->maksud_tujuan) . " pada unit kerja dan instansi terkait di " . $trip->tujuan_kota . ";\n2. Melakukan koordinasi teknis, sinkronisasi data, serta pengendalian substantif pelayanan hukum;\n3. Menghimpun inventarisasi permasalahan dan memberikan asistensi penyelesaian kendala di lapangan.");

        $dasarHukum = $request->input('dasar_hukum', "a. Peraturan Menteri Hukum Republik Indonesia Nomor 1 Tahun 2024 Tentang Organisasi dan Tata Kerja Kementerian Hukum;\nb. Peraturan Menteri Hukum Republik Indonesia Nomor 2 Tahun 2024 Tentang Organisasi dan Tata Kerja Kantor Wilayah Kementerian Hukum;\nc. Daftar Isian Pelaksanaan Anggaran (DIPA) Kantor Wilayah Kementerian Hukum Sulawesi Tengah TA " . date('Y') . ";\nd. Surat Tugas Kepala Kantor Wilayah Kementerian Hukum Sulawesi Tengah Nomor: " . $trip->nomor_surat . ".");

        $kegiatan = $request->input('kegiatan', "Kegiatan penugasan dilaksanakan di " . $trip->tujuan_kota . " selama " . $trip->jumlah_hari . " (" . $trip->jumlah_hari . ") hari kalender terhitung mulai tanggal " . (\Carbon\Carbon::parse($trip->tanggal_berangkat ?? now())->isoFormat('D MMMM Y')) . " sampai dengan " . (\Carbon\Carbon::parse($trip->tanggal_kembali ?? now())->isoFormat('D MMMM Y')) . ". Metode penugasan dilakukan melalui rapat koordinasi teknis, audiensi tatap muka, dan verifikasi lapangan.");

        $hasil = $request->input('hasil', "1. Telah terlaksananya koordinasi langsung dengan satuan kerja dan instansi daerah tujuan perihal pelaksanaan tugas teknis;\n2. Tercapainya sinkronisasi pemahaman regulasi perundang-undangan serta penyampaian target capaian kinerja;\n3. Teridentifikasinya data faktual lapangan serta tersusunnya rekomendasi tindak lanjut bagi pemenuhan data dukung satuan kerja.");

        $simpulan = $request->input('simpulan', 'Seluruh rangkaian pelaksanaan perjalanan dinas telah berlangsung dengan aman, tertib, dan lancar sesuai jadwal serta target kinerja yang telah ditetapkan dalam surat penugasan.');
        $saran = $request->input('saran', 'Diharapkan hasil koordinasi dan pembinaan teknis ini dapat terus ditindaklanjuti melalui komunikasi berkala serta pelaporan terpadu sistem informasi.');

        $penutup = $request->input('penutup', 'Demikian laporan hasil pelaksanaan tugas perjalanan dinas ini kami susun dan sampaikan dengan sebenarnya sebagai bentuk pertanggungjawaban kedinasan dan bahan perumusan kebijakan lebih lanjut.');

        // Simpan foto dokumentasi
        if ($request->hasFile('foto_baru')) {
            foreach ($request->file('foto_baru') as $foto) {
                $path = $foto->store('spj_documents', 'public');
                TripDocument::create([
                    'trip_id'        => $trip->id,
                    'jenis_dokumen'  => 'Lainnya',
                    'nomor_dokumen'  => '[Foto Laporan] ' . $foto->getClientOriginalName(),
                    'file_path'      => $path,
                    'tanggal_terbit' => now()->toDateString(),
                ]);
            }
            $trip->load('documents');
        }

        $fotoDocs = $trip->documents->filter(function($doc) {
            return str_contains(strtolower($doc->jenis_dokumen), 'dokumentasi')
                || str_contains(strtolower($doc->nomor_dokumen), 'foto')
                || preg_match('/\.(jpg|jpeg|png)$/i', $doc->file_path);
        });

        return view('templates.print_laporan', compact(
            'trip',
            'personilList',
            'fotoDocs',
            'umum',
            'maksudTujuan',
            'dasarHukum',
            'kegiatan',
            'hasil',
            'simpulan',
            'saran',
            'penutup'
        ));
    }

    // 13. Form Persiapan Nota Dinas
    public function createNotaDinas($id = null)
    {
        $trip = $id
            ? Trip::with('user')->findOrFail($id)
            : Trip::with('user')->latest()->first();

        $pegawai = Employee::orderBy('name', 'asc')->get();

        return view('templates.create_nota_dinas', compact('trip', 'pegawai'));
    }

    // 14. Cetak Dokumen Nota Dinas (Mendukung Rujukan Dinamis)
    public function printNotaDinas(Request $request, $id = null)
    {
        $trip = $id
            ? Trip::with('user')->findOrFail($id)
            : Trip::with('user')->latest()->first();

        $nomorNota            = $request->input('nomor_nota', 'W.24-UM.01.01-');
        $tanggalNota          = $request->input('tanggal_nota', '');
        $kegiatan             = $request->input('kegiatan', '');
        $pejabatPenandatangan = $request->input('pejabat_penandatangan', '');
        $jabatanPengirim      = $request->input('jabatan_pengirim', '');
        $bidang               = $request->input('bidang', '');
        $rujukan              = $request->input('rujukan', "a. Peraturan Menteri Hukum Republik Indonesia Nomor 1 Tahun 2024 Tentang Organisasi dan Tata Kerja Kementerian Hukum;\nb. Daftar Isian Pelaksanaan Anggaran (DIPA) Tahun Anggaran " . date('Y') . ".");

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
            'rujukan',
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
            'name'       => 'required|string|max:255',
            'nip'        => 'required|string|max:30|unique:employees,nip',
            'jabatan'    => 'required|string|max:255',
            'bidang'     => 'required|string|max:255',
            'subbidang'  => 'required|string|max:255',
            'golongan'   => 'nullable|string|max:20',
            'pangkat'    => 'nullable|string|max:50',
        ]);

        Employee::create([
            'nip'        => $request->nip,
            'name'       => $request->name,
            'gelar'      => $request->gelar,
            'pangkat'    => $request->pangkat,
            'golongan'   => $request->golongan,
            'jabatan'    => $request->jabatan,
            'unit_kerja' => 'Kantor Wilayah Kementerian Hukum Sulawesi Tengah',
            'divisi'     => 'Pelayanan Hukum dan P3H',
            'bidang'     => $request->bidang,
            'subbidang'  => $request->subbidang,
        ]);

        return back()->with('success', 'Pegawai baru berhasil ditambahkan ke pangkalan data Kanwil.');
    }

    // 16. Cetak SPP
    public function printSpp($id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user'])->findOrFail($id)
            : Trip::with(['budgets', 'user'])->latest()->first();

        $memberIds = $trip->member_ids ? (is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true)) : [];
        $personilList = !empty($memberIds) ? Employee::whereIn('id', $memberIds)->get() : collect();
        $totalPersonil = count($personilList) > 0 ? count($personilList) : 1;

        $biayaPerOrang = $this->getMainBudgets($trip)->sum('estimasi_biaya');
        $grandTotalTrip = $biayaPerOrang * $totalPersonil;

        $ppk = $this->getPpk($trip);

        return view('templates.print_spp', compact('trip', 'personilList', 'totalPersonil', 'biayaPerOrang', 'grandTotalTrip', 'ppk'));
    }

    // 17. Cetak Blanko Check List Pengajuan SPM
    public function printChecklistSpm()
    {
        return view('templates.print_checklist_spm');
    }

    // 18. Hapus Dokumen / Foto Dokumentasi
    public function deleteDocument($id)
    {
        $doc = TripDocument::findOrFail($id);

        if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
            Storage::disk('public')->delete($doc->file_path);
        }

        $doc->delete();

        return back()->with('success', 'Foto dokumentasi berhasil dihapus.');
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
