<x-app-layout>
    <x-slot name="header">Kelola User</x-slot>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-table-search :action="route('users.index')" :search="$search" placeholder="Cari nama, email, atau role..." />
        <a href="{{ route('users.create') }}" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover text-bengkel-text font-semibold text-sm shadow-sm transition">
            + Tambah User
        </a>
    </div>

    <div class="bg-bengkel-card border border-bengkel-hover rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-bengkel-hover/50 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bengkel-hover/60">
                    @forelse ($users as $item)
                        <tr class="hover:bg-bengkel-hover/30">
                            <td class="px-4 py-3 font-semibold">{{ $item->name }}</td>
                            <td class="px-4 py-3">{{ $item->email }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-bengkel-bg border border-bengkel-hover">
                                    {{ $item->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('users.edit', $item) }}" class="inline-block px-3 py-1 rounded bg-bengkel-primary text-xs font-semibold">Edit</a>
                                @if (auth()->id() !== $item->id)
                                    <form method="POST" action="{{ route('users.destroy', $item) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 rounded bg-rose-100 text-rose-800 border border-rose-300 text-xs font-semibold">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center">Tidak ada data user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-bengkel-hover">{{ $users->links() }}</div>
    </div>
</x-app-layout>
