<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Bengkel</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0E4B4F; }
        h1 { font-size: 16px; margin: 0 0 4px 0; }
        h2 { font-size: 13px; margin: 16px 0 6px 0; border-bottom: 1px solid #71C9CE; padding-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #A6E3E9; padding: 5px 7px; }
        th { background: #CBF1F5; text-align: left; }
        .right { text-align: right; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <h1>Laporan Operasional {{ config('bengkel.nama') }}</h1>
    <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
    <p><strong>Total Pendapatan Lunas:</strong> Rp {{ number_format($totalPendapatan, 0, ',', '.') }} ({{ $payments->count() }} transaksi)</p>

    <h2>1. Pendapatan Harian</h2>
    <table>
        <thead><tr><th>Tanggal</th><th class="center">Transaksi</th><th class="right">Total</th></tr></thead>
        <tbody>
            @forelse ($pendapatanHarian as $row)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                    <td class="center">{{ $row->jumlah_transaksi }}</td>
                    <td class="right">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Pendapatan Bulanan</h2>
    <table>
        <thead><tr><th>Bulan</th><th class="center">Transaksi</th><th class="right">Total</th></tr></thead>
        <tbody>
            @forelse ($pendapatanBulanan as $row)
                <tr>
                    <td>{{ $row->bulan }}</td>
                    <td class="center">{{ $row->jumlah_transaksi }}</td>
                    <td class="right">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>3. Sparepart Terpakai</h2>
    <table>
        <thead><tr><th>Nama Sparepart</th><th class="center">Qty Terpakai</th><th class="right">Total Nilai</th></tr></thead>
        <tbody>
            @forelse ($sparepartTerpakai as $row)
                <tr>
                    <td>{{ $row->nama_item }}</td>
                    <td class="center">{{ $row->total_qty }}</td>
                    <td class="right">Rp {{ number_format($row->total_nilai, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>4. Daftar Sparepart Stok Di Bawah Minimum</h2>
    <table>
        <thead><tr><th>Kode</th><th>Nama</th><th class="center">Stok</th><th class="center">Minimum</th></tr></thead>
        <tbody>
            @forelse ($stokMenipis as $part)
                <tr>
                    <td>{{ $part->kode }}</td>
                    <td>{{ $part->nama }}</td>
                    <td class="center">{{ $part->stok }} {{ $part->satuan }}</td>
                    <td class="center">{{ $part->stok_minimum }} {{ $part->satuan }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Semua stok aman.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
