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
            'phone' => '6281287716278',
            'notes' => 'Pelanggan tetap komplek depan',
        ]);

        $reguler = LaundryService::create([
            'service_name' => 'Cuci Setrika Reguler',
            'price_per_kg' => 7000,
            'estimated_days' => 3,
        ]);

        LaundryService::create([
            'service_name' => 'Cuci Kering Lipat',
            'price_per_kg' => 5000,
            'estimated_days' => 2,
        ]);

        LaundryService::create([
            'service_name' => 'Cuci Setrika Kilat (1 Hari)',
            'price_per_kg' => 12000,
            'estimated_days' => 1,
        ]);

        Order::create([
            'invoice_code' => 'LIA-' . now()->format('Ymd') . '-001',
            'customer_id' => $customer->id,
            'service_id' => $reguler->id,
            'weight_kg' => 4.5,
            'total_price' => 31500,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'laundry_status' => 'queued',
            'confirmed_by' => $cashier->id,
        ]);
    }
}
