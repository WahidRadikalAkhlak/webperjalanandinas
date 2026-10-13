<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\TripMember;
use App\Models\TripBudget;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    // Halaman Galeri Dokumen Terbagi (Sebelum & Setelah Perjalanan)
    public function index()
    {
        $user = Auth::user();
        // Ambil trip terkini pengguna sebagai data sampel pratinjau cetak
        $latestTrip = Trip::with(['members.user', 'budgets', 'user'])->latest()->first();

        return view('templates.index', compact('latestTrip'));
    }

    // 1. Cetak Surat Tugas (ST) + Lampiran
    // 1. Cetak Surat Tugas (ST) + Lampiran
    public function printSuratTugas($id = null)
    {
        $trip = $id
            ? Trip::with(['members.user', 'user'])->findOrFail($id)
            : Trip::with(['members.user', 'user'])->latest()->first();

        // Ambil data Kepala Kantor Wilayah dari database (berdasarkan jabatan Kakanwil atau ID 2)
        $kakanwil = \App\Models\User::where('jabatan', 'like', '%Kepala Kantor Wilayah%')
            ->orWhere('id', 2)
            ->first();

        return view('templates.print_st', compact('trip', 'kakanwil'));
    }

    // 2. Cetak SPD (Lembar Depan 10 Butir)
    public function printSpdDepan($id = null)
    {
        $trip = $id ? Trip::with(['members.user', 'user'])->findOrFail($id) : Trip::with(['members.user', 'user'])->latest()->first();
        return view('templates.print_spd_depan', compact('trip'));
    }

    // 3. Cetak Visum SPD (Lembar Belakang)
    public function printVisum($id = null)
    {
        $trip = $id ? Trip::with('user')->findOrFail($id) : Trip::with('user')->latest()->first();
        return view('templates.print_visum', compact('trip'));
    }

    // 4. Cetak Kuitansi Pembayaran
    public function printKuitansi($id = null)
    {
        $trip = $id ? Trip::with(['budgets', 'user'])->findOrFail($id) : Trip::with(['budgets', 'user'])->latest()->first();
        return view('templates.print_kuitansi', compact('trip'));
    }

    // 5. Cetak Daftar Nominatif
    public function printNominatif($id = null)
    {
        $trip = $id ? Trip::with(['members.user', 'budgets', 'user'])->findOrFail($id) : Trip::with(['members.user', 'budgets', 'user'])->latest()->first();
        return view('templates.print_nominatif', compact('trip'));
    }

    // 6. Cetak SPTJM
    public function printSptjm($id = null)
    {
        $trip = $id ? Trip::with(['budgets', 'user'])->findOrFail($id) : Trip::with(['budgets', 'user'])->latest()->first();
        return view('templates.print_sptjm', compact('trip'));
    }
    // Cetak Rincian Biaya & SPD Rampung
    public function printRincian($id = null)
    {
        $trip = $id
            ? Trip::with(['budgets', 'user', 'members.user'])->findOrFail($id)
            : Trip::with(['budgets', 'user', 'members.user'])->latest()->first();

        // Hitung total realisasi (jika ada) atau total estimasi diajukan
        $totalBiaya = $trip->budgets->sum(function($b) {
            return ($b->realisasi_biaya && $b->realisasi_biaya > 0) ? $b->realisasi_biaya : $b->estimasi_biaya;
        });

        $terbilang = $this->terbilangRupiah($totalBiaya);

        return view('templates.print_rincian', compact('trip', 'totalBiaya', 'terbilang'));
    }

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
            $terbilang = $this->terbilangRupiah($angka / 10) . " Puluh" . $this->terbilangRupiah($angka % 10);
        } elseif ($angka < 200) {
            $terbilang = " Seratus" . $this->terbilangRupiah($angka - 100);
        } elseif ($angka < 1000) {
            $terbilang = $this->terbilangRupiah($angka / 100) . " Ratus" . $this->terbilangRupiah($angka % 100);
        } elseif ($angka < 2000) {
            $terbilang = " Seribu" . $this->terbilangRupiah($angka - 1000);
        } elseif ($angka < 1000000) {
            $terbilang = $this->terbilangRupiah($angka / 1000) . " Ribu" . $this->terbilangRupiah($angka % 1000);
        } elseif ($angka < 1000000000) {
            $terbilang = $this->terbilangRupiah($angka / 1000000) . " Juta" . $this->terbilangRupiah($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            $terbilang = $this->terbilangRupiah($angka / 1000000000) . " Miliar" . $this->terbilangRupiah(fmod($angka, 1000000000));
        }

        return trim($terbilang) . " Rupiah";
    }

    // Cetak Daftar Pengeluaran Riil (DPR)
    public function createDpr($id)
    {
        $trip = Trip::with(['expenses', 'user'])->findOrFail($id);
        return view('trips.create_dpr', compact('trip'));
    }

    // Simpan Baris Pengeluaran Riil
    public function storeDpr(Request $request, $id)
    {
        $request->validate([
            'uraian' => 'required|array',
            'uraian.*' => 'required|string',
            'nominal' => 'required|array',
            'nominal.*' => 'required|numeric|min:0',
        ]);

        $trip = Trip::findOrFail($id);

        // Hapus input DPR lama jika ada revisi/pengisian ulang
        TripExpense::where('trip_id', $trip->id)->delete();

        foreach ($request->uraian as $index => $itemUraian) {
            $jumlah = (float) $request->nominal[$index];
            if ($jumlah > 0) {
                TripExpense::create([
                    'trip_id' => $trip->id,
                    'uraian' => $itemUraian,
                    'nominal' => $jumlah,
                    'keterangan' => $request->keterangan[$index] ?? null,
                ]);
            }
        }

        return redirect()->route('templates.print.dpr', $trip->id)->with('success', 'Daftar Pengeluaran Riil berhasil disimpan. Dokumen siap dicetak.');
    }

    // Cetak Dokumen DPR
    public function printDpr($id = null)
    {
        $trip = $id
            ? Trip::with(['user', 'expenses'])->findOrFail($id)
            : Trip::with(['user', 'expenses'])->latest()->first();

        return view('templates.print_dpr', compact('trip'));
    }

    // Cetak Laporan Kegiatan
    public function printLaporan($id = null)
    {
        $trip = $id ? Trip::with(['members.user', 'user'])->findOrFail($id) : Trip::with(['members.user', 'user'])->latest()->first();
        return view('templates.print_laporan', compact('trip'));
    }
}
