<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gudang_id')->constrained('gudang')->onDelete('cascade');
            $table->string('nama_rak', 100);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index('gudang_id');
            $table->index('nama_rak');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rak');
    }
};
