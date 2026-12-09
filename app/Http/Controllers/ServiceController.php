<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $services = Service::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            })
            ->orderBy('kode')
            ->paginate(10)
            ->withQueryString();

        return view('services.index', compact('services', 'search'));
    }

    public function create(): View
    {
        return view('services.form', [
            'service' => new Service(),
            'kategories' => Service::KATEGORI_LIST,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', 'unique:services,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga_standar' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $validated['kode'] = strtoupper(trim($validated['kode']));
        Service::create($validated);

        return redirect()->route('services.index')->with('success', 'Jasa servis berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('services.form', [
            'service' => $service,
            'kategories' => Service::KATEGORI_LIST,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique('services', 'kode')->ignore($service->id)],
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'harga_standar' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $validated['kode'] = strtoupper(trim($validated['kode']));
        $service->update($validated);

        return redirect()->route('services.index')->with('success', 'Jasa servis berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('services.index')->with('success', 'Jasa servis berhasil dihapus.');
    }
}
