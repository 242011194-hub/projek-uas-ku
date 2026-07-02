@extends('main')

@section('content')
<div class="container mt-4">
    <h2>Tambah Produk Baru</h2>
    <hr>

    <!-- PENTING: Wajib pakai enctype="multipart/form-data" kalau ada upload file -->
    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <!-- Sisi Kiri: Input Data -->
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-label form-control" required>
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
                    <input type="text" name="harga" class="form-control" required>
                </div>
            </div>

            <!-- Sisi Kanan: Upload Foto & Preview -->
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <label class="form-label d-block">Foto Produk</label>
                    
                    <!-- Kotak Tempat Preview Gambar -->
                    <div class="border rounded p-2 mb-2 bg-light d-flex align-items-center justify-content-center" style="height: 200px; width: 100%;">
                        <img id="fotoPreview" src="#" alt="Preview" class="img-fluid d-none" style="max-height: 100%; max-width: 100%;">
                        <span id="previewText" class="text-muted">Belum ada foto</span>
                    </div>

                    <!-- Input File Gambar -->
                    <input type="file" name="foto" id="inputFoto" class="form-control" accept="image/*" required>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Produk</button>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<!-- JAVASCRIPT UNTUK PREVIEW NYA, SAM! -->
<script>
    const inputFoto = document.getElementById('inputFoto');
    const fotoPreview = document.getElementById('fotoPreview');
    const previewText = document.getElementById('previewText');

    inputFoto.onchange = evt => {
        const [file] = inputFoto.files;
        if (file) {
            fotoPreview.src = URL.createObjectURL(file);
            fotoPreview.classList.remove('d-none'); // Munculkan gambar
            previewText.classList.add('d-none');   // Sembunyikan teks placeholder
        }
    }
</script>
@endsection