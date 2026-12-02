<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\TripBudget;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    // 1. Menampilkan Daftar Ajuan Masuk ke Bendahara
    public function index()
    {
        $user = Auth::user();
        if (!in_array($user->role, ['bendahara', 'ppk', 'admin'])) {
            return redirect()->route('dashboard')->with('error', 'Akses khusus Bendahara Pengeluaran.');
        }

        $allTrips = Trip::with(['user', 'budgets', 'documents'])->orderBy('id', 'desc')->get();

        // Ajuan Belum Disetujui (Menunggu Penetapan RAB)
        $belumDisetujui = $allTrips->whereIn('status', [
            'Menunggu Verifikasi Bendahara',
            'Menunggu',
            'Draft'
        ]);

        // Ajuan Sudah Disetujui (Tetap tampil: Akan Datang, Berlangsung, atau Perlu SPJ)
        $sudahDisetujui = $allTrips->whereNotIn('status', [
            'Menunggu Verifikasi Bendahara',
            'Menunggu',
            'Draft'
        ]);

        return view('approvals.index', compact('belumDisetujui', 'sudahDisetujui'));
    }

    public function storeSpjPostTrip(Request $request, $id)
    {
        if (Auth::user()->role !== 'bendahara') {
            abort(403);
        }

        $request->validate([
            'file_rincian.*'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'file_sptjm.*'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'file_laporan.*'     => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'file_dokumentasi.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $trip = Trip::findOrFail($id);

        $uploadCategories = [
            'file_rincian'     => '[Rincian Biaya Riil]',
            'file_sptjm'       => '[SPTJM]',
            'file_laporan'     => '[Laporan Hasil Kegiatan]',
            'file_dokumentasi' => '[Dokumentasi Kegiatan]',
        ];

        foreach ($uploadCategories as $inputName => $prefixTitle) {
            if ($request->hasFile($inputName)) {
                $files = is_array($request->file($inputName)) ? $request->file($inputName) : [$request->file($inputName)];
                foreach ($files as $file) {
                    $path = $file->store('spj_documents', 'public');
                    \App\Models\TripDocument::create([
                        'trip_id'        => $trip->id,
                        'jenis_dokumen'  => 'Surat Tugas',
                        'nomor_dokumen'  => "{$prefixTitle} " . $file->getClientOriginalName(),
                        'file_path'      => $path,
                        'tanggal_terbit' => now()->toDateString(),
                    ]);
                }
            }
        }

        // Tandai status selesai penuh jika diminta
        if ($request->has('mark_as_completed')) {
            $trip->update(['status' => 'Selesai']);
        }

        return redirect()->route('approvals.show', $trip->id)
            ->with('success', 'Dokumen SPJ pasca-perjalanan dinas berhasil disimpan.');
    }

    // 2. Detail Pengajuan: Form Input RAB & Pemilihan Personil Terbitan Dokumen
    public function show($id)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['bendahara', 'ppk', 'admin'])) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki hak akses.');
        }

        $trip = Trip::with(['user', 'budgets', 'documents'])->findOrFail($id);

        // Ambil data personil dari tabel employees
        $allEmployees = Employee::orderBy('name', 'asc')->get();

        // Dekode personil yang sudah terdaftar pada trip jika ada
        $selectedMemberIds = $trip->member_ids ? json_decode($trip->member_ids, true) : [];
        if (empty($selectedMemberIds) && $trip->members) {
            $selectedMemberIds = $trip->members->pluck('user_id')->toArray();
        }

        return view('approvals.show', compact('trip', 'allEmployees', 'selectedMemberIds'));
    }

    // 3. Simpan RAB, Simpan Personil yang Ditugaskan & Terbitkan ST / SPD
    // 3. Simpan RAB, Simpan Personil yang Ditugaskan & Terbitkan ST / SPD
    public function storeRabAndApprove(Request $request, $id)
    {
        if (Auth::user()->role !== 'bendahara') {
            abort(403, 'Hanya Bendahara Pengeluaran yang berwenang menetapkan anggaran.');
        }

        $trip = Trip::findOrFail($id);
        $hari = (int) ($trip->jumlah_hari ?: 1);

        // Hitung nominal: jika diinput per hari, kalikan dengan durasi hari
        $hotelPerHari  = (float) ($request->hotel_per_hari ?? 0);
        $totalHotel    = $hotelPerHari > 0 ? ($hotelPerHari * $hari) : (float) ($request->budget_hotel ?? 0);

        $harianPerHari = (float) ($request->uang_harian_per_hari ?? 0);
        $totalHarian   = $harianPerHari > 0 ? ($harianPerHari * $hari) : (float) ($request->budget_uang_harian ?? 0);

        $totalTransport = (float) ($request->budget_transport ?? 0);
        $totalLainnya   = (float) ($request->budget_lainnya ?? 0);

        // Pastikan status valid agar tetap tampil di semua menu cetak dokumen
        if (in_array($trip->status, ['Menunggu Verifikasi Bendahara', 'Menunggu', 'Draft', null, ''])) {
            $trip->status = 'Disetujui Bendahara';
        }
        $trip->save();

        // Bersihkan suffix "(Rp ... x ... Hari)" lama agar tidak menumpuk saat diedit ulang
        $cleanDescHotel = preg_replace('/\s*\(Rp\s*[\d\.,]+\s*x\s*\d+\s*Hari\)/i', '', $request->desc_hotel ?: 'Hotel / Penginapan Tempat Tugas');
        $descHotel = trim($cleanDescHotel);
        if ($hotelPerHari > 0) {
            $descHotel .= " (Rp " . number_format($hotelPerHari, 0, ',', '.') . " x {$hari} Hari)";
        }

        $cleanDescHarian = preg_replace('/\s*\(Rp\s*[\d\.,]+\s*x\s*\d+\s*Hari\)/i', '', $request->desc_uang_harian ?: 'Uang saku dan konsumsi harian sesuai SBM');
        $descHarian = trim($cleanDescHarian);
        if ($harianPerHari > 0) {
            $descHarian .= " (Rp " . number_format($harianPerHari, 0, ',', '.') . " x {$hari} Hari)";
        }

        // Hapus pos RAB utama lama saja (jangan hapus item [DPR] jika sudah ada)
        TripBudget::where('trip_id', $trip->id)
            ->where(function ($q) {
                $q->whereNull('keterangan')
                  ->orWhere('keterangan', 'not like', '[DPR]%');
            })
            ->delete();

        $budgets = [
            [
                'kategori'   => 'Transportasi',
                'keterangan' => $request->desc_transport ?: 'BBM, Tol, dan Tiket Transport',
                'nominal'    => $totalTransport,
            ],
            [
                'kategori'   => 'Penginapan',
                'keterangan' => $descHotel,
                'nominal'    => $totalHotel,
            ],
            [
                'kategori'   => 'Uang Harian',
                'keterangan' => $descHarian,
                'nominal'    => $totalHarian,
            ],
            [
                'kategori'   => 'Lainnya',
                'keterangan' => $request->desc_lainnya ?: 'Biaya representasi / tak terduga',
                'nominal'    => $totalLainnya,
            ],
        ];

        foreach ($budgets as $b) {
            if ($b['nominal'] > 0) {
                TripBudget::create([
                    'trip_id'         => $trip->id,
                    'kategori'        => $b['kategori'],
                    'keterangan'      => $b['keterangan'],
                    'estimasi_biaya'  => $b['nominal'],
                    'realisasi_biaya' => $b['nominal'],
                ]);
            }
        }

        return redirect()->route('approvals.show', $trip->id)
            ->with('success', "RAB berhasil diperbarui ({$hari} hari) dan otomatis disesuaikan ke seluruh lampiran SPP.");
    }
    public function terbitkanSuratTugas(Request $request, $id)
    {
        if (!in_array(Auth::user()->role, ['ppk', 'admin'])) {
            abort(403, 'Hanya bagian Kepegawaian yang berwenang menerbitkan Surat Tugas.');
        }

        $trip = Trip::findOrFail($id);
        $tahun = date('Y');

        // Bisa input manual nomor ST, atau otomatis berurutan jika dikosongkan
        $nomorSt = trim((string) $request->input('nomor_surat'));
        if (empty($nomorSt)) {
            $urutSt = Trip::whereNotNull('nomor_surat')->whereYear('created_at', $tahun)->count() + 1;
            $nomorSt = "W.24-UM.01.01-" . str_pad($urutSt, 3, '0', STR_PAD_LEFT) . " TAHUN {$tahun}";
        }

        $trip->nomor_surat = $nomorSt;
        $trip->save();

        return redirect()->route('approvals.show', $trip->id)
            ->with('success', "Surat Tugas resmi berhasil diterbitkan dengan Nomor: {$nomorSt}");
    }
}
