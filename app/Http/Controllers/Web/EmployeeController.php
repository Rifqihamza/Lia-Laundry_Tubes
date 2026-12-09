<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\WaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function dashboard()
    {
        $activeOrders = Order::with(['customer', 'service'])
            ->whereIn('laundry_status', ['queued', 'processing'])
            ->orderByRaw("FIELD(laundry_status, 'processing', 'queued')")
            ->orderBy('created_at')
            ->get();

        $completedTodayCount = Order::whereDate('completed_at', today())->count();

        return view('employee.dashboard', compact('activeOrders', 'completedTodayCount'));
    }

    public function updateStatus(Request $request, Order $order, WaService $waService)
    {
        $validated = $request->validate([
            'laundry_status' => 'required|in:processing,completed',
        ]);

        $order->laundry_status = $validated['laundry_status'];
        $order->processed_by = Auth::id();

        if ($validated['laundry_status'] === 'completed') {
            $order->completed_at = now();
        }

        $order->save();

        if ($validated['laundry_status'] === 'completed') {
            $order->load(['customer', 'service']);
            if (method_exists($waService, 'sendCompletedNotification')) {
                $waService->sendCompletedNotification($order);
            }
            return $this->redirectSuccess(
                'employee.dashboard',
                "Cucian {$order->invoice_code} selesai & notifikasi WA pengambilan telah dikirim."
            );
        }

        return $this->redirectSuccess(
            'employee.dashboard',
            "Cucian {$order->invoice_code} mulai diproses."
        );
    }
}
