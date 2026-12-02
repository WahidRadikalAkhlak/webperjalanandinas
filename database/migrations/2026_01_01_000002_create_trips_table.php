<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_nota_dinas')->nullable();
            $table->string('nomor_surat')->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('maksud_tujuan');
            $table->string('bidang_tujuan')->nullable();
            $table->string('asal_kota')->default('Palu');
            $table->string('provinsi_tujuan')->default('Sulawesi Tengah');
            $table->string('tujuan_kota');
            $table->date('tanggal_berangkat');
            $table->date('tanggal_kembali');
            $table->unsignedInteger('jumlah_hari')->default(1);
            $table->string('moda_transportasi')->nullable()->default('Kendaraan dinas / operasional');
            $table->string('sumber_anggaran')->nullable();
            $table->text('file_lampiran')->nullable();
            $table->text('member_ids')->nullable();
            $table->string('status', 100)->default('Menunggu Verifikasi Bendahara');
            $table->text('catatan_revisi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
