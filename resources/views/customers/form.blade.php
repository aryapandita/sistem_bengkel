<x-app-layout>
    <x-slot name="header">{{ $customer->exists ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}</x-slot>

    <div class="max-w-xl bg-bengkel-card border border-bengkel-hover rounded-xl p-6 shadow-sm">
        <form method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" class="space-y-4">
            @csrf
            @if ($customer->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-semibold mb-1">Nama Pelanggan</label>
                <input type="text" name="nama" value="{{ old('nama', $customer->nama) }}" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('nama') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Telepon / WhatsApp</label>
                <input type="text" name="telepon" value="{{ old('telepon', $customer->telepon) }}" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('telepon') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Email (Opsional)</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('email') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Alamat</label>
                <textarea name="alamat" rows="2" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">{{ old('alamat', $customer->alamat) }}</textarea>
                @error('alamat') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Akun Login Pelanggan (Opsional)</label>
                <select name="user_id" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    <option value="">-- Tidak dihubungkan --</option>
                    @foreach ($pelangganUsers as $u)
                        <option value="{{ $u->id }}" @selected(old('user_id', $customer->user_id) == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">Simpan</button>
                <a href="{{ route('customers.index') }}" class="px-4 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
