<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    use HasFactory;

    protected $table = 'gudang';

    protected $fillable = [
        'nama_gudang',
        'lokasi',
        'keterangan'
    ];

    /**
     * Get the rak for the gudang.
     */
    public function rak()
    {
        return $this->hasMany(Rak::class);
    }
}
