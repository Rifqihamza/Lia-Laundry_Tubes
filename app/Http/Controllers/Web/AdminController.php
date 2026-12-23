<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\LaundryService;
use App\Models\Order;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(Request $request, ReportService $reportService)
    {
        $targetDate = $request->query('date', now()->toDateString());
        $search = $request->query('q');
        $paymentStatus = $request->query('payment_status');
        $sort = $request->query('sort', 'latest');

        $summary = $reportService->getDailySummary($targetDate);

        $orders = Order::with(['customer', 'service', 'cashier'])
            ->when($search, function ($query) use ($search) {
                $query->where('invoice_code', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            })
            ->when($paymentStatus, fn($query) => $query->where('payment_status', $paymentStatus))
            ->when($sort === 'oldest', fn($query) => $query->oldest(), fn($query) => $query->latest())
            ->paginate(15)
            ->withQueryString();

        return view('admin.dashboard', compact('summary', 'orders', 'targetDate', 'search', 'paymentStatus', 'sort'));
    }

    public function reports(Request $request, ReportService $reportService)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());
        $paymentStatus = $request->query('payment_status');

        $report = $reportService->getPeriodReport($startDate, $endDate, $paymentStatus);

        return view('admin.reports', compact('report', 'startDate', 'endDate', 'paymentStatus'));
    }

    public function exportCsv(Request $request, ReportService $reportService)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());
        $report = $reportService->getPeriodReport($startDate, $endDate);

        $filename = "Laporan-Lia-Laundry-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($report) {
            $handle = fopen('php://output', 'w');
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

            foreach ($report['transactions'] as $o) {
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

    // --- MASTER 1: PAKET LAYANAN (laundry_services) ---
    public function servicesIndex()
    {
        $services = LaundryService::orderByDesc('is_active')->orderBy('service_name')->get();
        return view('admin.services.index', compact('services'));
    }

    public function servicesStore(Request $request)
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:100',
            'price_per_kg' => 'required|numeric|min:500',
            'estimated_days' => 'required|integer|min:1|max:30',
        ]);

        LaundryService::create($validated + ['is_active' => true]);

        return $this->redirectSuccess('admin.services.index', 'Paket layanan baru berhasil ditambahkan.');
    }

    public function servicesUpdate(Request $request, LaundryService $service)
    {
        $validated = $request->validate([
            'service_name' => 'required|string|max:100',
            'price_per_kg' => 'required|numeric|min:500',
            'estimated_days' => 'required|integer|min:1|max:30',
            'is_active' => 'required|boolean',
        ]);

        $service->update($validated);

        return $this->redirectSuccess('admin.services.index', "Layanan {$service->service_name} berhasil diperbarui.");
    }

    public function servicesDestroy(LaundryService $service)
    {
        if ($service->orders()->exists()) {
            $service->update(['is_active' => false]);
            return $this->redirectSuccess('admin.services.index', 'Layanan pernah dipakai transaksi sehingga otomatis dinonaktifkan.');
        }

        $service->delete();
        return $this->redirectSuccess('admin.services.index', 'Paket layanan berhasil dihapus.');
    }

    // --- MASTER 2: PELANGGAN (customers) ---
    public function customersIndex(Request $request)
    {
        $search = $request->query('q');
        $customers = Customer::when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        })->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }

    public function customersStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $phone = $this->normalizePhone($validated['phone']);
        if (Customer::where('phone', $phone)->exists()) {
            return $this->redirectError('Nomor WhatsApp tersebut sudah terdaftar pada pelanggan lain.');
        }

        Customer::create([
            'name' => $validated['name'],
            'phone' => $phone,
            'notes' => $validated['notes'] ?? null,
        ]);

        return $this->redirectSuccess('admin.customers.index', 'Data pelanggan baru berhasil ditambahkan.');
    }

    public function customersUpdate(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $phone = $this->normalizePhone($validated['phone']);
        if (Customer::where('phone', $phone)->where('id', '!=', $customer->id)->exists()) {
            return $this->redirectError('Nomor WhatsApp sudah digunakan pelanggan lain.');
        }

        $customer->update([
            'name' => $validated['name'],
            'phone' => $phone,
            'notes' => $validated['notes'] ?? null,
        ]);

        return $this->redirectSuccess('admin.customers.index', "Data pelanggan {$customer->name} diperbarui.");
    }

    public function customersDestroy(Customer $customer)
    {
        if ($customer->orders()->exists()) {
            return $this->redirectError('Pelanggan memiliki riwayat transaksi sehingga tidak dapat dihapus.');
        }

        $customer->delete();
        return $this->redirectSuccess('admin.customers.index', 'Data pelanggan berhasil dihapus.');
    }

    // --- MASTER 3: AKUN STAF (users) ---
    public function usersIndex()
    {
        $users = User::orderBy('role')->orderBy('name')->get();
        return view('admin.users.index', compact('users'));
    }

    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,cashier,employee',
            'phone' => 'nullable|string|max:20',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => !empty($validated['phone']) ? $this->normalizePhone($validated['phone']) : null,
            'is_active' => true,
        ]);

        return $this->redirectSuccess('admin.users.index', 'Akun staf baru berhasil dibuat.');
    }

    public function usersUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'role' => 'required|in:admin,cashier,employee',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'required|boolean',
            'password' => 'nullable|string|min:6',
        ]);

        if ($user->id === Auth::id() && !$validated['is_active']) {
            return $this->redirectError('Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        $payload = [
            'name' => $validated['name'],
            'role' => $validated['role'],
            'phone' => !empty($validated['phone']) ? $this->normalizePhone($validated['phone']) : null,
            'is_active' => $validated['is_active'],
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return $this->redirectSuccess('admin.users.index', "Akun {$user->name} berhasil diperbarui.");
    }

    public function usersDestroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return $this->redirectError('Akun sendiri tidak dapat dihapus.');
        }

        $user->update(['is_active' => false]);
        return $this->redirectSuccess('admin.users.index', "Akun {$user->name} telah dinonaktifkan.");
    }
}
