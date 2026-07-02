@extends('main')

@section('content')
<div class="container mt-4">

    @if($produk->penjual == Auth::user()->name)
        <h2>Edit Produk Saya</h2>
        <hr>

        <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="" selected disabled>kategori</option>
                            
                            @foreach($semuaKategori as $kat)
                                <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                            
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select" required>
                            <option value="" selected disabled>kondisi</option>
                                <option value="kurang baik">kurang baik</option>
                                <option value="cukup baik">cukup baik</option>
                                <option value="baik">baik</option>
                                <option value="lumayan baik">lumayan baik</option>
                                <option value="sangat baik">sangat baik</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="text" name="harga" class="form-control" value="{{ $produk->harga }}" required>
                    </div>
                    
                    <input type="hidden" name="status" value="{{ $produk->status }}">
                </div>

                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <label class="form-label d-block">Foto Produk</label>
                        <div class="border rounded p-2 mb-2 bg-light d-flex align-items-center justify-content-center" style="height: 200px; width: 100%;">
                            <img id="fotoPreview" src="{{ asset('images/' . $produk->foto) }}" alt="Preview" class="img-fluid" style="max-height: 100%; max-width: 100%;">
                        </div>
                        <input type="file" name="foto" id="inputFoto" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
        </form>

        <script>
            const inputFoto = document.getElementById('inputFoto');
            const fotoPreview = document.getElementById('fotoPreview');
            inputFoto.onchange = evt => {
                const [file] = inputFoto.files;
                if (file) {
                    fotoPreview.src = URL.createObjectURL(file);
                }
            }
        </script>

    @else
        <h2>Konfirmasi Blokir Produk (Pelanggaran)</h2>
        <div class="alert alert-warning">
            Apakah Anda yakin ingin memblokir produk <strong>{{ $produk->nama_produk }}</strong>?
        </div>

        <form action="{{ route('produk.update', $produk->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="Banned">
            <button type="submit" class="btn btn-danger">Ya, Blokir Produk Ini</button>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    @endif

</div>
@endsection