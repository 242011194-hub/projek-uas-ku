@extends('main')

@section('content')
<div class="container mt-4">
    <h2>Tambah Catatan Transaksi</h2>
    <hr>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('riwayat.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Transaksi</label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk') }}" placeholder="Contoh: Sepatu Compass" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Pembeli</label>
                <input type="text" name="pembeli" class="form-control" value="{{ old('pembeli') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status Transaksi</label>
                <select name="status" class="form-select" required>
                    <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Dibatalkan" {{ old('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Harga Barang (Rp)</label>
                <input type="number" name="harga_barang" class="form-control" value="{{ old('harga_barang') }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Ongkos Kirim (Rp)</label>
                <input type="number" name="ongkos_kirim" class="form-control" value="{{ old('ongkos_kirim', 0) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Biaya Layanan (Rp)</label>
                <input type="number" name="biaya_layanan" class="form-control" value="{{ old('biaya_layanan', 0) }}" required>
            </div>
        </div>

        <button type="submit" class="btn btn-success mt-2">Simpan Catatan</button>
        <a href="{{ route('riwayat.index') }}" class="btn btn-secondary mt-2">Batal</a>
    </form>
</div>
@endsection