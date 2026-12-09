<x-app-layout>
    <x-slot name="header">{{ $user->exists ? 'Edit User' : 'Tambah User' }}</x-slot>

    <div class="max-w-xl bg-bengkel-card border border-bengkel-hover rounded-xl p-6 shadow-sm">
        <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="space-y-4">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            <div>
                <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('name') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('email') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Role</label>
                <select name="role" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    @foreach (['admin' => 'Admin', 'kasir' => 'Kasir', 'mekanik' => 'Mekanik', 'pelanggan' => 'Pelanggan'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('role', $user->role) === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">
                    Password {{ $user->exists ? '(Kosongkan jika tidak diubah)' : '' }}
                </label>
                <input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                @error('password') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }} class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm transition">
                    Simpan
                </button>
                <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
