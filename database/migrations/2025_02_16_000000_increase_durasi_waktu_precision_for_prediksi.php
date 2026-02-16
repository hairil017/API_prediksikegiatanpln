<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tingkatkan presisi durasi_waktu agar perhitungan Holt-Winters sesuai manual
     * (manual memakai 6 desimal, mis. 0.104722 jam).
     */
    public function up(): void
    {
        Schema::table('laporan_karyawan', function (Blueprint $table) {
            $table->decimal('durasi_waktu', 10, 6)->default(0)->comment('Durasi dalam jam (presisi 6 desimal)')->change();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_karyawan', function (Blueprint $table) {
            $table->decimal('durasi_waktu', 5, 2)->default(0)->comment('Durasi dalam jam, dihitung otomatis')->change();
        });
    }
};
