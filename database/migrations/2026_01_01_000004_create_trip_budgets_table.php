<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained('trips')->cascadeOnDelete();
            $table->string('kategori', 100);
            $table->text('keterangan')->nullable();
            $table->decimal('estimasi_biaya', 15, 2)->default(0);
            $table->decimal('realisasi_biaya', 15, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_budgets');
    }
};
