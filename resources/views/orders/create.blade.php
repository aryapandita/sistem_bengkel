<x-app-layout>
    <x-slot name="header">Buat Order Servis Baru</x-slot>

    @php
        $vehicleData = $vehicles->map(fn ($v) => [
            'id' => $v->id,
            'customer_id' => $v->customer_id,
            'label' => "{$v->plat_nomor} — {$v->merek} {$v->tipe} ({$v->customer->nama})",
        ])->values();
    @endphp

    <div class="max-w-2xl bg-bengkel-card border border-bengkel-hover rounded-xl p-6 shadow-sm"
         x-data="{
            customerId: '{{ old('customer_id', '') }}',
            vehicleId: '{{ old('vehicle_id', '') }}',
            vehicleSearch: '',
            vehicles: {{ Js::from($vehicleData) }},
            get filteredVehicles() {
                return this.vehicles.filter(v => {
                    const matchCustomer = !this.customerId || String(v.customer_id) === String(this.customerId);
                    const matchSearch = !this.vehicleSearch || v.label.toLowerCase().includes(this.vehicleSearch.toLowerCase());
                    return matchCustomer && matchSearch;
                });
            },
            onVehicleChange() {
                const selected = this.vehicles.find(v => String(v.id) === String(this.vehicleId));
                if (selected) {
                    this.customerId = String(selected.customer_id);
                }
            }
         }">
        <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold mb-1">Pelanggan</label>
                <select name="customer_id" x-model="customerId" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->nama }} ({{ $c->telepon }})</option>
                    @endforeach
                </select>
                @error('customer_id') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Cari & Pilih Kendaraan</label>
                <input type="text" x-model="vehicleSearch" placeholder="Ketik plat nomor atau merek kendaraan..." class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm mb-2">
                <select name="vehicle_id" x-model="vehicleId" @change="onVehicleChange()" required class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    <option value="">-- Pilih Kendaraan --</option>
                    <template x-for="v in filteredVehicles" :key="v.id">
                        <option :value="v.id" x-text="v.label" :selected="String(v.id) === String(vehicleId)"></option>
                    </template>
                </select>
                @error('vehicle_id') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Mekanik Penanggung Jawab (Opsional)</label>
                <select name="mechanic_id" class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">
                    <option value="">-- Ditentukan Nanti --</option>
                    @foreach ($mechanics as $m)
                        <option value="{{ $m->id }}" @selected(old('mechanic_id') == $m->id)>{{ $m->nama }} ({{ $m->spesialisasi ?? 'Umum' }})</option>
                    @endforeach
                </select>
                @error('mechanic_id') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Keluhan Pelanggan</label>
                <textarea name="keluhan" rows="3" required placeholder="Jelaskan keluhan kendaraan..." class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-sm">{{ old('keluhan') }}</textarea>
                @error('keluhan') <p class="text-xs text-rose-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover font-semibold text-sm shadow-sm transition">
                    Buat Order Servis
                </button>
                <a href="{{ route('orders.index') }}" class="px-4 py-2.5 rounded-lg bg-bengkel-bg border border-bengkel-hover text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
