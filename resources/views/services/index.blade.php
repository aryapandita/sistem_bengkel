<x-app-layout>
    <x-slot name="header">Data Jasa Servis</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-table-search :action="route('services.index')" :search="$search" placeholder="Cari kode, nama jasa, atau kategori..." />
        <a href="{{ route('services.create') }}" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm shadow-sm transition">
            + Tambah Jasa
        </a>
    </div>

    <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Jasa</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Harga Standar</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($services as $item)
                        <tr class="hover:bg-bengkel-hover/30">
                            <td class="px-4 py-3 font-mono font-bold">{{ $item->kode }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $item->nama }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-bengkel-bg border border-bengkel-hover">{{ $item->kategori }}</span>
                            </td>
                            <td class="px-4 py-3">Rp {{ number_format($item->harga_standar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('services.edit', $item) }}" class="inline-block px-3 py-1 rounded bg-bengkel-primary text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('services.destroy', $item) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus jasa servis ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded bg-rose-100 text-rose-800 border border-rose-300 text-xs font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center">Belum ada data jasa servis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-bengkel-hover">{{ $services->links() }}</div>
    </div>
</x-app-layout>
