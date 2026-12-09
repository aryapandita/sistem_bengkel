<x-app-layout>
    <x-slot name="header">Pembayaran & Struk</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('payments.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. order, plat, pelanggan..." class="rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
            <select name="status" class="rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                <option value="">Semua Status</option>
                <option value="Lunas" @selected($status === 'Lunas')>Lunas</option>
                <option value="Belum Lunas" @selected($status === 'Belum Lunas')>Belum Lunas</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">Filter</button>
            @if ($search !== '' || $status !== '')
                <a href="{{ route('payments.index') }}" class="px-3 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">Reset</a>
            @endif
        </form>
    </div>

    <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">No. Order</th>
                        <th class="px-4 py-3">Pelanggan & Plat</th>
                        <th class="px-4 py-3">Metode</th>
                        <th class="px-4 py-3">Total Tagihan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Tanggal Bayar</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($payments as $pay)
                        <tr class="hover:bg-bengkel-hover/30">
                            <td class="px-4 py-3 font-bold">{{ $pay->serviceOrder->nomor_order }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold">{{ $pay->serviceOrder->customer->nama }}</p>
                                <p class="text-xs opacity-80">{{ $pay->serviceOrder->vehicle->plat_nomor }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $pay->metode_bayar }}</td>
                            <td class="px-4 py-3 font-semibold">Rp {{ number_format($pay->total_tagihan, 0, ',', '.') }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$pay->status" /></td>
                            <td class="px-4 py-3 text-xs">{{ $pay->tanggal_bayar?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('orders.show', $pay->serviceOrder) }}" class="inline-block px-3 py-1 rounded bg-bengkel-primary text-xs font-semibold">Detail</a>
                                @if ($pay->status === 'Lunas')
                                    <a href="{{ route('struk.show', $pay->serviceOrder) }}" target="_blank" class="inline-block px-3 py-1 rounded bg-emerald-200 text-emerald-900 text-xs font-semibold">Cetak Struk</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center">Belum ada data pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-bengkel-hover">{{ $payments->links() }}</div>
    </div>
</x-app-layout>
