<?php

namespace App\Http\Controllers;

use App\Models\riwayat_penjualan;
use App\Models\kategori; 
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    // 1. Tampilkan Semua Data Riwayat
    public function index()
    {
        $riwayat = riwayat_penjualan::latest()->get();
        return view('riwayat.index', compact('riwayat'));
    }

    // 2. Tampilkan Form Tambah Riwayat
    public function create()
    {
        // Panggil dengan huruf kecil sesuai use statement-mu
        $semuaKategori = kategori::all(); 
        return view('riwayat.create', compact('semuaKategori'));
    }

    // 3. Simpan Data Baru ke Database
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'      => 'required|date',
            'nama_produk'  => 'required',
            'pembeli'      => 'required',
            'harga_barang' => 'required|numeric',
            'ongkos_kirim' => 'required|numeric',
            'biaya_layanan'=> 'required|numeric',
            'status'       => 'required',
        ]);

        $totalBiaya = $request->harga_barang + $request->ongkos_kirim + $request->biaya_layanan;

        riwayat_penjualan::create([
            'tanggal'      => $request->tanggal,
            'nama_produk'  => $request->nama_produk,
            'penjual'      => Auth::user()->name,
            'pembeli'      => $request->pembeli,
            'harga_barang' => $request->harga_barang,
            'ongkos_kirim' => $request->ongkos_kirim, // <-- UBAH JADI ONGKOS_KIRIM (PAKAI K)
            'biaya_layanan'=> $request->biaya_layanan,
            'total_biaya'  => $totalBiaya,
            'status'       => $request->status,
        ]);

        return redirect()->route('riwayat.index')->with('sukses', 'Riwayat transaksi sukses dicatat!');
    }

    // 4. Tampilkan Form Edit
    public function edit($id)
    {
        $data = riwayat_penjualan::findOrFail($id);
        return view('riwayat.edit', compact('data'));
    }

    // 5. Proses Update Data
    public function update(Request $request, $id)
    {
        $riwayat = riwayat_penjualan::findOrFail($id);

        $request->validate([
            'tanggal'      => 'required|date',
            'nama_produk'  => 'required',
            'pembeli'      => 'required',
            'harga_barang' => 'required|numeric',
            'ongkos_kirim' => 'required|numeric',
            'biaya_layanan'=> 'required|numeric',
            'status'       => 'required',
        ]);

        $totalBiaya = $request->harga_barang + $request->ongkos_kirim + $request->biaya_layanan;

        $riwayat->update([
            'tanggal'      => $request->tanggal,
            'nama_produk'  => $request->nama_produk,
            'pembeli'      => $request->pembeli,
            'harga_barang' => $request->harga_barang,
            'ongkos_kirim' => $request->ongkos_kirim, // <-- UBAH JUGA JADI ONGKOS_KIRIM (PAKAI K)
            'biaya_layanan'=> $request->biaya_layanan,
            'total_biaya'  => $totalBiaya,
            'status'       => $request->status,
        ]);

        return redirect()->route('riwayat.index')->with('sukses', 'Riwayat transaksi berhasil diperbarui!');
    }

    // 6. Hapus Data Riwayat
    public function destroy($id)
    {
        $riwayat = riwayat_penjualan::findOrFail($id);
        $riwayat->delete();

        return redirect()->route('riwayat.index')->with('sukses', 'Riwayat transaksi berhasil dihapus!');
    }
    
    public function unduhPdf()
    {
        $riwayat = riwayat_penjualan::latest()->get();

        // Pastikan tulisannya 'Pdf', bukan 'PDF' (sesuai yang di-import di atas)
        $pdf = Pdf::loadView('riwayat.pdf', compact('riwayat'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Riwayat_Penjualan_' . date('Y-m-d') . '.pdf');
    }
}