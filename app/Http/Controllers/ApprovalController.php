<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ApprovalController extends Controller
{
    // Daftar Pengajuan Menunggu
    public function index()
    {
        $user = Auth::user();
        if (!in_array($user->role, ['atasan', 'admin', 'pimpinan'])) {
            return redirect()->route('dashboard')->with('error', 'Akses khusus pejabat penyetuju / atasan.');
        }

        $trips = Trip::with(['user', 'budgets', 'members.user'])
            ->where('status', 'Menunggu')
            ->orderBy('id', 'desc')
            ->get();

        return view('approvals.index', compact('trips'));
    }

    // Halaman Detail Pengajuan Lengkap (Tinjau Berkas & RAB)
    public function show($id)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['atasan', 'admin', 'pimpinan'])) {
            return redirect()->route('dashboard')->with('error', 'Akses khusus pejabat penyetuju / atasan.');
        }

        $trip = Trip::with(['user', 'budgets', 'members.user', 'documents'])->findOrFail($id);

        // Ambil lampiran berkas yang diunggah
        $files = [];
        if ($trip->file_lampiran) {
            $decoded = json_decode($trip->file_lampiran, true);
            $files = is_array($decoded) ? $decoded : [$trip->file_lampiran];
        }

        return view('approvals.show', compact('trip', 'files'));
    }

    // Eksekusi Persetujuan & TTE Elektronik
    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        $trip = Trip::findOrFail($id);

        $signerName = $user->name . ($user->gelar ? ', ' . $user->gelar : '');
        $verifyToken = 'TTE-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));

        // Tentukan status awal di database (tetap pakai 'Berlangsung' yang aman bagi enum database)
        $trip->update([
            'status' => 'Berlangsung',
            'catatan_revisi' => null,
            'tte_signer_name' => $signerName,
            'tte_signer_nip' => $user->nip ?? '-',
            'tte_signed_at' => now(),
            'tte_verify_token' => $verifyToken,
        ]);

        return redirect()->route('approvals.index')->with('success', "Penugasan {$trip->nomor_surat} telah disetujui & ditandatangani secara elektronik (TTE).");
    }

    // Catatan Revisi Pengajuan
    public function revisi(Request $request, $id)
    {
        $request->validate(['catatan_revisi' => 'required']);
        $trip = Trip::findOrFail($id);

        $trip->update([
            'status' => 'Perlu Revisi',
            'catatan_revisi' => $request->catatan_revisi,
        ]);

        return redirect()->route('approvals.index')->with('success', "Catatan koreksi untuk {$trip->nomor_surat} berhasil dikirim ke pengaju.");
    }
}
