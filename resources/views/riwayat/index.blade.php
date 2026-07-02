@extends('main')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Riwayat Penjualan</h2>
        <div>
            <a href="{{ route('riwayat.pdf') }}" class="btn btn-danger me-2">
                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
            </a>
            <a href="{{ route('riwayat.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Transaksi
            </a>
        </div>
    </div>

    @if(session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Produk</th>
                    <th>Penjual</th>
                    <th>Pembeli</th>
                    <th>Harga Barang</th>
                    <th>Ongkir</th>
                    <th>Biaya Layanan</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $index => $r)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $r->nama_produk }}</td>
                    <td>{{ $r->penjual }}</td>
                    <td>{{ $r->pembeli }}</td>
                    <td>Rp {{ number_format($r->harga_barang, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($r->ongkos_kirim, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($r->biaya_layanan, 0, ',', '.') }}</td>
                    <td class="fw-bold text-success">Rp {{ number_format($r->total_biaya, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $r->status == 'Selesai' ? 'bg-success' : 'bg-warning' }}">{{ $r->status }}</span>
                    </td>
                    <td>
                        <div class="d-flex">
                            <a href="{{ route('riwayat.edit', $r->id) }}" class="btn btn-warning btn-sm text-white me-1"><i class="bi bi-pencil-square"></i></a>
                            
                            <form action="{{ route('riwayat.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center">Belum ada data riwayat transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection