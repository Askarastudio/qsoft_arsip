<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenciptaArsip extends Model
{
    use HasFactory;
    
    protected $table = 'pencipta_arsip';
    
    protected $fillable = [
        'nama_bagian',
        'keterangan'
    ];
}
