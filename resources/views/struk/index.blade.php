<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $order->nomor_order }}</title>
    <style>
        @page {
            margin: 8pt 10pt;
        }
        body {
            font-family: "Courier New", Courier, monospace;
            font-size: 9pt;
            color: #0E4B4F;
            margin: 0;
            padding: 0;
            line-height: 1.35;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #0E4B4F;
            margin: 6pt 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            vertical-align: top;
            padding: 1.5pt 0;
        }
        .header-title {
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 2pt;
        }
        .small {
            font-size: 8pt;
        }
    </style>
</head>
<body>
    <div class="center">
        <div class="header-title">{{ config('bengkel.nama') }}</div>
        <div class="small">{{ config('bengkel.alamat') }}</div>
        <div class="small">Telp: {{ config('bengkel.telepon') }}</div>
    </div>

    <div class="divider"></div>

    <table class="small">
        <tr>
            <td>No. Order</td>
            <td class="right bold">{{ $order->nomor_order }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td class="right">{{ ($order->payment?->tanggal_bayar ?? now())->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td class="right">{{ $order->customer->nama }}</td>
        </tr>
        <tr>
            <td>Plat Nomor</td>
            <td class="right bold">{{ $order->vehicle->plat_nomor }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="right">{{ $order->payment?->user?->name ?? auth()->user()->name }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        @foreach ($order->items as $item)
            <tr>
                <td colspan="2" class="bold">{{ $item->nama_item }}</td>
            </tr>
            <tr class="small">
                <td>{{ $item->qty }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <table class="small">
        <tr>
            <td>Subtotal</td>
            <td class="right">Rp {{ number_format($order->total_jasa + $order->total_sparepart, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Diskon</td>
            <td class="right">Rp {{ number_format($order->diskon, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="bold">TOTAL</td>
            <td class="right bold">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Metode Bayar</td>
            <td class="right">{{ $order->payment->metode_bayar }}</td>
        </tr>
        <tr>
            <td>Jumlah Bayar</td>
            <td class="right">Rp {{ number_format($order->payment->jumlah_bayar, 0, ',', '.') }}</td>
        </tr>
        @if ($order->payment->metode_bayar === 'Tunai')
            <tr>
                <td>Kembalian</td>
                <td class="right">Rp {{ number_format($order->payment->kembalian, 0, ',', '.') }}</td>
            </tr>
        @endif
    </table>

    <div class="divider"></div>

    <div class="center small">
        <p class="bold" style="margin: 2pt 0;">LUNAS</p>
        <p style="margin: 2pt 0;">{{ config('bengkel.pesan_penutup') }}</p>
    </div>
</body>
</html>
