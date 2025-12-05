<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GambarPengumuman extends Model
{
    protected $table = 'gambar_pengumuman';
    
    protected $fillable = ['pengumuman_id', 'gambar', 'urutan'];

    public function pengumuman()
    {
        return $this->belongsTo(Pengumuman::class);
    }
}
