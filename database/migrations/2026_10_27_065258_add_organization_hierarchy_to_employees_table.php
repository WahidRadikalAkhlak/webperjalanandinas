<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {$table->string('divisi')->default('Pelayanan Hukum dan P3H')->after('jabatan');
            $table->string('bidang')->nullable()->after('divisi');$table->string('subbidang')->nullable()->after('bidang');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {$table->dropColumn(['divisi', 'bidang', 'subbidang']);
        });
    }
};
