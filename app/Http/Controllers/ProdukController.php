<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\kategori;
use App\Models\produk;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    public function index()
    {
        $semuaProduk = produk::all();
        return view('produk.index', compact('semuaProduk'));
    }

    public function destroy($id)
    {
        $produk = produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('sukses', 'Data produk berhasil dihapus!');
    }

    public function create()
    {
        $semuaKategori = Kategori::all(); 
        return view('produk.create', compact('semuaKategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto'         => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'nama_produk'  => 'required|string|max:255',
            'kategori'     => 'required|string',
            'kondisi'      => 'required|string',
            'harga'        => 'required|string',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '.' . $file->getClientOriginalExtension(); 
            
            $file->move(public_path('images'), $namaFoto);
        }

        $namaPenjual = Auth::user()->name; 

        produk::create([
            'foto'        => $namaFoto, 
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'penjual'     => $namaPenjual,
            'kondisi'     => $request->kondisi,
            'harga'       => $request->harga,
            'status'      => 'Aktif',
        ]);

        return redirect()->route('produk.index')->with('sukses', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk = produk::findOrFail($id);
        $semuaKategori = kategori::all();
        return view('produk.edit', compact('produk', 'semuaKategori'));
    }

    public function update(Request $request, $id)
    {
        $produk = produk::findOrFail($id);
        
        $namaFoto = $produk->foto;

        if ($request->hasFile('foto')) {
            $request->validate([
                'foto' => 'image|mimes:jpeg,png,jpg,webp|max:2048'
            ]);
            
            $file = $request->file('foto');
            $namaFoto = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $namaFoto);
        }

        $produk->update([
            'nama_produk' => $request->nama_produk ?? $produk->nama_produk,
            'kategori'    => $request->kategori ?? $produk->kategori,
            'kondisi'     => $request->kondisi ?? $produk->kondisi,
            'harga'       => $request->harga ?? $produk->harga,
            'foto'        => $namaFoto,
            'status'      => $request->status ?? $produk->status, // Menangani "Banned" atau tetap aktif
        ]);

        return redirect()->route('produk.index')->with('sukses', 'Aksi produk berhasil diproses!');
    }
}