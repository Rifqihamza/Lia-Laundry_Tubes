<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportApiController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $targetDate = $request->query('date', now()->toDateString());
        $dateOrders = Order::whereDate('created_at', $targetDate);

        $paidTotal = (float) (clone $dateOrders)->where('payment_status', 'paid')->sum('total_price');
        $cashTotal = (float) (clone $dateOrders)->where('payment_status', 'paid')->where('payment_method', 'cash')->sum('total_price');
        $qrisTotal = (float) (clone $dateOrders)->where('payment_status', 'paid')->where('payment_method', 'qris')->sum('total_price');
        $unpaidAll = (float) Order::where('payment_status', 'unpaid')->sum('total_price');

        return $this->successResponse([
            'date' => $targetDate,
            'omzet_paid' => $paidTotal,
            'formatted_omzet_paid' => $this->formatRupiah($paidTotal),
            'omzet_cash' => $cashTotal,
            'omzet_qris' => $qrisTotal,
            'total_unpaid_piutang' => $unpaidAll,
            'formatted_unpaid' => $this->formatRupiah($unpaidAll),
            'queue_counts' => [
                'queued' => Order::where('laundry_status', 'queued')->count(),
                'processing' => Order::where('laundry_status', 'processing')->count(),
                'completed' => Order::where('laundry_status', 'completed')->count(),
                'picked_up_today' => Order::whereDate('picked_up_at', $targetDate)->count(),
            ],
        ], 'Ringkasan dashboard berhasil dimuat.');
    }

    public function transactions(Request $request): JsonResponse
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $query = Order::with(['customer:id,name,phone', 'service:id,service_name', 'cashier:id,name'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest();

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->get();

        return $this->successResponse([
            'period' => ['start_date' => $startDate, 'end_date' => $endDate],
            'summary' => [
                'total_transactions' => $orders->count(),
                'total_weight_kg' => (float) $orders->sum('weight_kg'),
                'total_paid' => (float) $orders->where('payment_status', 'paid')->sum('total_price'),
                'total_unpaid' => (float) $orders->where('payment_status', 'unpaid')->sum('total_price'),
            ],
            'export_csv_url' => url("/api/v1/reports/export-csv?start_date={$startDate}&end_date={$endDate}"),
            'transactions' => $orders,
        ], 'Laporan transaksi berhasil dimuat.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());

        $orders = Order::with(['customer', 'service', 'cashier'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        $filename = "Laporan-Lia-Laundry-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            // Tambahkan UTF-8 BOM agar rapi dibuka di Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'No Nota',
                'Tanggal Masuk',
                'Pelanggan',
                'No WA',
                'Layanan',
                'Berat (Kg)',
                'Total Harga',
                'Metode Bayar',
                'Status Bayar',
                'Status Cucian',
                'Kasir',
            ]);

            foreach ($orders as $o) {
                fputcsv($handle, [
                    $o->invoice_code,
                    $o->created_at->format('Y-m-d H:i'),
                    $o->customer->name,
                    $o->customer->phone,
                    $o->service->service_name,
                    $o->weight_kg,
                    $o->total_price,
                    strtoupper($o->payment_method),
                    strtoupper($o->payment_status),
                    strtoupper($o->laundry_status),
                    $o->kasir->name ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
