<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\ServiceOrder;
use App\Models\SparePart;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $data = [
                'totalPelanggan' => Customer::count(),
                'totalKendaraan' => Vehicle::count(),
                'orderAktif' => ServiceOrder::whereIn('status', [
                    ServiceOrder::STATUS_ANTRE,
                    ServiceOrder::STATUS_DIKERJAKAN,
                    ServiceOrder::STATUS_SELESAI,
                ])->count(),
                'pendapatanHariIni' => Payment::where('status', Payment::STATUS_LUNAS)
                    ->whereDate('tanggal_bayar', today())
                    ->sum('total_tagihan'),
                'pendapatanBulanIni' => Payment::where('status', Payment::STATUS_LUNAS)
                    ->whereYear('tanggal_bayar', now()->year)
                    ->whereMonth('tanggal_bayar', now()->month)
                    ->sum('total_tagihan'),
                'stokMenipis' => SparePart::whereColumn('stok', '<=', 'stok_minimum')
                    ->orderBy('stok')
                    ->take(5)
                    ->get(),
                'orderTerbaru' => ServiceOrder::with(['customer', 'vehicle', 'mechanic', 'payment'])
                    ->latest('tanggal_masuk')
                    ->take(6)
                    ->get(),
            ];

            return view('dashboard', $data);
        }

        if ($user->isKasir()) {
            $data = [
                'orderAntre' => ServiceOrder::where('status', ServiceOrder::STATUS_ANTRE)->count(),
                'orderDikerjakan' => ServiceOrder::where('status', ServiceOrder::STATUS_DIKERJAKAN)->count(),
                'belumLunas' => Payment::where('status', Payment::STATUS_BELUM_LUNAS)
                    ->whereHas('serviceOrder', fn ($q) => $q->where('status', '!=', ServiceOrder::STATUS_DIBATALKAN))
                    ->count(),
                'pendapatanHariIni' => Payment::where('status', Payment::STATUS_LUNAS)
                    ->whereDate('tanggal_bayar', today())
                    ->sum('total_tagihan'),
                'orderTerbaru' => ServiceOrder::with(['customer', 'vehicle', 'mechanic', 'payment'])
                    ->where('status', '!=', ServiceOrder::STATUS_DIBATALKAN)
                    ->latest('tanggal_masuk')
                    ->take(8)
                    ->get(),
            ];

            return view('dashboard', $data);
        }

        if ($user->isMekanik()) {
            $mechanicId = $user->mechanic?->id;

            $tugasAktif = ServiceOrder::with(['customer', 'vehicle', 'payment'])
                ->when($mechanicId, fn ($q) => $q->where('mechanic_id', $mechanicId))
                ->whereIn('status', [ServiceOrder::STATUS_ANTRE, ServiceOrder::STATUS_DIKERJAKAN])
                ->orderByRaw("FIELD(status, 'Dikerjakan', 'Antre')")
                ->latest('tanggal_masuk')
                ->get();

            $selesaiHariIni = ServiceOrder::when($mechanicId, fn ($q) => $q->where('mechanic_id', $mechanicId))
                ->whereIn('status', [ServiceOrder::STATUS_SELESAI, ServiceOrder::STATUS_DIAMBIL])
                ->whereDate('tanggal_selesai', today())
                ->count();

            return view('dashboard', [
                'tugasAktif' => $tugasAktif,
                'selesaiHariIni' => $selesaiHariIni,
            ]);
        }

        // Pelanggan
        $customer = $user->customer;
        $vehicles = $customer
            ? $customer->vehicles()->with(['serviceOrders' => fn ($q) => $q->latest('tanggal_masuk')->with('payment')])->get()
            : collect();

        $riwayatOrder = $customer
            ? $customer->serviceOrders()->with(['vehicle', 'mechanic', 'payment'])->latest('tanggal_masuk')->take(10)->get()
            : collect();

        return view('dashboard', [
            'customer' => $customer,
            'vehicles' => $vehicles,
            'riwayatOrder' => $riwayatOrder,
        ]);
    }
}
