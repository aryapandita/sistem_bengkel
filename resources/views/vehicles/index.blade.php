<x-app-layout>
    <x-slot name="header">Data Kendaraan</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-table-search :action="route('vehicles.index')" :search="$search" placeholder="Cari plat nomor, merek, tipe, atau pemilik..." />
        <a href="{{ route('vehicles.create') }}" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm shadow-sm transition">
            + Tambah Kendaraan
        </a>
    </div>

    <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Plat Nomor</th>
                        <th class="px-4 py-3">Kendaraan</th>
                        <th class="px-4 py-3">Tahun</th>
                        <th class="px-4 py-3">No. Rangka</th>
                        <th class="px-4 py-3">Pemilik</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($vehicles as $item)
                        <tr class="hover:bg-bengkel-hover/30">
                            <td class="px-4 py-3 font-bold">{{ $item->plat_nomor }}</td>
                            <td class="px-4 py-3">{{ $item->merek }} {{ $item->tipe }}</td>
                            <td class="px-4 py-3">{{ $item->tahun }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $item->nomor_rangka ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->customer->nama }}</td>
                            <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('vehicles.show', $item) }}" class="inline-block px-3 py-1 rounded bg-bengkel-bg border border-bengkel-primary text-xs font-semibold">Riwayat</a>
                                <a href="{{ route('vehicles.edit', $item) }}" class="inline-block px-3 py-1 rounded bg-bengkel-primary text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('vehicles.destroy', $item) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded bg-rose-100 text-rose-800 border border-rose-300 text-xs font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center">Belum ada data kendaraan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-bengkel-hover">{{ $vehicles->links() }}</div>
    </div>
</x-app-layout>
