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
        Schema::create('pencipta_arsip', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bagian', 255)->comment('Nama unit/bagian pencipta arsip');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Index
            $table->index('nama_bagian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pencipta_arsip');
    }
};
