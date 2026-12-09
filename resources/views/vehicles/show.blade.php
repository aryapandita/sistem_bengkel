<x-app-layout>
    <x-slot name="header">Riwayat Servis: {{ $vehicle->plat_nomor }}</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
            <h2 class="font-bold text-base mb-3">Informasi Kendaraan</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                <div><span class="text-xs opacity-75 block">Plat Nomor</span><strong>{{ $vehicle->plat_nomor }}</strong></div>
                <div><span class="text-xs opacity-75 block">Merek / Tipe</span><strong>{{ $vehicle->merek }} {{ $vehicle->tipe }}</strong></div>
                <div><span class="text-xs opacity-75 block">Tahun</span><strong>{{ $vehicle->tahun }}</strong></div>
                <div><span class="text-xs opacity-75 block">Pemilik</span><strong>{{ $vehicle->customer->nama }}</strong></div>
                <div><span class="text-xs opacity-75 block">Telepon</span><strong>{{ $vehicle->customer->telepon }}</strong></div>
                <div><span class="text-xs opacity-75 block">No. Rangka</span><strong class="font-mono text-xs">{{ $vehicle->nomor_rangka ?? '-' }}</strong></div>
            </div>
        </div>

        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-xs font-bold uppercase opacity-75">Terakhir Ganti Oli</p>
                @if ($lastOilChange)
                    <p class="text-xl font-bold mt-2">{{ $lastOilChange->translatedFormat('d F Y') }}</p>
                    <p class="text-xs mt-1">{{ $lastOilChange->diffForHumans() }}</p>
                @else
                    <p class="text-sm font-semibold mt-2">Belum ada catatan ganti oli.</p>
                @endif
            </div>
            <a href="{{ route('vehicles.index') }}" class="mt-4 inline-block text-center px-4 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm font-semibold">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </div>

    <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-bengkel-hover font-bold text-base">Daftar Riwayat Servis</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">No. Order</th>
                        <th class="px-4 py-3">Tanggal Masuk</th>
                        <th class="px-4 py-3">Mekanik</th>
                        <th class="px-4 py-3">Keluhan & Item</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-bengkel-hover/30 align-top">
                            <td class="px-4 py-3 font-semibold">
                                <a href="{{ route('orders.show', $order) }}" class="underline">{{ $order->nomor_order }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $order->tanggal_masuk->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $order->mechanic?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ $order->keluhan }}</p>
                                @if ($order->items->isNotEmpty())
                                    <ul class="mt-1 text-xs list-disc list-inside opacity-90">
                                        @foreach ($order->items as $item)
                                            <li>{{ $item->nama_item }} ({{ $item->qty }}x)</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <x-status-badge :status="$order->status" />
                            </td>
                            <td class="px-4 py-3 font-semibold">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center">Belum ada riwayat servis untuk kendaraan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-bengkel-hover">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
