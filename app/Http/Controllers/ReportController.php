<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\ServiceOrderItem;
use App\Models\SparePart;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('reports.index', $data);
    }

    public function exportPdf(Request $request): Response
    {
        $data = $this->buildReportData($request);

        $pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan-Bengkel-' . now()->format('Ymd') . '.pdf');
    }

    private function buildReportData(Request $request): array
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $payments = Payment::with(['serviceOrder.customer', 'serviceOrder.vehicle'])
            ->where('status', Payment::STATUS_LUNAS)
            ->whereBetween('tanggal_bayar', [$start, $end])
            ->orderByDesc('tanggal_bayar')
            ->get();

        $totalPendapatan = $payments->sum('total_tagihan');

        $pendapatanHarian = Payment::where('status', Payment::STATUS_LUNAS)
            ->whereBetween('tanggal_bayar', [$start, $end])
            ->select(
                DB::raw('DATE(tanggal_bayar) as tanggal'),
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total_tagihan) as total')
            )
            ->groupBy(DB::raw('DATE(tanggal_bayar)'))
            ->orderByDesc('tanggal')
            ->get();

        $pendapatanBulanan = Payment::where('status', Payment::STATUS_LUNAS)
            ->whereBetween('tanggal_bayar', [$start, $end])
            ->select(
                DB::raw("DATE_FORMAT(tanggal_bayar, '%Y-%m') as bulan"),
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total_tagihan) as total')
            )
            ->groupBy(DB::raw("DATE_FORMAT(tanggal_bayar, '%Y-%m')"))
            ->orderByDesc('bulan')
            ->get();

        $sparepartTerpakai = ServiceOrderItem::where('item_type', ServiceOrderItem::TYPE_SPARE_PART)
            ->whereHas('serviceOrder', function ($q) use ($start, $end) {
                $q->where('status', '!=', 'Dibatalkan')
                    ->whereBetween('tanggal_masuk', [$start, $end]);
            })
            ->select(
                'nama_item',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(subtotal) as total_nilai')
            )
            ->groupBy('nama_item')
            ->orderByDesc('total_qty')
            ->get();

        $stokMenipis = SparePart::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        return compact(
            'startDate',
            'endDate',
            'payments',
            'totalPendapatan',
            'pendapatanHarian',
            'pendapatanBulanan',
            'sparepartTerpakai',
            'stokMenipis'
        );
    }
}
