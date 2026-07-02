<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // 1. Tampilkan Semua Kategori
    public function index()
    {
        $kategori = Kategori::all();
        return view('kategori.index', compact('kategori'));
    }

    // 2. Tampilkan Form Tambah Kategori
    public function create()
    {
        return view('kategori.create');
    }

    // 3. Proses Simpan Kategori Baru
    public function store(Request $request)
    {
        $request->validate([
            // GANTI 'kategoris' MENJADI 'kategori_produk'
            'nama_kategori' => 'required|unique:kategori_produk,nama_kategori',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('kategori.index')->with('sukses', 'Kategori baru berhasil ditambahkan!');
    }

    // 4. Tampilkan Form Edit Kategori
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    // 5. Proses Update Kategori
    public function update(Request $request, $id)
    {
        $request->validate([
            // GANTI JUGA DI SINI MENJADI 'kategori_produk'
            'nama_kategori' => 'required|unique:kategori_produk,nama_kategori,' . $id,
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil diperbarui!');
    }

    // 6. Proses Hapus Kategori
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori.index')->with('sukses', 'Kategori berhasil dihapus!');
    }
}