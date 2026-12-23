<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\WaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function dashboard(Request $request)
    {
        $activeOrders = Order::with(['customer', 'service'])
            ->whereIn('laundry_status', ['queued', 'processing'])
            ->orderByRaw("FIELD(laundry_status, 'processing', 'queued')")
            ->orderBy('created_at')
            ->get();

        $completedToday = Order::with(['customer', 'service'])
            ->whereDate('completed_at', today())
            ->latest('completed_at')
            ->get();
        $completedTodayCount = $completedToday->count();
        $tab = $request->query('tab') === 'selesai' ? 'selesai' : 'antrean';

        return view('employee.dashboard', compact('activeOrders', 'completedToday', 'completedTodayCount', 'tab'));
    }

    public function updateStatus(Request $request, Order $order, WaService $waService)
    {
        $validated = $request->validate([
            'laundry_status' => 'required|in:processing,completed',
        ]);

        // Urutan wajib: menunggu -> diproses -> selesai (cegah klik ganda / halaman lama)
        $asal = $validated['laundry_status'] === 'processing' ? 'queued' : 'processing';
        if ($order->laundry_status !== $asal) {
            return $this->redirectError('Status order sudah berubah. Muat ulang halaman antrean.');
        }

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
                "Cucian {$order->invoice_code} selesai & notifikasi WA pengambilan diproses.",
                ['tab' => 'selesai']
            );
        }

        return $this->redirectSuccess(
            'employee.dashboard',
            "Cucian {$order->invoice_code} mulai diproses."
        );
    }
}
