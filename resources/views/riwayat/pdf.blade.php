<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2 {
            margin: 0;
            text-transform: uppercase;
            font-size: 20px;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #212529;
            color: white;
            text-transform: uppercase;
            font-size: 11px;
        }
        .table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            color: white;
            font-weight: bold;
            font-size: 10px;
        }
        .bg-success { background-color: #198754; }
        .bg-warning { background-color: #ffc107; color: #000; }
        .bg-danger { background-color: #dc3545; }
        .total-row {
            font-weight: bold;
            background-color: #e9ecef !important;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Riwayat Penjualan</h2>
        <p>Dicetak otomatis oleh Sistem Administrasi pada: {{ date('d-m-Y H:i') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 12%">Tanggal</th>
                <th>Nama Produk</th>
                <th>Penjual</th>
                <th>Pembeli</th>
                <th>Harga Barang</th>
                <th>Ongkir</th>
                <th>Layanan</th>
                <th>Total Biaya</th>
                <th style="width: 10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse($riwayat as $index => $r)
                @php $grandTotal += $r->total_biaya; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $r->nama_produk }}</td>
                    <td>{{ $r->penjual }}</td>
                    <td>{{ $r->pembeli }}</td>
                    <td>Rp {{ number_format($r->harga_barang, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($r->ongkos_kirim, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($r->biaya_layanan, 0, ',', '.') }}</td>
                    <td style="font-weight: bold;">Rp {{ number_format($r->total_biaya, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="badge {{ $r->status == 'Selesai' ? 'bg-success' : ($r->status == 'Pending' ? 'bg-warning' : 'bg-danger') }}">
                            {{ $r->status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Belum ada data transaksi.</td>
                </tr>
            @endforelse
            
            @if($riwayat->count() > 0)
                <tr class="total-row">
                    <td colspan="8" class="text-right">Total Seluruh Pendapatan:</td>
                    <td colspan="2" style="color: #198754;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

</body>
</html>