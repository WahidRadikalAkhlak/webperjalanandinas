<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Trip;
use App\Models\TripDocument;
use App\Models\Employee;

class TripController extends Controller
{
    // Form Pengajuan Khusus Kepegawaian (PPK - 1 Langkah)
    public function create()
    {
        if (Auth::user()->role !== 'ppk') {
            return redirect()->route('dashboard')->with('error', 'Hanya Kepegawaian (PPK) yang dapat mengajukan perjadin.');
        }

        $pegawai = Employee::orderBy('name', 'asc')->get();

        return view('trips.create', compact('pegawai'));
    }

    // Simpan Pengajuan & Lampiran Nota Dinas (Langsung ke Bendahara)
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'ppk') {
            abort(403, 'Hanya Kepegawaian (PPK) yang dapat mengajukan perjalanan dinas.');
        }

        $request->validate([
            'bidang_tujuan'      => 'required|string',
            'maksud_tujuan'      => 'required|string',
            'tujuan_kota'        => 'required|string',
            'tanggal_berangkat'  => 'required|date',
            'tanggal_kembali'    => 'required|date|after_or_equal:tanggal_berangkat',
            'dokumen_nota_dinas' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'personil_ids'       => 'required|array|min:1',
        ], [
            'dokumen_nota_dinas.required' => 'Wajib melampirkan berkas dokumen Nota Dinas Permohonan.',
            'personil_ids.required'       => 'Wajib memilih minimal satu personil yang ditugaskan.',
        ]);

        $user = Auth::user();
        $tahun = date('Y');
        $nomorUrut = rand(100, 999);
        $nomorSurat = "W.24-UM.01.01-{$nomorUrut} TAHUN {$tahun}";

        $tgl1 = new \DateTime($request->tanggal_berangkat);
        $tgl2 = new \DateTime($request->tanggal_kembali);
        $jumlahHari = $tgl2->diff($tgl1)->days + 1;

        $pathNota = $request->file('dokumen_nota_dinas')->store('nota_dinas', 'public');

        $trip = Trip::create([
            'nomor_surat'       => $nomorSurat,
            'user_id'           => $user->id,
            'maksud_tujuan'     => $request->maksud_tujuan,
            'bidang_tujuan'     => $request->bidang_tujuan,
            'asal_kota'         => $request->asal_kota ?? 'Palu',
            'provinsi_tujuan'   => $request->provinsi_tujuan ?? 'Sulawesi Tengah',
            'tujuan_kota'       => $request->tujuan_kota,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'tanggal_kembali'   => $request->tanggal_kembali,
            'jumlah_hari'       => $jumlahHari,
            'moda_transportasi' => $request->moda_transportasi ?? 'Kendaraan dinas / operasional',
            'sumber_anggaran'   => 'DIPA Kanwil Kementerian Hukum Tahun ' . $tahun,
            'file_lampiran'     => json_encode([$pathNota]),
            'member_ids'        => json_encode($request->personil_ids), // SIMPAN PERSONIL PILIHAN PPK
            'status'            => 'Menunggu Verifikasi Bendahara',
        ]);

        TripDocument::create([
            'trip_id'        => $trip->id,
            'jenis_dokumen'  => 'Surat Tugas',
            'nomor_dokumen'  => '[Nota Dinas] ' . $request->file('dokumen_nota_dinas')->getClientOriginalName(),
            'file_path'      => $pathNota,
            'tanggal_terbit' => now()->toDateString(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', "Pengajuan Perjadin {$trip->nomor_surat} beserta Nota Dinas berhasil terkirim ke Bendahara Pengeluaran.");
    }

    // Detail Pengajuan Perjalanan Dinas
    public function show($id)
    {
        $user = Auth::user();

        // Hapus 'members.user' dari with()
        $trip = Trip::with(['user', 'budgets', 'documents'])->findOrFail($id);

        if ($trip->user_id !== $user->id && !in_array($user->role, ['bendahara', 'ppk', 'admin'])) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        // Ambil data personil yang ditugaskan berdasarkan member_ids
        $members = collect();
        if (!empty($trip->member_ids)) {
            $memberIds = is_array($trip->member_ids) ? $trip->member_ids : json_decode($trip->member_ids, true);
            if (!empty($memberIds)) {
                $members = \App\Models\Employee::whereIn('id', $memberIds)->get();
            }
        }

        $files = [];
        if ($trip->file_lampiran) {
            $decoded = json_decode($trip->file_lampiran, true);
            $files = is_array($decoded) ? $decoded : [$trip->file_lampiran];
        }

        return view('trips.show', compact('trip', 'files', 'members'));
    }

    public function uploadSpjForm($id)
    {
        $trip = Trip::with(['user', 'documents'])->findOrFail($id);
        return view('trips.upload_spj', compact('trip'));
    }

    // Simpan Berkas SPJ Pasca-Dinas
    public function storeSpj(Request $request, $id)
    {
        $request->validate([
            'file_visum'      => 'required',
            'file_visum.*'    => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
            'file_kuitansi.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'file_laporan.*'  => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ], [
            'file_visum.required'   => 'Wajib melampirkan scan Visum SPD.',
            'file_visum.*.mimes'    => 'Format Visum harus PDF, JPG, atau PNG.',
            'file_kuitansi.*.mimes' => 'Format Bukti Kuitansi harus PDF, JPG, atau PNG.',
            'file_laporan.*.mimes'  => 'Format Laporan harus PDF, Word (.docx), JPG, atau PNG.',
        ]);

        $trip = Trip::findOrFail($id);

        // 1. Simpan Berkas Visum
        if ($request->hasFile('file_visum')) {
            $files = is_array($request->file('file_visum')) ? $request->file('file_visum') : [$request->file('file_visum')];
            foreach ($files as $file) {
                $path = $file->store('spj_documents', 'public');
                TripDocument::create([
                    'trip_id'        => $trip->id,
                    'jenis_dokumen'  => 'Surat Tugas',
                    'nomor_dokumen'  => '[Visum Stempel] ' . $file->getClientOriginalName(),
                    'file_path'      => $path,
                    'tanggal_terbit' => now()->toDateString(),
                ]);
            }
        }

        // 2. Simpan Bukti Kuitansi / Tiket / Scan DPR
        if ($request->hasFile('file_kuitansi')) {
            $files = is_array($request->file('file_kuitansi')) ? $request->file('file_kuitansi') : [$request->file('file_kuitansi')];
            foreach ($files as $file) {
                $path = $file->store('spj_documents', 'public');
                TripDocument::create([
                    'trip_id'        => $trip->id,
                    'jenis_dokumen'  => 'Surat Tugas',
                    'nomor_dokumen'  => '[Kuitansi/DPR] ' . $file->getClientOriginalName(),
                    'file_path'      => $path,
                    'tanggal_terbit' => now()->toDateString(),
                ]);
            }
        }

        // 3. Simpan Laporan Tugas / Foto
        if ($request->hasFile('file_laporan')) {
            $files = is_array($request->file('file_laporan')) ? $request->file('file_laporan') : [$request->file('file_laporan')];
            foreach ($files as $file) {
                $path = $file->store('spj_documents', 'public');
                TripDocument::create([
                    'trip_id'        => $trip->id,
                    'jenis_dokumen'  => 'Surat Tugas',
                    'nomor_dokumen'  => '[Laporan Tugas] ' . $file->getClientOriginalName(),
                    'file_path'      => $path,
                    'tanggal_terbit' => now()->toDateString(),
                ]);
            }
        }

        // 4. Update status trip
        $trip->update([
            'status'         => 'Menunggu Persetujuan Atasan',
            'catatan_revisi' => null,
        ]);

        return redirect()->route('trips.show', $trip->id)
            ->with('success', 'Seluruh berkas SPJ berhasil dikirim! Status saat ini: Menunggu Persetujuan Atasan.');
    }
}
