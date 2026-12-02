<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained('trips')->cascadeOnDelete();
            $table->string('uraian')->nullable();
            $table->string('kategori', 100)->nullable();
            $table->decimal('nominal', 15, 2)->default(0);
            $table->string('bukti_file')->nullable();
            $table->date('tanggal')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_expenses');
    }
};
