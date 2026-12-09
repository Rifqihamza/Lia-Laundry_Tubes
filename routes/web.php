<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;
use App\Models\Customer;
use App\Models\LaundryService;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Api\V1\AuthApiController;
use Illuminate\Http\Request;

// Show WelcomePage first -> delay 2s -> LoginPage
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [AuthApiController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthApiController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthApiController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/nota/{order}/pdf', function (Order $order) {
    $order->load(['customer', 'service']);
    $pdf = Pdf::loadView('pdf.receipt', compact('order'))
        ->setPaper('a6', 'portrait');

    return $pdf->stream("Nota-{$order->invoice_code}.pdf");
})->name('nota.pdf');

Route::get('preview-nota', function (Request $request) {
    $realId = Order::first()?->id ?? '00000000-0000-0000-0000-000000000000';

    $order = new Order([
        'invoice_code'   => 'LIA-' . now()->format('Ymd') . '-001',
        'weight_kg'      => 4.5,
        'total_price'    => 31500,
        'payment_method' => $request->query('method', 'cash'),
        'payment_status' => $request->query('paid', 'paid'),         // ?paid=unpaid atau ?paid=paid
        'laundry_status' => $request->query('status', 'processing'), // ?status=queued|processing|completed|picked_up
    ]);

    $order->id = $realId;
    $order->created_at = now()->subHours(5);

    $order->setRelation('customer', new Customer([
        'name'  => 'Ibu Rina Wahyuni',
        'phone' => '6281234567890',
    ]));

    $order->setRelation('service', new LaundryService([
        'service_name'   => 'Cuci Setrika Reguler',
        'price_per_kg'   => 7000,
        'estimated_days' => 3,
    ]));

    return view('pdf.show', compact('order'));
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
});

Route::middleware(['auth', 'role:cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/dashboard', fn() => view('cashier.dashboard'))->name('dashboard');
});

Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', fn() => view('employee.dashboard'))->name('dashboard');
});
