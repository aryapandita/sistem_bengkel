<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $vehicles = Vehicle::with('customer')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('plat_nomor', 'like', "%{$search}%")
                    ->orWhere('merek', 'like', "%{$search}%")
                    ->orWhere('tipe', 'like', "%{$search}%")
                    ->orWhere('nomor_rangka', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('vehicles.index', compact('vehicles', 'search'));
    }

    public function create(): View
    {
        $customers = Customer::orderBy('nama')->get();

        return view('vehicles.form', [
            'vehicle' => new Vehicle(),
            'customers' => $customers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'plat_nomor' => ['required', 'string', 'max:20', 'unique:vehicles,plat_nomor'],
            'merek' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'nomor_rangka' => ['nullable', 'string', 'max:100', 'unique:vehicles,nomor_rangka'],
            'warna' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['plat_nomor'] = strtoupper(trim($validated['plat_nomor']));

        Vehicle::create($validated);

        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function show(Vehicle $vehicle): View
    {
        $vehicle->load('customer');
        $orders = $vehicle->serviceOrders()
            ->with(['mechanic', 'items', 'payment'])
            ->latest('tanggal_masuk')
            ->paginate(10);

        $lastOilChange = $vehicle->lastOilChangeDate();

        return view('vehicles.show', compact('vehicle', 'orders', 'lastOilChange'));
    }

    public function edit(Vehicle $vehicle): View
    {
        $customers = Customer::orderBy('nama')->get();

        return view('vehicles.form', compact('vehicle', 'customers'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'plat_nomor' => ['required', 'string', 'max:20', Rule::unique('vehicles', 'plat_nomor')->ignore($vehicle->id)],
            'merek' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'nomor_rangka' => ['nullable', 'string', 'max:100', Rule::unique('vehicles', 'nomor_rangka')->ignore($vehicle->id)],
            'warna' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['plat_nomor'] = strtoupper(trim($validated['plat_nomor']));

        $vehicle->update($validated);

        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
