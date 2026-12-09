<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Collection;

class ReportService
{

    public function getDailySummary(string $targetDate): array
    {
        $dateOrders = Order::whereDate('created_at', $targetDate);

        $paidTotal = (float) (clone $dateOrders)->where('payment_status', 'paid')->sum('total_price');
        $cashTotal = (float) (clone $dateOrders)->where('payment_status', 'paid')->where('payment_method', 'cash')->sum('total_price');
        $qrisTotal = (float) (clone $dateOrders)->where('payment_status', 'paid')->where('payment_method', 'qris')->sum('total_price');
        $unpaidAll = (float) Order::where('payment_status', 'unpaid')->sum('total_price');

        return [
            'date' => $targetDate,
            'omzet_paid' => $paidTotal,
            'omzet_cash' => $cashTotal,
            'omzet_qris' => $qrisTotal,
            'total_unpaid_piutang' => $unpaidAll,
            'queue_counts' => [
                'queued' => Order::where('laundry_status', 'queued')->count(),
                'processing' => Order::where('laundry_status', 'processing')->count(),
                'completed' => Order::where('laundry_status', 'completed')->count(),
                'picked_up_today' => Order::whereDate('picked_up_at', $targetDate)->count(),
            ],
        ];
    }

    public function getPeriodReport(string $startDate, string $endDate, ?string $paymentStatus = null): array
    {
        $query = Order::with(['customer:id,name,phone', 'service:id,service_name', 'cashier:id,name'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest();

        if (!empty($paymentStatus)) {
            $query->where('payment_status', $paymentStatus);
        }

        /** @var Collection $orders */
        $orders = $query->get();

        return [
            'period' => ['start_date' => $startDate, 'end_date' => $endDate],
            'summary' => [
                'total_transactions' => $orders->count(),
                'total_weight_kg' => (float) $orders->sum('weight_kg'),
                'total_paid' => (float) $orders->where('payment_status', 'paid')->sum('total_price'),
                'total_unpaid' => (float) $orders->where('payment_status', 'unpaid')->sum('total_price'),
            ],
            'transactions' => $orders,
        ];
    }
}
