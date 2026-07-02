<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'foto',
        'nama_produk',
        'kategori',
        'penjual',
        'kondisi',
        'harga',
        'status'
    ];
}
