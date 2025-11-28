<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subrak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rak_id')->constrained('rak')->onDelete('cascade');
            $table->string('nama_subrak', 100);
            $table->string('kode_label', 50)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index('rak_id');
            $table->index('nama_subrak');
            $table->index('kode_label');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subrak');
    }
};
