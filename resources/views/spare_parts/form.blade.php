<x-app-layout>
    <x-slot name="header">{{ $sparePart->exists ? 'Edit Sparepart' : 'Tambah Sparepart' }}</x-slot>

    <div class="max-w-xl bg-bengkel-card border border-bengkel-hover rounded-xl p-6 shadow-sm">
        <form method="POST" action="{{ $sparePart->exists ? route('spare-parts.update', $sparePart) : route('spare-parts.store') }}" class="space-y-4">
            @csrf
            @if ($sparePart->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Kode Sparepart</label>
                    <input type="text" name="kode" value="{{ old('kode', $sparePart->kode) }}" required placeholder="SPR-001" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm uppercase font-mono">
                    @error('kode') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Satuan</label>
                    <input type="text" name="satuan" value="{{ old('satuan', $sparePart->satuan) }}" required placeholder="pcs / botol / set" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    @error('satuan') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Nama Sparepart</label>
                <input type="text" name="nama" value="{{ old('nama', $sparePart->nama) }}" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('nama') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" value="{{ old('harga_beli', (int) $sparePart->harga_beli) }}" min="0" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    @error('harga_beli') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" value="{{ old('harga_jual', (int) $sparePart->harga_jual) }}" min="0" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    @error('harga_jual') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Stok Saat Ini</label>
                    <input type="number" name="stok" value="{{ old('stok', $sparePart->stok) }}" min="0" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    @error('stok') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Stok Minimum</label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $sparePart->stok_minimum) }}" min="0" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    @error('stok_minimum') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">Simpan</button>
                <a href="{{ route('spare-parts.index') }}" class="px-4 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
