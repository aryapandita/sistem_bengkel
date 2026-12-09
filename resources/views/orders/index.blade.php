<x-app-layout>
    <x-slot name="header">{{ auth()->user()->isMekanik() ? 'Tugas Servis' : 'Order Servis' }}</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('orders.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. order, plat, pelanggan..." class="rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
            <select name="status" class="rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                <option value="">Semua Status</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">Filter</button>
            @if ($search !== '' || $status !== '')
                <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">Reset</a>
            @endif
        </form>

        @if (auth()->user()->hasRole(['admin', 'kasir']))
            <a href="{{ route('orders.create') }}" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm shadow-sm transition">
                + Order Baru
            </a>
        @endif
    </div>

    <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">No. Order</th>
                        <th class="px-4 py-3">Masuk</th>
                        <th class="px-4 py-3">Pelanggan & Kendaraan</th>
                        <th class="px-4 py-3">Mekanik</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-bengkel-hover/30">
                            <td class="px-4 py-3 font-bold">{{ $order->nomor_order }}</td>
                            <td class="px-4 py-3 text-xs">{{ $order->tanggal_masuk->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold">{{ $order->vehicle->plat_nomor }}</p>
                                <p class="text-xs opacity-80">{{ $order->customer->nama }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $order->mechanic?->nama ?? '-' }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$order->status" /></td>
                            <td class="px-4 py-3"><x-status-badge :status="$order->payment?->status ?? 'Belum Lunas'" /></td>
                            <td class="px-4 py-3 font-semibold">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('orders.show', $order) }}" class="inline-block px-3 py-1 rounded bg-bengkel-primary text-xs font-semibold">Detail</a>
                                @if ($order->isPaid() && auth()->user()->hasRole(['admin', 'kasir']))
                                    <a href="{{ route('struk.show', $order) }}" target="_blank" class="inline-block px-3 py-1 rounded bg-emerald-200 text-emerald-900 text-xs font-semibold">Cetak Struk</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center">Belum ada data order servis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-bengkel-hover">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
