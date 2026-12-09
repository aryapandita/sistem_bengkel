<x-app-layout>
    <x-slot name="header">Dashboard {{ ucfirst(auth()->user()->role) }}</x-slot>

    @php $user = auth()->user(); @endphp

    {{-- DASHBOARD ADMIN --}}
    @if ($user->isAdmin())
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm font-medium">Ringkasan operasional bengkel hari ini, {{ now()->translatedFormat('d F Y') }}.</p>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('orders.create') }}" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover text-bengkel-text font-semibold text-sm shadow-sm transition">
                    + Order Baru
                </a>
                <a href="{{ route('reports.index') }}" class="px-4 py-2 rounded-lg bg-bengkel-card hover:bg-bengkel-hover border border-bengkel-primary text-bengkel-text font-semibold text-sm transition">
                    Lihat Laporan
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider opacity-80">Order Aktif</p>
                <p class="text-3xl font-bold mt-2">{{ $orderAktif }}</p>
            </div>
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider opacity-80">Pendapatan Hari Ini</p>
                <p class="text-2xl font-bold mt-2">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
            </div>
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider opacity-80">Pendapatan Bulan Ini</p>
                <p class="text-2xl font-bold mt-2">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
            </div>
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider opacity-80">Pelanggan / Kendaraan</p>
                <p class="text-2xl font-bold mt-2">{{ $totalPelanggan }} / {{ $totalKendaraan }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-base">Order Servis Terbaru</h2>
                    <a href="{{ route('orders.index') }}" class="text-xs font-semibold underline">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-bengkel-hover text-xs uppercase">
                            <tr>
                                <th class="py-2 pr-3">No. Order</th>
                                <th class="py-2 pr-3">Kendaraan</th>
                                <th class="py-2 pr-3">Status</th>
                                <th class="py-2">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-bengkel-hover/60">
                            @forelse ($orderTerbaru as $order)
                                <tr class="hover:bg-bengkel-hover/30">
                                    <td class="py-2.5 pr-3 font-semibold">
                                        <a href="{{ route('orders.show', $order) }}" class="underline">{{ $order->nomor_order }}</a>
                                    </td>
                                    <td class="py-2.5 pr-3">{{ $order->vehicle->plat_nomor }} ({{ $order->customer->nama }})</td>
                                    <td class="py-2.5 pr-3"><x-status-badge :status="$order->status" /></td>
                                    <td class="py-2.5"><x-status-badge :status="$order->payment?->status ?? 'Belum Lunas'" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-4 text-center">Belum ada order servis.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-base">Stok Sparepart Menipis</h2>
                    <a href="{{ route('spare-parts.index') }}" class="text-xs font-semibold underline">Kelola</a>
                </div>
                <ul class="space-y-2.5 text-sm">
                    @forelse ($stokMenipis as $part)
                        <li class="flex items-center justify-between p-2.5 rounded-lg bg-bengkel-bg border border-rose-300">
                            <div>
                                <p class="font-semibold">{{ $part->nama }}</p>
                                <p class="text-xs">Min: {{ $part->stok_minimum }} {{ $part->satuan }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                Sisa {{ $part->stok }}
                            </span>
                        </li>
                    @empty
                        <li class="text-sm">Semua stok sparepart aman.</li>
                    @endforelse
                </ul>
            </div>
        </div>

    {{-- DASHBOARD KASIR --}}
    @elseif ($user->isKasir())
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm font-medium">Kelola antrean servis dan pembayaran pelanggan.</p>
            <a href="{{ route('orders.create') }}" class="px-4 py-2.5 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover text-bengkel-text font-semibold text-sm shadow-sm transition">
                + Order Baru
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase opacity-80">Order Antre</p>
                <p class="text-3xl font-bold mt-2">{{ $orderAntre }}</p>
            </div>
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase opacity-80">Sedang Dikerjakan</p>
                <p class="text-3xl font-bold mt-2">{{ $orderDikerjakan }}</p>
            </div>
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase opacity-80">Menunggu Pembayaran</p>
                <p class="text-3xl font-bold mt-2">{{ $belumLunas }}</p>
            </div>
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase opacity-80">Pendapatan Hari Ini</p>
                <p class="text-2xl font-bold mt-2">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
            <h2 class="font-bold text-base mb-4">Daftar Order Aktif & Terbaru</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b border-bengkel-hover text-xs uppercase">
                        <tr>
                            <th class="py-2 pr-3">No. Order</th>
                            <th class="py-2 pr-3">Pelanggan</th>
                            <th class="py-2 pr-3">Kendaraan</th>
                            <th class="py-2 pr-3">Status</th>
                            <th class="py-2 pr-3">Total</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-bengkel-hover/60">
                        @forelse ($orderTerbaru as $order)
                            <tr class="hover:bg-bengkel-hover/30">
                                <td class="py-2.5 pr-3 font-semibold">{{ $order->nomor_order }}</td>
                                <td class="py-2.5 pr-3">{{ $order->customer->nama }}</td>
                                <td class="py-2.5 pr-3">{{ $order->vehicle->plat_nomor }}</td>
                                <td class="py-2.5 pr-3"><x-status-badge :status="$order->status" /></td>
                                <td class="py-2.5 pr-3">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                                <td class="py-2.5 flex flex-wrap gap-2">
                                    <a href="{{ route('orders.show', $order) }}" class="px-2.5 py-1 rounded bg-bengkel-primary text-xs font-semibold">Detail</a>
                                    @if ($order->isPaid())
                                        <a href="{{ route('struk.show', $order) }}" target="_blank" class="px-2.5 py-1 rounded bg-emerald-200 text-emerald-900 text-xs font-semibold">Cetak Struk</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-4 text-center">Belum ada order.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- DASHBOARD MEKANIK --}}
    @elseif ($user->isMekanik())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase opacity-80">Tugas Aktif Anda</p>
                <p class="text-3xl font-bold mt-2">{{ $tugasAktif->count() }}</p>
            </div>
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <p class="text-xs font-bold uppercase opacity-80">Selesai Hari Ini</p>
                <p class="text-3xl font-bold mt-2">{{ $selesaiHariIni }}</p>
            </div>
        </div>

        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
            <h2 class="font-bold text-base mb-4">Daftar Tugas Servis</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($tugasAktif as $order)
                    <div class="bg-bengkel-bg border border-bengkel-hover rounded-xl p-4 flex flex-col justify-between gap-3">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold">{{ $order->vehicle->plat_nomor }}</span>
                                <x-status-badge :status="$order->status" />
                            </div>
                            <p class="text-xs mt-0.5">{{ $order->vehicle->merek }} {{ $order->vehicle->tipe }} &bull; {{ $order->customer->nama }}</p>
                            <p class="text-sm mt-2 bg-bengkel-card p-2.5 rounded-lg border border-bengkel-hover">
                                <span class="font-semibold">Keluhan:</span> {{ $order->keluhan }}
                            </p>
                        </div>
                        <a href="{{ route('orders.show', $order) }}" class="text-center py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">
                            Buka & Input Pengerjaan
                        </a>
                    </div>
                @empty
                    <p class="text-sm">Tidak ada tugas servis aktif saat ini.</p>
                @endforelse
            </div>
        </div>

    {{-- DASHBOARD PELANGGAN --}}
    @else
        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
            <h2 class="font-bold text-base mb-3">Kendaraan Terdaftar</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($vehicles as $vehicle)
                    @php $lastOrder = $vehicle->serviceOrders->first(); @endphp
                    <div class="bg-bengkel-bg border border-bengkel-hover rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-base">{{ $vehicle->plat_nomor }}</span>
                            @if ($lastOrder)
                                <x-status-badge :status="$lastOrder->status" />
                            @endif
                        </div>
                        <p class="text-sm mt-1">{{ $vehicle->merek }} {{ $vehicle->tipe }} ({{ $vehicle->tahun }})</p>
                        @if ($lastOrder)
                            <p class="text-xs mt-2">Order Terakhir: <a href="{{ route('orders.show', $lastOrder) }}" class="font-semibold underline">{{ $lastOrder->nomor_order }}</a></p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm">Belum ada data kendaraan yang terhubung dengan akun Anda.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
            <h2 class="font-bold text-base mb-3">Riwayat Servis Terbaru</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b border-bengkel-hover text-xs uppercase">
                        <tr>
                            <th class="py-2 pr-3">No. Order</th>
                            <th class="py-2 pr-3">Tanggal</th>
                            <th class="py-2 pr-3">Kendaraan</th>
                            <th class="py-2 pr-3">Status</th>
                            <th class="py-2">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-bengkel-hover/60">
                        @forelse ($riwayatOrder as $order)
                            <tr>
                                <td class="py-2.5 pr-3 font-semibold"><a href="{{ route('orders.show', $order) }}" class="underline">{{ $order->nomor_order }}</a></td>
                                <td class="py-2.5 pr-3">{{ $order->tanggal_masuk->format('d/m/Y') }}</td>
                                <td class="py-2.5 pr-3">{{ $order->vehicle->plat_nomor }}</td>
                                <td class="py-2.5 pr-3"><x-status-badge :status="$order->status" /></td>
                                <td class="py-2.5">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-center">Belum ada riwayat servis.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-app-layout>
