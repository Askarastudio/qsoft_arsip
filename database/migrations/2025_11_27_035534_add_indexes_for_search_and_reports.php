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
        Schema::table('arsip', function (Blueprint $table) {
            $table->index('nomor_arsip', 'idx_arsip_nomor');
            $table->index('nama_arsip', 'idx_arsip_nama');
            $table->index('tanggal_arsip', 'idx_arsip_tanggal');
            $table->index('berkas_id', 'idx_arsip_berkas');
            $table->index('retensi', 'idx_arsip_retensi');
        });

        Schema::table('peminjaman_arsip', function (Blueprint $table) {
            $table->index('tanggal_pinjam', 'idx_peminjaman_tanggal_pinjam');
            $table->index('status', 'idx_peminjaman_status');
            $table->index('peminjam_nama', 'idx_peminjaman_peminjam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('arsip', function (Blueprint $table) {
            $table->dropIndex('idx_arsip_nomor');
            $table->dropIndex('idx_arsip_nama');
            $table->dropIndex('idx_arsip_tanggal');
            $table->dropIndex('idx_arsip_berkas');
            $table->dropIndex('idx_arsip_retensi');
        });

        Schema::table('peminjaman_arsip', function (Blueprint $table) {
            $table->dropIndex('idx_peminjaman_tanggal_pinjam');
            $table->dropIndex('idx_peminjaman_status');
            $table->dropIndex('idx_peminjaman_peminjam');
        });
    }
};
