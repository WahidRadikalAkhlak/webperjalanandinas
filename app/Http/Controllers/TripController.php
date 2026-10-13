<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Trip;
use App\Models\TripMember;
use App\Models\TripBudget;
use App\Models\User;

class TripController extends Controller
{
    // LANGKAH 1: Form Isi Rincian Penugasan, Rombongan Tim, & Pos RAB
    public function create()
    {
        // Ambil daftar pegawai selain user yang sedang login untuk pilihan rombongan
        $pegawai = User::where('id', '!=', Auth::id())->orderBy('name', 'asc')->get();
        return view('trips.create', compact('pegawai'));
    }

    // SIMPAN LANGKAH 1 -> Arahkan otomatis ke Langkah 2
    public function store(Request $request)
    {
        $request->validate([
            'maksud_tujuan' => 'required',
            'tujuan_kota' => 'required',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        $user = Auth::user();
        $tahun = date('Y');
        $nomorUrut = rand(100, 999); // atau sesuaikan dengan urutan ID di database
        $nomorSurat = "W.24-UM.01.01-{$nomorUrut} TAHUN {$tahun}";
        // Hitung durasi hari
        $tgl1 = new \DateTime($request->tanggal_berangkat);
        $tgl2 = new \DateTime($request->tanggal_kembali);
        $jumlahHari = $tgl2->diff($tgl1)->days + 1;

        // 1. Simpan Data Pokok Trip
        // 1. Simpan Data Pokok Trip
        $trip = Trip::create([
            'nomor_surat' => $nomorSurat,
            'user_id' => $user->id,
            'maksud_tujuan' => $request->maksud_tujuan,
            'bidang_tujuan' => $request->bidang_tujuan,
            'asal_kota' => $request->asal_kota ?? 'Palu',
            'provinsi_tujuan' => $request->provinsi_tujuan ?? 'Sulawesi Tengah',
            'tujuan_kota' => $request->tujuan_kota,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah_hari' => $jumlahHari,
            'moda_transportasi' => $request->moda_transportasi ?? 'Kendaraan dinas / operasional',
            'sumber_anggaran' => 'DIPA Kanwil Tahun ' . date('Y'),
            'status' => 'Menunggu', // <-- Ganti 'Draft' menjadi 'Menunggu'
        ]);

        // 2. Simpan Pembuat Pengajuan sebagai Ketua Tim
        TripMember::create([
            'trip_id' => $trip->id,
            'user_id' => $user->id,
            'peran'   => 'Ketua', // Gunakan 'Ketua' (bukan 'Ketua Tim')
        ]);

        // 3. Simpan Rekan Rombongan yang Dipilih
        if ($request->has('members') && is_array($request->members)) {
            foreach ($request->members as $memberId) {
                TripMember::create([
                    'trip_id' => $trip->id,
                    'user_id' => $memberId,
                    'peran'   => 'Anggota', // Gunakan 'Anggota' (bukan 'Anggota Tim')
                ]);
            }
        }

        // 4. Simpan Komponen Estimasi RAB ke tabel trip_budgets
        $budgets = [
            [
                'kategori' => 'Transportasi',
                'keterangan' => $request->desc_transport ?? 'BBM, Tol, dan Tiket Transport',
                'estimasi' => (float) ($request->budget_transport ?? 0),
            ],
            [
                'kategori' => 'Penginapan',
                'keterangan' => $request->desc_hotel ?? 'Hotel / Penginapan Tempat Tugas',
                'estimasi' => (float) ($request->budget_hotel ?? 0),
            ],
            [
                'kategori' => 'Uang Harian',
                'keterangan' => $request->desc_uang_harian ?? 'Uang saku & konsumsi selama dinas',
                'estimasi' => (float) ($request->budget_uang_harian ?? 0),
            ],
            [
                'kategori' => 'Lainnya',
                'keterangan' => $request->desc_lainnya ?? 'Biaya representasi / tak terduga',
                'estimasi' => (float) ($request->budget_lainnya ?? 0),
            ],
        ];

        foreach ($budgets as $b) {
            if ($b['estimasi'] > 0) {
                TripBudget::create([
                    'trip_id' => $trip->id,
                    'kategori' => $b['kategori'],
                    'keterangan' => $b['keterangan'],
                    'estimasi_biaya' => $b['estimasi'],
                    'realisasi_biaya' => 0,
                ]);
            }
        }

        // Alihkan langsung ke Halaman Langkah 2
        return redirect()->route('trips.upload', $trip->id);
    }

    // LANGKAH 2: Tampilkan Halaman Template Pra-Jalan & Form Upload Berkas
    public function uploadStep($id)
    {
        $trip = Trip::with(['members.user', 'budgets', 'user'])->findOrFail($id);
        return view('trips.upload_docs', compact('trip'));
    }

    // SIMPAN LANGKAH 2: Simpan File Lampiran & Kirim Resmi ke Atasan
    // SIMPAN LANGKAH 2: Simpan Banyak Dokumen Sekaligus & Kirim Resmi ke Atasan
    // SIMPAN LANGKAH 2: Simpan Banyak Dokumen Sekaligus & Kirim Resmi ke Atasan
    public function storeUpload(Request $request, $id)
    {
        $request->validate([
            'dokumen_pendukung' => 'required|array',
            'dokumen_pendukung.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'dokumen_pendukung.required' => 'Wajib memilih minimal satu berkas dokumen.',
            'dokumen_pendukung.*.mimes' => 'Format file yang didukung hanya PDF, JPG, JPEG, dan PNG.',
            'dokumen_pendukung.*.max' => 'Ukuran setiap file maksimal 5MB.',
        ]);

        $trip = Trip::findOrFail($id);
        $filePaths = [];

        if ($request->hasFile('dokumen_pendukung')) {
            foreach ($request->file('dokumen_pendukung') as $file) {
                $originalName = $file->getClientOriginalName();
                $path = $file->store('dokumen_perjadin', 'public');
                $filePaths[] = $path;

                // Simpan ke tabel trip_documents sesuai skema database
                \App\Models\TripDocument::create([
                    'trip_id'        => $trip->id,
                    'jenis_dokumen'  => 'Surat Tugas', // Menggunakan opsi ENUM yang valid
                    'nomor_dokumen'  => $originalName,  // Menyimpan nama asli file sebagai referensi dokumen
                    'file_path'      => $path,
                    'tanggal_terbit' => now()->toDateString(),
                ]);
            }
        }

        // Simpan juga ringkasan seluruh path ke file_lampiran di tabel trips
        $trip->update([
            'file_lampiran' => json_encode($filePaths),
            'status'        => 'Menunggu', // Dikirim resmi ke Atasan
        ]);

        return redirect()->route('dashboard')->with('success', "Pengajuan Perjalanan Dinas {$trip->nomor_surat} beserta " . count($filePaths) . " berkas dokumen berhasil dikirim ke atasan penyetuju.");
    }

    // Tampilkan Detail Pengajuan untuk Pegawai
    public function show($id)
    {
        $user = Auth::user();

        // Ambil data trip beserta relasinya
        $trip = Trip::with(['user', 'budgets', 'members.user', 'documents'])->findOrFail($id);

        // Keamanan: Pegawai hanya bisa melihat pengajuan miliknya atau jika dia anggota tim
        $isMember = $trip->members->pluck('user_id')->contains($user->id);
        if ($trip->user_id !== $user->id && !$isMember && !in_array($user->role, ['atasan', 'admin', 'pimpinan'])) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        // Dekode file lampiran pendukung
        $files = [];
        if ($trip->file_lampiran) {
            $decoded = json_decode($trip->file_lampiran, true);
            $files = is_array($decoded) ? $decoded : [$trip->file_lampiran];
        }

        return view('trips.show', compact('trip', 'files'));
    }
}
