<x-app-layout>
    <x-slot name="header">{{ $service->exists ? 'Edit Jasa Servis' : 'Tambah Jasa Servis' }}</x-slot>

    <div class="max-w-xl bg-bengkel-card border border-bengkel-hover rounded-xl p-6 shadow-sm">
        <form method="POST" action="{{ $service->exists ? route('services.update', $service) : route('services.store') }}" class="space-y-4">
            @csrf
            @if ($service->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Kode Jasa</label>
                    <input type="text" name="kode" value="{{ old('kode', $service->kode) }}" required placeholder="JSA-001" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm uppercase font-mono">
                    @error('kode') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Kategori</label>
                    <select name="kategori" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                        @foreach ($kategories as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori', $service->kategori) === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Nama Jasa Servis</label>
                <input type="text" name="nama" value="{{ old('nama', $service->nama) }}" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('nama') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Harga Standar (Rp)</label>
                <input type="number" name="harga_standar" value="{{ old('harga_standar', (int) $service->harga_standar) }}" min="0" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('harga_standar') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" rows="2" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">{{ old('deskripsi', $service->deskripsi) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">Simpan</button>
                <a href="{{ route('services.index') }}" class="px-4 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
