<x-app-layout>
    <x-slot name="header">Detail Order {{ $order->nomor_order }}</x-slot>

    @php
        $user = auth()->user();
        $canEdit = $user->can('update', $order) && ! $order->isPaid() && $order->status !== 'Dibatalkan';
        $nextStatus = match ($order->status) {
            'Antre' => 'Dikerjakan',
            'Dikerjakan' => 'Selesai',
            'Selesai' => 'Diambil',
            default => null,
        };
    @endphp

    {{-- Header Aksi Cepat --}}
    <div class="flex flex-wrap items-center justify-between gap-3 bg-bengkel-card border border-bengkel-hover rounded-xl p-4 shadow-sm">
        <div class="flex flex-wrap items-center gap-3">
            <span class="font-bold text-lg">{{ $order->nomor_order }}</span>
            <x-status-badge :status="$order->status" />
            <x-status-badge :status="$order->payment?->status ?? 'Belum Lunas'" />
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Ubah Status Satu Klik --}}
            @if ($nextStatus && $user->can('update', $order) && $order->status !== 'Dibatalkan')
                <form method="POST" action="{{ route('orders.status', $order) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $nextStatus }}">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm shadow-sm transition">
                        Ubah ke: {{ $nextStatus }} &rarr;
                    </button>
                </form>
            @endif

            @if ($user->hasRole(['admin', 'kasir']) && $order->status !== 'Dibatalkan')
                <a href="{{ route('orders.nota', $order) }}" target="_blank" class="px-3.5 py-2 rounded-lg bg-bengkel-bg border border-bengkel-primary font-semibold text-sm hover:bg-bengkel-hover transition">
                    Cetak Nota PDF
                </a>
            @endif

            @if ($order->isPaid() && $user->hasRole(['admin', 'kasir']))
                <a href="{{ route('struk.show', $order) }}" target="_blank" class="px-3.5 py-2 rounded-lg bg-emerald-200 text-emerald-900 border border-emerald-400 font-semibold text-sm hover:bg-emerald-300 transition">
                    Cetak Struk 80mm
                </a>
            @endif

            @if ($user->can('cancel', $order))
                <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan order ini? Semua stok sparepart yang sudah dipakai akan dikembalikan.')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-100 text-rose-800 border border-rose-300 font-semibold text-sm">
                        Batalkan Order
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Kolom Kiri: Info Order & Item Pengerjaan --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs opacity-75">Pelanggan</p>
                        <p class="font-bold">{{ $order->customer->nama }}</p>
                        <p class="text-xs">{{ $order->customer->telepon }}</p>
                    </div>
                    <div>
                        <p class="text-xs opacity-75">Kendaraan</p>
                        <p class="font-bold">{{ $order->vehicle->plat_nomor }} &mdash; {{ $order->vehicle->merek }} {{ $order->vehicle->tipe }}</p>
                        <a href="{{ route('vehicles.show', $order->vehicle) }}" class="text-xs underline font-semibold">Lihat Riwayat Kendaraan</a>
                    </div>
                    <div>
                        <p class="text-xs opacity-75">Tanggal Masuk</p>
                        <p class="font-semibold">{{ $order->tanggal_masuk->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs opacity-75">Mekanik</p>
                        <p class="font-semibold">{{ $order->mechanic?->nama ?? 'Belum ditugaskan' }}</p>
                    </div>
                </div>
                <div class="mt-4 p-3 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">
                    <span class="font-semibold">Keluhan:</span> {{ $order->keluhan }}
                </div>

                @if ($user->can('update', $order) && $order->status !== 'Dibatalkan')
                    <form method="POST" action="{{ route('orders.status', $order) }}" class="mt-4 pt-4 border-t border-bengkel-hover grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs font-semibold mb-1">Status</label>
                            <select name="status" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                                @foreach (['Antre', 'Dikerjakan', 'Selesai', 'Diambil'] as $st)
                                    <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if ($user->hasRole(['admin', 'kasir']))
                            <div>
                                <label class="block text-xs font-semibold mb-1">Mekanik</label>
                                <select name="mechanic_id" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                                    <option value="">-- Pilih Mekanik --</option>
                                    @foreach ($mechanics as $m)
                                        <option value="{{ $m->id }}" @selected($order->mechanic_id == $m->id)>{{ $m->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div>
                            <label class="block text-xs font-semibold mb-1">Catatan Mekanik</label>
                            <input type="text" name="catatan_mekanik" value="{{ $order->catatan_mekanik }}" placeholder="Catatan pengerjaan..." class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                        </div>
                        <div class="sm:col-span-3">
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover text-xs font-semibold">Simpan Perubahan Status</button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Form Tambah Jasa / Sparepart --}}
            @if ($canEdit)
                <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm" x-data="{ type: 'service' }">
                    <h2 class="font-bold text-base mb-3">Tambah Jasa / Sparepart</h2>
                    <form method="POST" action="{{ route('orders.items.store', $order) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold mb-1">Jenis</label>
                            <select name="item_type" x-model="type" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                                <option value="service">Jasa Servis</option>
                                <option value="spare_part">Sparepart</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2" x-show="type === 'service'">
                            <label class="block text-xs font-semibold mb-1">Pilih Jasa</label>
                            <select name="service_id" :disabled="type !== 'service'" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                                @foreach ($services as $srv)
                                    <option value="{{ $srv->id }}">{{ $srv->nama }} (Rp {{ number_format($srv->harga_standar, 0, ',', '.') }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2" x-show="type === 'spare_part'" style="display: none;">
                            <label class="block text-xs font-semibold mb-1">Pilih Sparepart</label>
                            <select name="spare_part_id" :disabled="type !== 'spare_part'" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                                @foreach ($spareParts as $sp)
                                    <option value="{{ $sp->id }}">{{ $sp->nama }} (Stok: {{ $sp->stok }} &bull; Rp {{ number_format($sp->harga_jual, 0, ',', '.') }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Qty</label>
                            <div class="flex gap-2">
                                <input type="number" name="qty" value="1" min="1" required class="w-20 rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                                <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover text-sm font-semibold">Tambah</button>
                            </div>
                        </div>
                    </form>
                </div>
            @endif

            {{-- Tabel Item Pengerjaan --}}
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-bengkel-hover font-bold">Rincian Jasa & Sparepart</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-bengkel-hover/50 text-xs uppercase">
                            <tr>
                                <th class="px-4 py-2.5">Item</th>
                                <th class="px-4 py-2.5">Tipe</th>
                                <th class="px-4 py-2.5 text-center">Qty</th>
                                <th class="px-4 py-2.5 text-right">Harga</th>
                                <th class="px-4 py-2.5 text-right">Subtotal</th>
                                @if ($canEdit) <th class="px-4 py-2.5 text-right">Aksi</th> @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-bengkel-hover/60">
                            @forelse ($order->items as $item)
                                <tr>
                                    <td class="px-4 py-2.5 font-semibold">{{ $item->nama_item }}</td>
                                    <td class="px-4 py-2.5 text-xs">{{ $item->item_type === 'service' ? 'Jasa' : 'Sparepart' }}</td>
                                    <td class="px-4 py-2.5 text-center">{{ $item->qty }}</td>
                                    <td class="px-4 py-2.5 text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2.5 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    @if ($canEdit)
                                        <td class="px-4 py-2.5 text-right">
                                            <form method="POST" action="{{ route('orders.items.destroy', [$order, $item]) }}" onsubmit="return confirm('Hapus item ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded bg-rose-100 text-rose-800 text-xs font-semibold">Hapus</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-5 text-center">Belum ada jasa atau sparepart yang ditambahkan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Ringkasan Biaya & Pembayaran --}}
        <div class="space-y-5">
            <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm space-y-3 text-sm">
                <h2 class="font-bold text-base border-b border-bengkel-hover pb-2">Ringkasan Biaya</h2>
                <div class="flex justify-between"><span>Total Jasa</span><strong>Rp {{ number_format($order->total_jasa, 0, ',', '.') }}</strong></div>
                <div class="flex justify-between"><span>Total Sparepart</span><strong>Rp {{ number_format($order->total_sparepart, 0, ',', '.') }}</strong></div>
                <div class="flex justify-between"><span>Diskon</span><strong>Rp {{ number_format($order->diskon, 0, ',', '.') }}</strong></div>
                <div class="flex justify-between text-base font-bold pt-2 border-t border-bengkel-hover">
                    <span>Total Bayar</span>
                    <span>Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
                </div>

                @if ($order->payment && $order->isPaid())
                    <div class="mt-3 p-3 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-900 space-y-1 text-xs">
                        <p class="font-bold uppercase">Pembayaran Lunas</p>
                        <p>Metode: {{ $order->payment->metode_bayar }}</p>
                        <p>Dibayar: Rp {{ number_format($order->payment->jumlah_bayar, 0, ',', '.') }}</p>
                        @if ($order->payment->metode_bayar === 'Tunai')
                            <p>Kembalian: Rp {{ number_format($order->payment->kembalian, 0, ',', '.') }}</p>
                        @endif
                        <p>Kasir: {{ $order->payment->user?->name ?? '-' }}</p>
                        <p>Tanggal: {{ $order->payment->tanggal_bayar?->format('d/m/Y H:i') }}</p>
                    </div>
                @elseif ($user->can('pay', $order))
                    <form method="POST" action="{{ route('payments.process', $order) }}" class="mt-3 pt-3 border-t border-bengkel-hover space-y-3"
                          x-data="{
                            metode: 'Tunai',
                            diskon: {{ (int) $order->diskon }},
                            gross: {{ (int) ($order->total_jasa + $order->total_sparepart) }},
                            get net() { return Math.max(0, this.gross - (Number(this.diskon) || 0)); }
                          }">
                        @csrf
                        <h3 class="font-bold">Proses Pembayaran</h3>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Diskon (Rp)</label>
                            <input type="number" name="diskon" x-model="diskon" min="0" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Metode Bayar</label>
                            <select name="metode_bayar" x-model="metode" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                                <option value="Tunai">Tunai</option>
                                <option value="Transfer">Transfer</option>
                                <option value="QRIS">QRIS</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Jumlah Bayar (Rp)</label>
                            <input type="number" name="jumlah_bayar" :value="net" min="0" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                            <p class="text-[11px] opacity-80 mt-1">Tagihan bersih: Rp <span x-text="net.toLocaleString('id-ID')"></span></p>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-bold text-sm shadow-sm transition">
                            Bayar & Tandai Lunas
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
