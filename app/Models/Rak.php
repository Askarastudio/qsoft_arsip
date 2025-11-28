<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rak extends Model
{
    protected $table = 'rak';
    
    protected $fillable = [
        'gudang_id',
        'nama_rak',
        'keterangan'
    ];

    public function gudang()
    {
        return $this->belongsTo(Gudang::class);
    }

    public function subrak()
    {
        return $this->hasMany(Subrak::class);
    }
}
