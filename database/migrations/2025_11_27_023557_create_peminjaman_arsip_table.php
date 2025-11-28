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
        Schema::create('peminjaman_arsip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_id')->constrained('arsip')->onDelete('restrict');
            $table->string('peminjam_nama');
            $table->string('peminjam_unit');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable();
            $table->text('keterangan')->nullable();
            $table->text('keterangan_kembali')->nullable();
            $table->enum('status', ['Dipinjam', 'Dikembalikan', 'Hilang'])->default('Dipinjam');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->foreignId('returned_by')->nullable()->constrained('users')->onDelete('restrict');
            $table->timestamps();

            // Indexes for performance
            $table->index('arsip_id');
            $table->index('status');
            $table->index('tanggal_pinjam');
            $table->index('tanggal_kembali');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_arsip');
    }
};
