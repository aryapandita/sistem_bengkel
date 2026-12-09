<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota Servis {{ $order->nomor_order }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #0E4B4F; }
        .header { border-bottom: 2px solid #0E4B4F; padding-bottom: 10px; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; margin: 0; }
        .meta { width: 100%; margin-bottom: 16px; border-collapse: collapse; }
        .meta td { padding: 3px 0; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.items th, table.items td { border: 1px solid #A6E3E9; padding: 6px 8px; }
        table.items th { background: #CBF1F5; text-align: left; }
        .right { text-align: right; }
        .center { text-align: center; }
        .summary { width: 45%; margin-left: auto; border-collapse: collapse; }
        .summary td { padding: 4px 6px; }
        .total-row td { border-top: 2px solid #0E4B4F; font-weight: bold; font-size: 13px; }
        .footer { margin-top: 24px; font-size: 11px; border-top: 1px dashed #71C9CE; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">{{ config('bengkel.nama') }}</p>
        <div>{{ config('bengkel.alamat') }} &bull; Telp: {{ config('bengkel.telepon') }}</div>
    </div>

    <table class="meta">
        <tr>
            <td width="50%">
                <strong>No. Order:</strong> {{ $order->nomor_order }}<br>
                <strong>Tanggal Masuk:</strong> {{ $order->tanggal_masuk->format('d/m/Y H:i') }}<br>
                <strong>Status Order:</strong> {{ $order->status }}
            </td>
            <td width="50%">
                <strong>Pelanggan:</strong> {{ $order->customer->nama }} ({{ $order->customer->telepon }})<br>
                <strong>Kendaraan:</strong> {{ $order->vehicle->plat_nomor }} &mdash; {{ $order->vehicle->merek }} {{ $order->vehicle->tipe }}<br>
                <strong>Mekanik:</strong> {{ $order->mechanic?->nama ?? '-' }}
            </td>
        </tr>
    </table>

    <p><strong>Keluhan:</strong> {{ $order->keluhan }}</p>

    <table class="items">
        <thead>
            <tr>
                <th>No</th>
                <th>Jasa / Sparepart</th>
                <th>Tipe</th>
                <th class="center">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($order->items as $idx => $item)
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>{{ $item->nama_item }}</td>
                    <td>{{ $item->item_type === 'service' ? 'Jasa' : 'Sparepart' }}</td>
                    <td class="center">{{ $item->qty }}</td>
                    <td class="right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center">Belum ada item pengerjaan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr><td>Total Jasa</td><td class="right">Rp {{ number_format($order->total_jasa, 0, ',', '.') }}</td></tr>
        <tr><td>Total Sparepart</td><td class="right">Rp {{ number_format($order->total_sparepart, 0, ',', '.') }}</td></tr>
        <tr><td>Diskon</td><td class="right">Rp {{ number_format($order->diskon, 0, ',', '.') }}</td></tr>
        <tr class="total-row"><td>Total Tagihan</td><td class="right">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td></tr>
        <tr><td>Status Pembayaran</td><td class="right"><strong>{{ $order->payment?->status ?? 'Belum Lunas' }}</strong></td></tr>
    </table>

    <div class="footer">
        {{ config('bengkel.pesan_penutup') }}
    </div>
</body>
</html>
