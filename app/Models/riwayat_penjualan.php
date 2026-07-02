<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class riwayat_penjualan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_penjualan';

    // TAMBAHKAN BARIS INI, SAM! Biar Laravel gak maksa nyari created_at & updated_at
    public $timestamps = false; 

    protected $fillable = [
        'tanggal', 'nama_produk', 'penjual', 'pembeli', 
        'harga_barang', 'ongkos_kirim', 'biaya_layanan', 
        'total_biaya', 'status'
    ];
}