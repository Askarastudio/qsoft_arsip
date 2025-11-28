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
        Schema::create('arsip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('berkas_id')->constrained('berkas')->onDelete('cascade');
            $table->string('nomor_arsip', 100);
            $table->string('nama_arsip', 500);
            $table->foreignId('jenis_naskah_dinas_id')->nullable()->constrained('jenis_naskah_dinas')->onDelete('set null');
            $table->date('tanggal_arsip')->nullable();
            $table->text('perihal')->nullable();
            $table->foreignId('pencipta_arsip_id')->nullable()->constrained('pencipta_arsip')->onDelete('set null');
            $table->string('unit_pengolah', 255)->nullable();
            $table->string('kode_klasifikasi', 50)->nullable();
            $table->string('tingkat_perkembangan', 50)->nullable();
            $table->string('media_arsip', 100)->nullable();
            $table->integer('jumlah')->default(1);
            $table->integer('retensi')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('lokasi_file', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsip');
    }
};
