<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisNaskahDinas extends Model
{
    use HasFactory;
    
    protected $table = 'jenis_naskah_dinas';
    
    protected $fillable = [
        'nama_jenis',
        'deskripsi'
    ];
}
