@extends('main')

@section('content')
<div class="container mt-4">
    <h2>Edit Catatan Transaksi</h2>
    <hr>
    <form action="{{ route('riwayat.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Transaksi</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $data->tanggal }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="{{ $data->nama_produk }}" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Pembeli</label>
                <input type="text" name="pembeli" class="form-control" value="{{ $data->pembeli }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status Transaksi</label>
                <select name="status" class="form-select" required>
                    <option value="Selesai" {{ $data->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Pending" {{ $data->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Dibatalkan" {{ $data->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Harga Barang (Rp)</label>
                <input type="number" name="harga_barang" class="form-control" value="{{ $data->harga_barang }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Ongkos Kirim (Rp)</label>
                <input type="number" name="ongkos_kirim" class="form-control" value="{{ $data->ongkos_irim }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Biaya Layanan (Rp)</label>
                <input type="number" name="biaya_layanan" class="form-control" value="{{ $data->biaya_layanan }}" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Update Catatan</button>
        <a href="{{ route('riwayat.index') }}" class="btn btn-secondary mt-2">Batal</a>
    </form>
</div>
@endsection