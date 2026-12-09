<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MechanicController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $mechanics = Mechanic::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('telepon', 'like', "%{$search}%")
                    ->orWhere('spesialisasi', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('mechanics.index', compact('mechanics', 'search'));
    }

    public function create(): View
    {
        $mekanikUsers = User::where('role', User::ROLE_MEKANIK)->orderBy('name')->get();

        return view('mechanics.form', [
            'mechanic' => new Mechanic(['status_aktif' => true]),
            'mekanikUsers' => $mekanikUsers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:25'],
            'spesialisasi' => ['nullable', 'string', 'max:100'],
            'status_aktif' => ['boolean'],
        ]);

        $validated['status_aktif'] = $request->boolean('status_aktif');
        Mechanic::create($validated);

        return redirect()->route('mechanics.index')->with('success', 'Data mekanik berhasil ditambahkan.');
    }

    public function edit(Mechanic $mechanic): View
    {
        $mekanikUsers = User::where('role', User::ROLE_MEKANIK)->orderBy('name')->get();

        return view('mechanics.form', compact('mechanic', 'mekanikUsers'));
    }

    public function update(Request $request, Mechanic $mechanic): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:25'],
            'spesialisasi' => ['nullable', 'string', 'max:100'],
            'status_aktif' => ['boolean'],
        ]);

        $validated['status_aktif'] = $request->boolean('status_aktif');
        $mechanic->update($validated);

        return redirect()->route('mechanics.index')->with('success', 'Data mekanik berhasil diperbarui.');
    }

    public function destroy(Mechanic $mechanic): RedirectResponse
    {
        $mechanic->delete();

        return redirect()->route('mechanics.index')->with('success', 'Data mekanik berhasil dihapus.');
    }
}
