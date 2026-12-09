<x-app-layout>
    <x-slot name="header">Data Pelanggan</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-table-search :action="route('customers.index')" :search="$search" placeholder="Cari nama, telepon, atau alamat..." />
        <a href="{{ route('customers.create') }}" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm shadow-sm transition">
            + Tambah Pelanggan
        </a>
    </div>

    <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Telepon</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3">Jumlah Unit</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($customers as $item)
                        <tr class="hover:bg-bengkel-hover/30">
                            <td class="px-4 py-3 font-semibold">{{ $item->nama }}</td>
                            <td class="px-4 py-3">{{ $item->telepon }}</td>
                            <td class="px-4 py-3">{{ $item->alamat ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->vehicles_count }} kendaraan</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('customers.edit', $item) }}" class="inline-block px-3 py-1 rounded bg-bengkel-primary text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('customers.destroy', $item) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded bg-rose-100 text-rose-800 border border-rose-300 text-xs font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center">Belum ada data pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-bengkel-hover">{{ $customers->links() }}</div>
    </div>
</x-app-layout>
