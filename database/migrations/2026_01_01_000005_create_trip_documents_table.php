<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained('trips')->cascadeOnDelete();
            $table->string('jenis_dokumen', 150);
            $table->string('nomor_dokumen')->nullable();
            $table->string('file_path');
            $table->date('tanggal_terbit')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_documents');
    }
};
