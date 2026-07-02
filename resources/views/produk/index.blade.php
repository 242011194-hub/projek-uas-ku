@extends('main') @section('content') <div class="container-fluid px-4">
    <h1 class="mt-4">Daftar Produk</h1>
    
    <div class="card mb-4 mt-3">
        <div class="card-body">
            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('sukses') }}
                    <button type="submit" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-plus-lg"></i> Tambah Produk
                </a>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Penjual</th>
                        <th>Kondisi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semuaProduk as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <img src="{{ asset('images/' . $p->foto) }}" alt="{{ $p->nama_produk }}" width="50">
                            </td>
                            <td>{{ $p->nama_produk }}</td>
                            <td>{{ $p->kategori }}</td>
                            <td>{{ $p->penjual }}</td>
                            <td>{{ $p->kondisi }}</td>
                            <td>{{ $p->harga }}</td> 
                            <td>{{ $p->status }}</td>
                            <td>
                                @if($p->penjual == Auth::user()->name)
                                    <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-warning btn-sm text-white me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                @else
                                    <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-danger btn-sm me-1">
                                        <i class="bi bi-shield-x"></i> Blokir
                                    </a>
                                @endif  
                                <form action="{{ route('produk.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Data produk masih kosong, nih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection