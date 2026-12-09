<x-app-layout>
    <x-slot name="header">{{ $mechanic->exists ? 'Edit Mekanik' : 'Tambah Mekanik' }}</x-slot>

    <div class="max-w-xl bg-bengkel-card border border-bengkel-hover rounded-xl p-6 shadow-sm">
        <form method="POST" action="{{ $mechanic->exists ? route('mechanics.update', $mechanic) : route('mechanics.store') }}" class="space-y-4">
            @csrf
            @if ($mechanic->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-semibold mb-1">Nama Mekanik</label>
                <input type="text" name="nama" value="{{ old('nama', $mechanic->nama) }}" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('nama') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Nomor Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $mechanic->telepon) }}" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('telepon') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Spesialisasi</label>
                <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $mechanic->spesialisasi) }}" placeholder="Contoh: Mesin & Tune Up" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('spesialisasi') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Hubungkan ke Akun User Mekanik (Opsional)</label>
                <select name="user_id" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    <option value="">-- Tidak dihubungkan --</option>
                    @foreach ($mekanikUsers as $u)
                        <option value="{{ $u->id }}" @selected(old('user_id', $mechanic->user_id) == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
                @error('user_id') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="status_aktif" name="status_aktif" value="1" @checked(old('status_aktif', $mechanic->status_aktif)) class="rounded border-bengkel-hover text-bengkel-primary focus:ring-bengkel-primary">
                <label for="status_aktif" class="text-sm font-semibold">Mekanik Aktif</label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">Simpan</button>
                <a href="{{ route('mechanics.index') }}" class="px-4 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
