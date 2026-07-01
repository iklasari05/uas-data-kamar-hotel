<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $table = 'hotels';

    protected $fillable = [
        'gambar',
        'tipe_kamar',
        'harga_per_malam',
        'fasilitas',
        'status',
        'kapasitas_orang',
    ];
}