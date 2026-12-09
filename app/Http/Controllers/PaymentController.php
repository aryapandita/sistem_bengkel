<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\ServiceOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $payments = Payment::with(['serviceOrder.customer', 'serviceOrder.vehicle', 'user'])
            ->whereHas('serviceOrder', fn ($q) => $q->where('status', '!=', ServiceOrder::STATUS_DIBATALKAN))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('serviceOrder', function ($q) use ($search) {
                    $q->where('nomor_order', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', "%{$search}%"))
                        ->orWhereHas('vehicle', fn ($v) => $v->where('plat_nomor', 'like', "%{$search}%"));
                });
            })
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', compact('payments', 'search', 'status'));
    }

    public function process(Request $request, ServiceOrder $order): RedirectResponse
    {
        Gate::authorize('pay', $order);

        if ($order->isPaid()) {
            return back()->with('error', 'Order ini sudah berstatus Lunas.');
        }

        $validated = $request->validate([
            'diskon' => ['nullable', 'numeric', 'min:0'],
            'metode_bayar' => ['required', Rule::in(Payment::METODE_LIST)],
            'jumlah_bayar' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($validated, $order, $request) {
                $diskon = (float) ($validated['diskon'] ?? 0);
                $grossTotal = (float) $order->total_jasa + (float) $order->total_sparepart;

                if ($diskon > $grossTotal) {
                    throw new \RuntimeException('Diskon tidak boleh melebihi total tagihan.');
                }

                $order->update(['diskon' => $diskon]);
                $order->recalculateTotals();
                $order->refresh();

                $totalTagihan = (float) $order->total_bayar;
                $jumlahBayar = (float) $validated['jumlah_bayar'];

                if ($jumlahBayar < $totalTagihan) {
                    throw new \RuntimeException('Jumlah bayar kurang dari total tagihan (Rp ' . number_format($totalTagihan, 0, ',', '.') . ').');
                }

                $kembalian = $validated['metode_bayar'] === Payment::METODE_TUNAI
                    ? max(0, $jumlahBayar - $totalTagihan)
                    : 0;

                $order->payment()->updateOrCreate(
                    ['service_order_id' => $order->id],
                    [
                        'user_id' => $request->user()->id,
                        'metode_bayar' => $validated['metode_bayar'],
                        'status' => Payment::STATUS_LUNAS,
                        'total_tagihan' => $totalTagihan,
                        'diskon' => $diskon,
                        'jumlah_bayar' => $jumlahBayar,
                        'kembalian' => $kembalian,
                        'tanggal_bayar' => now(),
                        'catatan' => $validated['catatan'] ?? null,
                    ]
                );

                if (in_array($order->status, [ServiceOrder::STATUS_ANTRE, ServiceOrder::STATUS_DIKERJAKAN], true)) {
                    $order->update([
                        'status' => ServiceOrder::STATUS_SELESAI,
                        'tanggal_selesai' => $order->tanggal_selesai ?? now(),
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Pembayaran order {$order->nomor_order} berhasil diproses (Lunas).");
    }

    public function nota(ServiceOrder $order): Response
    {
        Gate::authorize('printReceipt', $order);

        $order->load(['customer', 'vehicle', 'mechanic', 'user', 'items', 'payment.user']);

        $pdf = Pdf::loadView('payments.nota-pdf', compact('order'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("Nota-{$order->nomor_order}.pdf");
    }
}
