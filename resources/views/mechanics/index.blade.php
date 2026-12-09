<x-app-layout>
    <x-slot name="header">Data Mekanik</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-table-search :action="route('mechanics.index')" :search="$search" placeholder="Cari nama, telepon, atau spesialisasi..." />
        <a href="{{ route('mechanics.create') }}" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm shadow-sm transition">
            + Tambah Mekanik
        </a>
    </div>

    <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama Mekanik</th>
                        <th class="px-4 py-3">Telepon</th>
                        <th class="px-4 py-3">Spesialisasi</th>
                        <th class="px-4 py-3">Akun Login</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($mechanics as $item)
                        <tr class="hover:bg-bengkel-hover/30">
                            <td class="px-4 py-3 font-semibold">{{ $item->nama }}</td>
                            <td class="px-4 py-3">{{ $item->telepon }}</td>
                            <td class="px-4 py-3">{{ $item->spesialisasi ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->user?->email ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->status_aktif ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-rose-100 text-rose-800 border border-rose-300' }}">
                                    {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('mechanics.edit', $item) }}" class="inline-block px-3 py-1 rounded bg-bengkel-primary text-xs font-semibold">Edit</a>
                                <form method="POST" action="{{ route('mechanics.destroy', $item) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus mekanik ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 rounded bg-rose-100 text-rose-800 border border-rose-300 text-xs font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center">Belum ada data mekanik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-bengkel-hover">{{ $mechanics->links() }}</div>
    </div>
</x-app-layout>
