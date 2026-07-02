<?php

namespace Database\Seeders;

use App\Models\riwayat_penjualan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'tanggal'       => '2026-06-25',
                'nama_produk'   => 'Compass Gazelle Cream - Size 41 (Preloved like new)',
                'penjual'       => 'Gabriel Satriagung',
                'pembeli'       => 'Jake Kurniawan',
                'harga_barang'  => 350000,
                'ongkos_kirim'  => 25000,
                'biaya_layanan' => 5000,
                'total_biaya'   => 380000,
                'status'        => 'Selesai',
            ],
            [
                'tanggal'       => '2026-06-28',
                'nama_produk'   => 'Oxwalker Black Classic Leather - Size 42',
                'penjual'       => 'Alfarrel Eka',
                'pembeli'       => 'Rian Hidayat',
                'harga_barang'  => 450000,
                'ongkos_kirim'  => 30000,
                'biaya_layanan' => 5000,
                'total_biaya'   => 485000,
                'status'        => 'Selesai',
            ],
            [
                'tanggal'       => '2026-07-01',
                'nama_produk'   => 'Dr. Martens Boots 1460 Smooth - Size 40',
                'penjual'       => 'Budi Setiawan',
                'pembeli'       => 'Gabriel Satriagung',
                'harga_barang'  => 1200000,
                'ongkos_kirim'  => 45000,
                'biaya_layanan' => 10000,
                'total_biaya'   => 1255000,
                'status'        => 'Selesai',
            ]
        ];

        foreach ($data as $val) {
            riwayat_penjualan::create($val);
        }
    }
}
