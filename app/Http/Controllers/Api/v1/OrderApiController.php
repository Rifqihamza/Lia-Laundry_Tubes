<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\WaService;

class OrderApiController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private WaService $waService
    ) {}
    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['customer', 'service', 'cashier:id,name', 'employee:id,name', 'waLogs'])
            ->latest();

        // Filter khusus layar Karyawan (menampilkan queued + processing sekaligus)
        if ($request->boolean('active_production')) {
            $query->whereIn('laundry_status', ['queued', 'processing']);
        } elseif ($request->filled('laundry_status')) {
            $query->where('laundry_status', $request->laundry_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('invoice_code', 'like', "%{$keyword}%")
                    ->orWhereHas('customer', function ($sub) use ($keyword) {
                        $sub->where('name', 'like', "%{$keyword}%")
                            ->orWhere('phone', 'like', "%{$keyword}%");
                    });
            });
        }

        $orders = $query->limit(50)->get()->map(function ($order) {
            $order->pdf_url = url("/nota/{$order->id}/pdf");
            $order->public_nota_url = url("/nota/{$order->id}");
            return $order;
        });

        return $this->successResponse($orders, 'Daftar order berhasil diambil.');
    }

    public function calculate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_id' => 'required|uuid|exists:laundry_services,id',
            'weight_kg' => 'required|numeric|min:0.1|max:200',
        ]);

        $result = $this->orderService->calculatePrice(
            $validated['service_id'],
            (float) $validated['weight_kg']
        );

        return $this->successResponse($result, 'Kalkulasi harga berhasil.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|uuid|exists:customers,id',
            'customer_name' => 'required_without:customer_id|string|max:100',
            'customer_phone' => 'required_without:customer_id|string|max:20',
            'service_id' => 'required|uuid|exists:laundry_services,id',
            'weight_kg' => 'required|numeric|min:0.1|max:200',
            'payment_method' => 'required|in:cash,qris,pending',
            'payment_status' => 'required|in:unpaid,paid',
            'confirmed_by' => 'nullable|uuid|exists:users,id',
        ]);

        if (empty($validated['customer_id'])) {
            $phone = $this->normalizePhone($validated['customer_phone']);
            $customer = Customer::firstOrCreate(
                ['phone' => $phone],
                ['name' => $validated['customer_name']]
            );
            $customerId = $customer->id;
        } else {
            $customerId = $validated['customer_id'];
        }

        $calc = $this->orderService->calculatePrice(
            $validated['service_id'],
            (float) $validated['weight_kg']
        );

        $cashierId = $validated['confirmed_by']
            ?? $request->user()?->id;

        if (empty($cashierId)) {
            return $this->errorResponse('User tidak terautentikasi.', 401);
        }

        $order = Order::create([
            'invoice_code' => $this->orderService->generateInvoiceCode(),
            'customer_id' => $customerId,
            'service_id' => $validated['service_id'],
            'weight_kg' => $validated['weight_kg'],
            'total_price' => $calc['total_price'],
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_status'],
            'laundry_status' => 'queued',
            'confirmed_by' => $cashierId,
        ]);

        $order->load(['customer', 'service']);
        $waLog = $this->waService->sendReceipt($order);

        return $this->successResponse([
            'order' => $order,
            'pdf_url' => url("/nota/{$order->id}/pdf"),
            'public_nota_url' => url("/nota/{$order->id}"),
            'wa_log' => $waLog,
        ], 'Order berhasil dicatat dan nota digital dikirim ke WhatsApp.', 201);
    }

    public function show(Order $order): JsonResponse
    {
        $order->load(['customer', 'service', 'cashier:id,name', 'employee:id,name', 'waLogs']);
        $order->pdf_url = url("/nota/{$order->id}/pdf");
        $order->public_nota_url = url("/nota/{$order->id}");

        return $this->successResponse($order, 'Detail order ditemukan.');
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'laundry_status' => 'required|in:queued,processing,completed,picked_up',
            'payment_status' => 'nullable|in:unpaid,paid',
            'payment_method' => 'nullable|in:cash,qris,pending',
            'processed_by' => 'nullable|uuid|exists:users,id',
        ]);

        $order->laundry_status = $validated['laundry_status'];

        if (!empty($validated['payment_status'])) {
            $order->payment_status = $validated['payment_status'];
        }
        if (!empty($validated['payment_method'])) {
            $order->payment_method = $validated['payment_method'];
        }

        if (in_array($validated['laundry_status'], ['processing', 'completed'])) {
            $order->processed_by = $validated['processed_by'] ?? $request->user()?->id ?? $order->processed_by;
        }

        if ($validated['laundry_status'] === 'completed') {
            $order->completed_at = now();
        }
        if ($validated['laundry_status'] === 'picked_up') {
            $order->picked_up_at = now();
        }

        $order->save();
        $order->load(['customer', 'service']);

        $waLog = null;
        if ($validated['laundry_status'] === 'completed') {
            $waLog = $this->waService->sendCompletedNotification($order);
        }

        return $this->successResponse([
            'order' => $order,
            'wa_log' => $waLog,
        ], 'Status cucian berhasil diperbarui.');
    }

    public function resendWa(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'message_type' => 'nullable|in:receipt,completed_notif',
        ]);

        $order->load(['customer', 'service']);

        $type = $validated['message_type']
            ?? ($order->laundry_status === 'completed' ? 'completed_notif' : 'receipt');

        $waLog = $type === 'completed_notif'
            ? $this->waService->sendCompletedNotification($order)
            : $this->waService->sendReceipt($order);

        if ($waLog->status !== 'sent') {
            return $this->errorResponse('Gagal mengirim ulang WhatsApp: ' . ($waLog->error_message ?? ''), 502);
        }

        return $this->successResponse($waLog, 'Pesan WhatsApp berhasil dikirim ulang.');
    }

    public function publicNota(Order $order): JsonResponse
    {
        $order->load(['customer:id,name,phone', 'service:id,service_name,price_per_kg,estimated_days']);

        return $this->successResponse([
            'id' => $order->id,
            'invoice_code' => $order->invoice_code,
            'customer_name' => $order->customer->name,
            'customer_phone' => $order->customer->phone,
            'service_name' => $order->service->service_name,
            'price_per_kg' => (float) $order->service->price_per_kg,
            'weight_kg' => (float) $order->weight_kg,
            'total_price' => (float) $order->total_price,
            'formatted_total' => $this->formatRupiah($order->total_price),
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'laundry_status' => $order->laundry_status,
            'estimated_finish_date' => $order->created_at->addDays($order->service->estimated_days)->format('Y-m-d'),
            'created_at' => $order->created_at->toDateTimeString(),
            'completed_at' => $order->completed_at?->toDateTimeString(),
            'picked_up_at' => $order->picked_up_at?->toDateTimeString(),
            'pdf_url' => url("/nota/{$order->id}/pdf"),
        ], 'Data nota digital ditemukan.');
    }
}
