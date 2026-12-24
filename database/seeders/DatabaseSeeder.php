<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\LaundryService;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Owner Account',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
            'phone' => '6281211110001',
            'is_active' => true,
        ]);

        $cashier = User::create([
            'name' => 'Cashier Account',
            'email' => 'cashier@gmail.com',
            'password' => Hash::make('kasir123'),
            'role' => 'cashier',
            'phone' => '6281211110002',
            'is_active' => true,

        ]);

        $employee = User::create([
            'name' => 'Employee Account',
            'email' => 'employee@gmail.com',
            'password' => Hash::make('karyawan123'),
            'role' => 'employee',
            'phone' => '6281211110003',
            'is_active' => true,

        ]);

        $customer = Customer::create([
            'name' => 'Pak Fandy Achmad Firdaus',
            'phone' => '6282112782261',
            'notes' => 'Pelanggan tetap komplek depan',
        ]);

        $reguler = LaundryService::create([
            'service_name' => 'Cuci Setrika Reguler',
            'price_per_kg' => 7000,
            'estimated_days' => 3,
        ]);

        $keringLipat = LaundryService::create([
            'service_name' => 'Cuci Kering Lipat',
            'price_per_kg' => 5000,
            'estimated_days' => 2,
        ]);

        $kilat = LaundryService::create([
            'service_name' => 'Cuci Setrika Kilat (1 Hari)',
            'price_per_kg' => 12000,
            'estimated_days' => 1,
        ]);

        $today = now()->format('Ymd');

        Order::create([
            'invoice_code' => 'LIA-' . $today . '-001',
            'customer_id' => $customer->id,
            'service_id' => $reguler->id,
            'weight_kg' => 4.5,
            'total_price' => 31500,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'laundry_status' => 'queued',
            'confirmed_by' => $cashier->id,
        ]);

        $additionalOrders = [
            [
                'invoice_code' => 'LIA-' . $today . '-002',
                'customer_id' => $customer->id,
                'service_id' => $keringLipat->id,
                'weight_kg' => 3.0,
                'total_price' => 15000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'laundry_status' => 'queued',
                'confirmed_by' => $cashier->id,
            ],
            [
                'invoice_code' => 'LIA-' . $today . '-003',
                'customer_id' => $customer->id,
                'service_id' => $kilat->id,
                'weight_kg' => 2.5,
                'total_price' => 30000,
                'payment_method' => 'cash',
                'payment_status' => 'unpaid',
                'laundry_status' => 'queued',
                'confirmed_by' => $cashier->id,
            ],
            [
                'invoice_code' => 'LIA-' . $today . '-004',
                'customer_id' => $customer->id,
                'service_id' => $reguler->id,
                'weight_kg' => 6.0,
                'total_price' => 42000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'laundry_status' => 'processing',
                'confirmed_by' => $cashier->id,
            ],
            [
                'invoice_code' => 'LIA-' . $today . '-005',
                'customer_id' => $customer->id,
                'service_id' => $keringLipat->id,
                'weight_kg' => 5.5,
                'total_price' => 27500,
                'payment_method' => 'cash',
                'payment_status' => 'unpaid',
                'laundry_status' => 'processing',
                'confirmed_by' => $cashier->id,
            ],
            [
                'invoice_code' => 'LIA-' . $today . '-006',
                'customer_id' => $customer->id,
                'service_id' => $kilat->id,
                'weight_kg' => 3.5,
                'total_price' => 42000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'laundry_status' => 'processing',
                'confirmed_by' => $admin->id,
            ],
            [
                'invoice_code' => 'LIA-' . $today . '-007',
                'customer_id' => $customer->id,
                'service_id' => $reguler->id,
                'weight_kg' => 7.0,
                'total_price' => 49000,
                'payment_method' => 'cash',
                'payment_status' => 'unpaid',
                'laundry_status' => 'completed',
                'confirmed_by' => $cashier->id,
            ],
            [
                'invoice_code' => 'LIA-' . $today . '-008',
                'customer_id' => $customer->id,
                'service_id' => $keringLipat->id,
                'weight_kg' => 4.0,
                'total_price' => 20000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'laundry_status' => 'completed',
                'confirmed_by' => $cashier->id,
            ],
            [
                'invoice_code' => 'LIA-' . $today . '-009',
                'customer_id' => $customer->id,
                'service_id' => $kilat->id,
                'weight_kg' => 2.0,
                'total_price' => 24000,
                'payment_method' => 'cash',
                'payment_status' => 'paid',
                'laundry_status' => 'picked_up',
                'confirmed_by' => $cashier->id,
            ],
            [
                'invoice_code' => 'LIA-' . $today . '-010',
                'customer_id' => $customer->id,
                'service_id' => $reguler->id,
                'weight_kg' => 8.5,
                'total_price' => 59500,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'laundry_status' => 'picked_up',
                'confirmed_by' => $admin->id,
            ],
        ];

        foreach ($additionalOrders as $order) {
            Order::create($order);
        }
    }
}
