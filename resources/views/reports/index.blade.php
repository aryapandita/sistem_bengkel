<x-app-layout>
    <x-slot name="header">Laporan Bengkel</x-slot>

    <div class="flex flex-wrap items-end justify-between gap-3 bg-bengkel-card border border-bengkel-hover rounded-xl p-4 shadow-sm">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">
                Tampilkan
            </button>
        </form>

        <a href="{{ route('reports.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank"
           class="px-4 py-2 rounded-lg bg-emerald-200 text-emerald-900 border border-emerald-400 font-semibold text-sm hover:bg-emerald-300 transition">
            Ekspor Laporan PDF
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
            <p class="text-xs font-bold uppercase opacity-75">Total Pendapatan (Lunas)</p>
            <p class="text-2xl font-bold mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
            <p class="text-xs font-bold uppercase opacity-75">Jumlah Transaksi Lunas</p>
            <p class="text-2xl font-bold mt-2">{{ $payments->count() }} transaksi</p>
        </div>
        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl p-5 shadow-sm">
            <p class="text-xs font-bold uppercase opacity-75">Sparepart Stok Menipis</p>
            <p class="text-2xl font-bold mt-2">{{ $stokMenipis->count() }} item</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Pendapatan Harian --}}
        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-bengkel-hover font-bold">Pendapatan Harian</div>
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-2.5">Tanggal</th>
                        <th class="px-4 py-2.5 text-center">Transaksi</th>
                        <th class="px-4 py-2.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($pendapatanHarian as $row)
                        <tr>
                            <td class="px-4 py-2.5">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-4 py-2.5 text-center">{{ $row->jumlah_transaksi }}</td>
                            <td class="px-4 py-2.5 text-right font-semibold">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-4 text-center">Tidak ada data pendapatan pada rentang ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pendapatan Bulanan --}}
        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-bengkel-hover font-bold">Pendapatan Bulanan</div>
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-2.5">Bulan</th>
                        <th class="px-4 py-2.5 text-center">Transaksi</th>
                        <th class="px-4 py-2.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($pendapatanBulanan as $row)
                        <tr>
                            <td class="px-4 py-2.5">{{ $row->bulan }}</td>
                            <td class="px-4 py-2.5 text-center">{{ $row->jumlah_transaksi }}</td>
                            <td class="px-4 py-2.5 text-right font-semibold">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-4 text-center">Tidak ada data bulanan pada rentang ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Sparepart Terpakai --}}
        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-bengkel-hover font-bold">Sparepart Terpakai</div>
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-2.5">Nama Sparepart</th>
                        <th class="px-4 py-2.5 text-center">Qty Terpakai</th>
                        <th class="px-4 py-2.5 text-right">Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($sparepartTerpakai as $row)
                        <tr>
                            <td class="px-4 py-2.5 font-semibold">{{ $row->nama_item }}</td>
                            <td class="px-4 py-2.5 text-center">{{ $row->total_qty }}</td>
                            <td class="px-4 py-2.5 text-right">Rp {{ number_format($row->total_nilai, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-4 text-center">Belum ada sparepart terpakai pada rentang ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Stok Di Bawah Minimum --}}
        <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-bengkel-hover font-bold">Daftar Sparepart Stok Di Bawah Minimum</div>
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-2.5">Kode</th>
                        <th class="px-4 py-2.5">Nama</th>
                        <th class="px-4 py-2.5 text-center">Stok</th>
                        <th class="px-4 py-2.5 text-center">Minimum</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($stokMenipis as $part)
                        <tr>
                            <td class="px-4 py-2.5 font-mono text-xs">{{ $part->kode }}</td>
                            <td class="px-4 py-2.5 font-semibold">{{ $part->nama }}</td>
                            <td class="px-4 py-2.5 text-center font-bold text-rose-800">{{ $part->stok }} {{ $part->satuan }}</td>
                            <td class="px-4 py-2.5 text-center">{{ $part->stok_minimum }} {{ $part->satuan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-4 text-center">Semua stok sparepart aman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
