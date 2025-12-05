<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumuman';
    
    protected $fillable = ['judul', 'isi', 'gambar', 'kategori', 'is_active', 'created_by', 'tanggal_mulai', 'tanggal_selesai'];
    
    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function gambar_pengumuman()
    {
        return $this->hasMany(GambarPengumuman::class)->orderBy('urutan');
    }
}
