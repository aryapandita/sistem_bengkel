<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Mechanic;
use App\Models\Payment;
use App\Models\Service;
use App\Models\ServiceOrder;
use App\Models\ServiceOrderItem;
use App\Models\SparePart;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceOrderController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ServiceOrder::class);

        $user = $request->user();
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $orders = ServiceOrder::with(['customer', 'vehicle', 'mechanic', 'payment'])
            ->when($user->isMekanik(), function ($query) use ($user) {
                $mechanicId = $user->mechanic?->id;
                $query->where(function ($q) use ($mechanicId) {
                    $q->whereNull('mechanic_id');
                    if ($mechanicId) {
                        $q->orWhere('mechanic_id', $mechanicId);
                    }
                });
            })
            ->when($user->isPelanggan(), function ($query) use ($user) {
                $customerId = $user->customer?->id ?? 0;
                $query->where('customer_id', $customerId);
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nomor_order', 'like', "%{$search}%")
                        ->orWhere('keluhan', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', "%{$search}%"))
                        ->orWhereHas('vehicle', fn ($v) => $v->where('plat_nomor', 'like', "%{$search}%"));
                });
            })
            ->latest('tanggal_masuk')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'search' => $search,
            'status' => $status,
            'statuses' => ServiceOrder::STATUS_LIST,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', ServiceOrder::class);

        $customers = Customer::with('vehicles')->orderBy('nama')->get();
        $vehicles = Vehicle::with('customer')->orderBy('plat_nomor')->get();
        $mechanics = Mechanic::where('status_aktif', true)->orderBy('nama')->get();

        return view('orders.create', compact('customers', 'vehicles', 'mechanics'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', ServiceOrder::class);

        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'mechanic_id' => ['nullable', 'exists:mechanics,id'],
            'keluhan' => ['required', 'string', 'max:2000'],
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);

        if ((int) $vehicle->customer_id !== (int) $validated['customer_id']) {
            return back()
                ->withInput()
                ->withErrors(['vehicle_id' => 'Kendaraan yang dipilih bukan milik pelanggan tersebut.']);
        }

        if ($vehicle->hasActiveOrder()) {
            return back()
                ->withInput()
                ->withErrors(['vehicle_id' => "Kendaraan {$vehicle->plat_nomor} masih memiliki order servis aktif (Antre/Dikerjakan/Selesai)."]);
        }

        $order = DB::transaction(function () use ($validated, $request) {
            $order = ServiceOrder::create([
                'nomor_order' => ServiceOrder::generateOrderNumber(),
                'customer_id' => $validated['customer_id'],
                'vehicle_id' => $validated['vehicle_id'],
                'mechanic_id' => $validated['mechanic_id'] ?? null,
                'user_id' => $request->user()->id,
                'keluhan' => $validated['keluhan'],
                'status' => ServiceOrder::STATUS_ANTRE,
                'tanggal_masuk' => now(),
            ]);

            Payment::create([
                'service_order_id' => $order->id,
                'status' => Payment::STATUS_BELUM_LUNAS,
                'metode_bayar' => Payment::METODE_TUNAI,
                'total_tagihan' => 0,
                'diskon' => 0,
                'jumlah_bayar' => 0,
                'kembalian' => 0,
            ]);

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->nomor_order} berhasil dibuat.");
    }

    public function show(ServiceOrder $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['customer', 'vehicle', 'mechanic', 'user', 'items.service', 'items.sparePart', 'payment.user']);
        $services = Service::orderBy('nama')->get();
        $spareParts = SparePart::where('stok', '>', 0)->orderBy('nama')->get();
        $mechanics = Mechanic::where('status_aktif', true)->orderBy('nama')->get();

        return view('orders.show', compact('order', 'services', 'spareParts', 'mechanics'));
    }

    public function updateStatus(Request $request, ServiceOrder $order): RedirectResponse
    {
        Gate::authorize('update', $order);

        if ($order->status === ServiceOrder::STATUS_DIBATALKAN) {
            return back()->with('error', 'Order yang sudah dibatalkan tidak dapat diubah statusnya.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                ServiceOrder::STATUS_ANTRE,
                ServiceOrder::STATUS_DIKERJAKAN,
                ServiceOrder::STATUS_SELESAI,
                ServiceOrder::STATUS_DIAMBIL,
            ])],
            'mechanic_id' => ['nullable', 'exists:mechanics,id'],
            'catatan_mekanik' => ['nullable', 'string', 'max:2000'],
        ]);

        $updateData = ['status' => $validated['status']];

        if ($request->has('mechanic_id') && $request->user()->hasRole(['admin', 'kasir'])) {
            $updateData['mechanic_id'] = $validated['mechanic_id'];
        }

        if ($request->has('catatan_mekanik')) {
            $updateData['catatan_mekanik'] = $validated['catatan_mekanik'];
        }

        if (in_array($validated['status'], [ServiceOrder::STATUS_SELESAI, ServiceOrder::STATUS_DIAMBIL], true) && ! $order->tanggal_selesai) {
            $updateData['tanggal_selesai'] = now();
        }

        $order->update($updateData);

        return back()->with('success', "Status order {$order->nomor_order} diperbarui menjadi {$validated['status']}.");
    }

    public function addItem(Request $request, ServiceOrder $order): RedirectResponse
    {
        Gate::authorize('update', $order);

        if ($order->isPaid() || $order->status === ServiceOrder::STATUS_DIBATALKAN) {
            return back()->with('error', 'Item tidak dapat ditambahkan pada order yang sudah lunas atau dibatalkan.');
        }

        $validated = $request->validate([
            'item_type' => ['required', Rule::in([ServiceOrderItem::TYPE_SERVICE, ServiceOrderItem::TYPE_SPARE_PART])],
            'service_id' => ['required_if:item_type,service', 'nullable', 'exists:services,id'],
            'spare_part_id' => ['required_if:item_type,spare_part', 'nullable', 'exists:spare_parts,id'],
            'qty' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($validated, $order) {
                $qty = (int) $validated['qty'];

                if ($validated['item_type'] === ServiceOrderItem::TYPE_SERVICE) {
                    $service = Service::findOrFail($validated['service_id']);
                    $harga = (float) $service->harga_standar;

                    $order->items()->create([
                        'item_type' => ServiceOrderItem::TYPE_SERVICE,
                        'service_id' => $service->id,
                        'nama_item' => $service->nama,
                        'qty' => $qty,
                        'harga_satuan' => $harga,
                        'subtotal' => $harga * $qty,
                    ]);
                } else {
                    $sparePart = SparePart::where('id', $validated['spare_part_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($sparePart->stok < $qty) {
                        throw new \RuntimeException("Stok {$sparePart->nama} tidak mencukupi (tersisa {$sparePart->stok} {$sparePart->satuan}).");
                    }

                    $sparePart->decrement('stok', $qty);
                    $harga = (float) $sparePart->harga_jual;

                    $order->items()->create([
                        'item_type' => ServiceOrderItem::TYPE_SPARE_PART,
                        'spare_part_id' => $sparePart->id,
                        'nama_item' => $sparePart->nama,
                        'qty' => $qty,
                        'harga_satuan' => $harga,
                        'subtotal' => $harga * $qty,
                    ]);
                }

                $order->recalculateTotals();
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Item pengerjaan berhasil ditambahkan.');
    }

    public function removeItem(ServiceOrder $order, ServiceOrderItem $item): RedirectResponse
    {
        Gate::authorize('update', $order);

        if ((int) $item->service_order_id !== (int) $order->id) {
            abort(404);
        }

        if ($order->isPaid() || $order->status === ServiceOrder::STATUS_DIBATALKAN) {
            return back()->with('error', 'Item tidak dapat dihapus pada order yang sudah lunas atau dibatalkan.');
        }

        DB::transaction(function () use ($order, $item) {
            if ($item->item_type === ServiceOrderItem::TYPE_SPARE_PART && $item->spare_part_id) {
                $sparePart = SparePart::withTrashed()->lockForUpdate()->find($item->spare_part_id);
                if ($sparePart) {
                    $sparePart->increment('stok', $item->qty);
                }
            }

            $item->delete();
            $order->recalculateTotals();
        });

        return back()->with('success', 'Item berhasil dihapus dan stok sparepart telah disesuaikan.');
    }

    public function cancel(ServiceOrder $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        DB::transaction(function () use ($order) {
            foreach ($order->items()->where('item_type', ServiceOrderItem::TYPE_SPARE_PART)->get() as $item) {
                if ($item->spare_part_id) {
                    $sparePart = SparePart::withTrashed()->lockForUpdate()->find($item->spare_part_id);
                    if ($sparePart) {
                        $sparePart->increment('stok', $item->qty);
                    }
                }
            }

            $order->update(['status' => ServiceOrder::STATUS_DIBATALKAN]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->nomor_order} dibatalkan dan seluruh stok sparepart telah dikembalikan.");
    }
}
