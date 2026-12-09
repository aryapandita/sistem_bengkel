<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SparePartController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $spareParts = SparePart::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('spare_parts.index', compact('spareParts', 'search'));
    }

    public function create(): View
    {
        return view('spare_parts.form', [
            'sparePart' => new SparePart(['satuan' => 'pcs', 'stok' => 0, 'stok_minimum' => 5]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', 'unique:spare_parts,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ]);

        $validated['kode'] = strtoupper(trim($validated['kode']));
        SparePart::create($validated);

        return redirect()->route('spare-parts.index')->with('success', 'Data sparepart berhasil ditambahkan.');
    }

    public function edit(SparePart $sparePart): View
    {
        return view('spare_parts.form', compact('sparePart'));
    }

    public function update(Request $request, SparePart $sparePart): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique('spare_parts', 'kode')->ignore($sparePart->id)],
            'nama' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ]);

        $validated['kode'] = strtoupper(trim($validated['kode']));
        $sparePart->update($validated);

        return redirect()->route('spare-parts.index')->with('success', 'Data sparepart berhasil diperbarui.');
    }

    public function destroy(SparePart $sparePart): RedirectResponse
    {
        $sparePart->delete();

        return redirect()->route('spare-parts.index')->with('success', 'Data sparepart berhasil dihapus.');
    }
}
