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
        Schema::create('jenis_naskah_dinas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jenis', 100)->unique()->comment('Surat, Nota Dinas, SPK, dll');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            
            // Index
            $table->index('nama_jenis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_naskah_dinas');
    }
};
