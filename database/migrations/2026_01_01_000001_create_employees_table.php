<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 50)->unique();
            $table->string('name');
            $table->string('gelar', 100)->nullable();
            $table->string('pangkat', 100)->nullable();
            $table->string('golongan', 50)->nullable();
            $table->string('jabatan')->nullable();
            $table->string('divisi')->default('Pelayanan Hukum dan P3H');
            $table->string('bidang')->nullable();
            $table->string('subbidang')->nullable();
            $table->string('unit_kerja')->nullable();
            $table->string('bank', 100)->nullable();
            $table->string('no_rekening', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
