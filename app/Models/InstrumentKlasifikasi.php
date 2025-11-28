<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstrumentKlasifikasi extends Model
{
    use HasFactory;
    
    protected $table = 'instrument_klasifikasi';
    
    protected $fillable = [
        'urusan',
        'kode_klasifikasi',
        'hak_akses',
        'retensi_aktif',
        'retensi_inaktif',
        'keterangan_akhir'
    ];
}
