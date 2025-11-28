<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('instrument_klasifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('urusan', 255)->comment('Contoh: Kearsipan, Kepegawaian');
            $table->string('kode_klasifikasi', 50)->unique()->comment('Contoh: KA.02.04');
            $table->string('hak_akses', 50)->comment('Terbatas, Umum, Rahasia');
            $table->integer('retensi_aktif')->comment('Tahun retensi aktif');
            $table->integer('retensi_inaktif')->comment('Tahun retensi inaktif');
            $table->string('keterangan_akhir', 100)->comment('Permanen, Musnah');
            $table->timestamps();
            
            // Indexes
            $table->index('kode_klasifikasi');
            $table->index('urusan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instrument_klasifikasi');
    }
};
