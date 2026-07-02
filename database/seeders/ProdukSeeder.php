<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        produk::Create([
            'foto'=>'sepatu_1.jpg',
            'nama_produk'=>'Adidus',
            'kategori'=>'sepatu',
            'penjual'=>'mas gito',
            'kondisi'=>'baik',
            'harga'=>'Rp109.000',
            'status'=>'Aktif'
        ]);

        produk::Create([
            'foto'=>'sepatu_2.jpg',
            'nama_produk'=>'naikin',
            'kategori'=>'sepatu',
            'penjual'=>'mas broto',
            'kondisi'=>'baik sekali',
            'harga'=>'Rp240.000',
            'status'=>'sold out'
        ]);
    }
}
