<x-app-layout>
    <x-slot name="header">{{ $vehicle->exists ? 'Edit Kendaraan' : 'Tambah Kendaraan' }}</x-slot>

    <div class="max-w-xl bg-bengkel-card border border-bengkel-hover rounded-xl p-6 shadow-sm">
        <form method="POST" action="{{ $vehicle->exists ? route('vehicles.update', $vehicle) : route('vehicles.store') }}" class="space-y-4">
            @csrf
            @if ($vehicle->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-semibold mb-1">Pemilik (Pelanggan)</label>
                <select name="customer_id" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}" @selected(old('customer_id', $vehicle->customer_id) == $c->id)>{{ $c->nama }} ({{ $c->telepon }})</option>
                    @endforeach
                </select>
                @error('customer_id') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Plat Nomor</label>
                    <input type="text" name="plat_nomor" value="{{ old('plat_nomor', $vehicle->plat_nomor) }}" required placeholder="D 1234 ABC" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm uppercase">
                    @error('plat_nomor') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Tahun</label>
                    <input type="number" name="tahun" value="{{ old('tahun', $vehicle->tahun ?? date('Y')) }}" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    @error('tahun') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Merek</label>
                    <input type="text" name="merek" value="{{ old('merek', $vehicle->merek) }}" required placeholder="Honda / Toyota" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    @error('merek') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Tipe / Model</label>
                    <input type="text" name="tipe" value="{{ old('tipe', $vehicle->tipe) }}" required placeholder="Vario 160 / Avanza" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    @error('tipe') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Nomor Rangka (Opsional)</label>
                    <input type="text" name="nomor_rangka" value="{{ old('nomor_rangka', $vehicle->nomor_rangka) }}" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm font-mono">
                    @error('nomor_rangka') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Warna (Opsional)</label>
                    <input type="text" name="warna" value="{{ old('warna', $vehicle->warna) }}" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">Simpan</button>
                <a href="{{ route('vehicles.index') }}" class="px-4 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
