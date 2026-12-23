<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\LaundryService;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\WaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function dashboard()
    {
        $customers = Customer::orderBy('name')->get();
        $services = LaundryService::where('is_active', true)->orderBy('service_name')->get();

        return view('cashier.dashboard', compact('customers', 'services'));
    }

    public function storeOrder(Request $request, OrderService $orderService, WaService $waService)
    {
        $validated = $request->validate([
            'customer_mode' => 'required|in:existing,new',
            'customer_id' => 'required_if:customer_mode,existing|nullable|exists:customers,id',
            'new_customer_name' => 'required_if:customer_mode,new|nullable|string|max:100',
            'new_customer_phone' => 'required_if:customer_mode,new|nullable|string|max:20',
            'new_customer_notes' => 'nullable|string',
            'service_id' => 'required|exists:laundry_services,id',
            'weight_kg' => 'required|numeric|min:0.1|max:500',
            'payment_option' => 'required|in:now,later',
            'payment_method' => 'required_if:payment_option,now|nullable|in:cash,qris',
        ], [
            'customer_id.required_if' => 'Silakan pilih pelanggan terdaftar.',
            'new_customer_name.required_if' => 'Nama pelanggan baru wajib diisi.',
            'new_customer_phone.required_if' => 'Nomor WhatsApp pelanggan baru wajib diisi.',
            'service_id.required' => 'Paket layanan cucian wajib dipilih.',
            'weight_kg.required' => 'Berat timbangan wajib diisi.',
        ]);

        $order = DB::transaction(function () use ($validated, $orderService) {
            if ($validated['customer_mode'] === 'new') {
                $normalizedPhone = $this->normalizePhone($validated['new_customer_phone']);
                $customer = Customer::firstOrCreate(
                    ['phone' => $normalizedPhone],
                    [
                        'name' => $validated['new_customer_name'],
                        'notes' => $validated['new_customer_notes'] ?? null,
                    ]
                );
            } else {
                $customer = Customer::findOrFail($validated['customer_id']);
            }

            $service = LaundryService::findOrFail($validated['service_id']);
            $weight = (float) $validated['weight_kg'];
            $totalPrice = $orderService->calculatePrice($service->id, $weight)['total_price'];

            $invoiceCode = method_exists($orderService, 'generateInvoiceCode')
                ? $orderService->generateInvoiceCode()
                : 'LIA-' . now()->format('Ymd') . '-' . str_pad((string) (Order::whereDate('created_at', today())->count() + 1), 3, '0', STR_PAD_LEFT);

            $isPayNow = $validated['payment_option'] === 'now';

            return Order::create([
                'invoice_code' => $invoiceCode,
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'weight_kg' => $weight,
                'total_price' => $totalPrice,
                'payment_method' => $isPayNow ? $validated['payment_method'] : 'pending',
                'payment_status' => $isPayNow ? 'paid' : 'unpaid',
                'laundry_status' => 'queued',
                'confirmed_by' => Auth::id(),
            ]);
        });

        $order->load(['customer', 'service']);
        if (method_exists($waService, 'sendReceipt')) {
            $waService->sendReceipt($order);
        }

        return $this->redirectSuccess(
            'cashier.history',
            "Order {$order->invoice_code} berhasil disimpan & struk WA diproses."
        );
    }

    public function pickup(Request $request)
    {
        $search = $request->query('q');

        $orders = Order::with(['customer', 'service'])
            ->where('laundry_status', 'completed')
            ->when($search, function ($query) use ($search) {
                // Dikelompokkan agar pencarian tidak mengabaikan filter status
                $query->where(function ($group) use ($search) {
                    $group->where('invoice_code', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('completed_at')
            ->get();

        return view('cashier.pickup', compact('orders', 'search'));
    }

    public function completePickup(Request $request, Order $order)
    {
        if ($order->laundry_status !== 'completed') {
            return $this->redirectError('Order ini belum siap diambil atau sudah diserahkan.');
        }

        if ($order->payment_status === 'unpaid') {
            $validated = $request->validate([
                'payment_method' => 'required|in:cash,qris',
            ], [
                'payment_method.required' => 'Pilih metode pembayaran (Cash atau QRIS) untuk pelunasan.',
            ]);

            $order->payment_method = $validated['payment_method'];
            $order->payment_status = 'paid';
        }

        $order->laundry_status = 'picked_up';
        $order->picked_up_at = now();
        $order->save();

        return $this->redirectSuccess(
            'cashier.pickup',
            "Cucian {$order->invoice_code} telah lunas dan diserahkan ke pelanggan."
        );
    }

    public function history(Request $request)
    {
        $search = $request->query('q');
        $status = $request->query('status');

        $orders = Order::with(['customer', 'service', 'waLogs'])
            ->when($search, function ($query) use ($search) {
                // Dikelompokkan agar pencarian tidak mengabaikan filter status
                $query->where(function ($group) use ($search) {
                    $group->where('invoice_code', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status, fn($query) => $query->where('laundry_status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('cashier.history', compact('orders', 'search', 'status'));
    }

    public function resendWa(Order $order, WaService $waService)
    {
        $order->load(['customer', 'service']);

        if (in_array($order->laundry_status, ['completed', 'picked_up']) && method_exists($waService, 'sendCompletedNotification')) {
            $log = $waService->sendCompletedNotification($order);
        } else {
            $log = $waService->sendReceipt($order);
        }

        if ($log->status === 'failed') {
            return $this->redirectError("WhatsApp untuk nota {$order->invoice_code} gagal terkirim. Coba lagi.");
        }

        return $this->redirectSuccess(
            'cashier.history',
            "Pengiriman ulang WhatsApp untuk nota {$order->invoice_code} telah dijalankan."
        );
    }
}
