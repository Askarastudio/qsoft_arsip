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
        Schema::create('berkas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_berkas', 500);
            $table->foreignId('pencipta_arsip_id')->constrained('pencipta_arsip')->restrictOnDelete();
            $table->string('nomor_berkas', 100);
            $table->foreignId('instrument_id')->constrained('instrument_klasifikasi')->restrictOnDelete();
            $table->text('uraian_informasi');
            $table->string('kurun_waktu', 50)->nullable();
            $table->year('tahun_closed_file')->nullable();
            $table->integer('jumlah_arsip')->default(0);
            $table->string('tingkat_perkembangan', 50)->nullable();
            $table->string('hak_akses', 50)->nullable();
            $table->integer('retensi_aktif')->nullable();
            $table->integer('retensi_inaktif')->nullable();
            $table->string('ket_jra', 100)->nullable();
            $table->string('kategori_arsip', 50)->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status_berkas', ['Open', 'Closed', 'Dipindahkan', 'Dimusnahkan'])->default('Open');
            $table->date('waktu_pemindahan')->nullable();
            $table->string('tujuan_uk', 255)->nullable();
            $table->date('waktu_penilaian')->nullable();
            $table->unsignedBigInteger('subrak_id')->nullable();
            $table->string('alih_media', 100)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('nomor_berkas');
            $table->index('tahun_closed_file');
            $table->index('kategori_arsip');
            $table->index('status_berkas');
            $table->index('pencipta_arsip_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};
