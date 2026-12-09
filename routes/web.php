<?php

use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\CashierController;
use App\Http\Controllers\Web\EmployeeController;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN SAMBUTAN & AUTENTIKASI WEB SESSION
Route::get('/', fn() => view('welcome'))->name('welcome');
Route::get('/login', [AuthApiController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthApiController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthApiController::class, 'logout'])->middleware('auth')->name('logout');

// 2. HALAMAN PUBLIK NOTA DIGITAL & STRUK PDF (TANPA LOGIN)
Route::get('/nota/{order}', function (Order $order) {
    $order->load(['customer', 'service']);
    return view('nota.show', compact('order'));
})->name('nota.show');

Route::get('/nota/{order}/pdf', function (Order $order) {
    $order->load(['customer', 'service']);
    $pdf = Pdf::loadView('pdf.receipt', compact('order'))->setPaper('a6', 'portrait');
    return $pdf->stream("Nota-{$order->invoice_code}.pdf");
})->name('nota.pdf');

// 3. JALUR KERJA CASHIER
Route::middleware(['auth', 'role:cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/dashboard', [CashierController::class, 'dashboard'])->name('dashboard');
    Route::post('/orders', [CashierController::class, 'storeOrder'])->name('orders.store');
    Route::get('/pickup', [CashierController::class, 'pickup'])->name('pickup');
    Route::patch('/orders/{order}/pickup', [CashierController::class, 'completePickup'])->name('orders.pickup');
    Route::get('/history', [CashierController::class, 'history'])->name('history');
    Route::post('/orders/{order}/resend-wa', [CashierController::class, 'resendWa'])->name('orders.resend-wa');
});

// 4. JALUR KERJA EMPLOYEE
Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('dashboard');
    Route::patch('/orders/{order}/status', [EmployeeController::class, 'updateStatus'])->name('orders.status');
});

// 5. JALUR KERJA ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/export-csv', [AdminController::class, 'exportCsv'])->name('reports.export-csv');

    // CRUD Master Paket Layanan
    Route::get('/services', [AdminController::class, 'servicesIndex'])->name('services.index');
    Route::post('/services', [AdminController::class, 'servicesStore'])->name('services.store');
    Route::put('/services/{service}', [AdminController::class, 'servicesUpdate'])->name('services.update');
    Route::delete('/services/{service}', [AdminController::class, 'servicesDestroy'])->name('services.destroy');

    // CRUD Master Pelanggan
    Route::get('/customers', [AdminController::class, 'customersIndex'])->name('customers.index');
    Route::post('/customers', [AdminController::class, 'customersStore'])->name('customers.store');
    Route::put('/customers/{customer}', [AdminController::class, 'customersUpdate'])->name('customers.update');
    Route::delete('/customers/{customer}', [AdminController::class, 'customersDestroy'])->name('customers.destroy');

    // CRUD Master Akun Staf
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::post('/users', [AdminController::class, 'usersStore'])->name('users.store');
    Route::put('/users/{user}', [AdminController::class, 'usersUpdate'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'usersDestroy'])->name('users.destroy');
});
