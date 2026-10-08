<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Trip;
use App\Models\TripMember;

class TripController extends Controller
{
    // Daftar semua riwayat perjalanan dinas
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'atasan' || $user->role === 'admin') {
            $trips = Trip::orderBy('id', 'desc')->get();
        } else {
            $trips = Trip::where('user_id', $user->id)
                ->orWhereHas('members', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->orderBy('id', 'desc')
                ->get();
        }

        return view('trips.index', compact('trips'));
    }

    // Tampilkan formulir pengajuan baru
    public function create()
    {
        return view('trips.create');
    }

    // Simpan pengajuan baru ke database yang sama
    public function store(Request $request)
    {
        $request->validate([
            'maksud_tujuan' => 'required',
            'tujuan_kota' => 'required',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        $user = Auth::user();
        $nomorSurat = 'PD-' . date('Y') . '-' . rand(100, 999);

        // Hitung durasi hari
        $tgl1 = new \DateTime($request->tanggal_berangkat);
        $tgl2 = new \DateTime($request->tanggal_kembali);
        $jumlahHari = $tgl2->diff($tgl1)->days + 1;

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
            'status' => 'Menunggu',
        ]);

        // Masukkan pemohon sebagai ketua tim di trip_members
        TripMember::create([
            'trip_id' => $trip->id,
            'user_id' => $user->id,
            'peran' => 'Ketua'
        ]);

        return redirect()->route('trips.index')->with('success', 'Pengajuan perjalanan dinas berhasil dikirim ke atasan.');
    }
}
