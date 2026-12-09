<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class StrukController extends Controller
{
    /**
     * Cetak struk thermal 80mm dalam format PDF (stream di tab baru).
     */
    public function show(ServiceOrder $order): Response|RedirectResponse
    {
        Gate::authorize('printReceipt', $order);

        $order->load(['customer', 'vehicle', 'mechanic', 'items', 'payment.user']);

        if (! $order->isPaid()) {
            return back()->with('error', 'Struk hanya dapat dicetak untuk order yang sudah berstatus Lunas.');
        }

        $width = (float) config('bengkel.struk.paper_width_pt', 226.77);
        $height = (float) config('bengkel.struk.paper_height_pt', 850.00);

        $pdf = Pdf::loadView('struk.index', compact('order'))
            ->setPaper([0, 0, $width, $height], 'portrait');

        return $pdf->stream("Struk-{$order->nomor_order}.pdf");
    }
}
