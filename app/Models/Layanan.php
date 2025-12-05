<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';

    protected $fillable = [
        'nama',
        'deskripsi',
        'persyaratan',
        'cara_mengurus',
        'biaya',
        'waktu_penyelesaian',
        'kontak',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
