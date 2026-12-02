<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $outlet1 = Outlet::create([
            'name' => 'LaundryKu Pusat Margonda',
            'code' => 'LKU-MGD',
            'phone' => '0812-8800-1101',
            'address' => 'Jl. Margonda Raya No. 188, Depok',
            'is_active' => true,
        ]);

        $outlet2 = Outlet::create([
            'name' => 'LaundryKu Cabang Kemang',
            'code' => 'LKU-KMG',
            'phone' => '0812-8800-1102',
            'address' => 'Jl. Kemang Raya No. 45, Jakarta Selatan',
            'is_active' => true,
        ]);

        $owner = User::create([
            'name' => 'Fachri Owner',
            'email' => 'owner@laundryku.id',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'outlet_id' => $outlet1->id,
        ]);

        $kasir = User::create([
            'name' => 'Rina Kasir',
            'email' => 'kasir@laundryku.id',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'outlet_id' => $outlet1->id,
        ]);

        $services = [
            ['name' => 'Cuci Komplit Reguler', 'category' => 'kiloan', 'unit' => 'kg', 'price' => 8000, 'duration_hours' => 48],
            ['name' => 'Cuci Komplit Express 6 Jam', 'category' => 'express', 'unit' => 'kg', 'price' => 15000, 'duration_hours' => 6],
            ['name' => 'Setrika Uap Saja', 'category' => 'kiloan', 'unit' => 'kg', 'price' => 5000, 'duration_hours' => 24],
            ['name' => 'Bed Cover King / Queen', 'category' => 'satuan', 'unit' => 'pcs', 'price' => 35000, 'duration_hours' => 48],
            ['name' => 'Cuci Sepatu Deep Clean', 'category' => 'satuan', 'unit' => 'pasang', 'price' => 45000, 'duration_hours' => 72],
            ['name' => 'Dry Clean Jas / Kebaya', 'category' => 'satuan', 'unit' => 'pcs', 'price' => 40000, 'duration_hours' => 48],
        ];

        $createdServices = [];
        foreach ($services as $srv) {
            $createdServices[] = Service::create(array_merge($srv, ['outlet_id' => null, 'is_active' => true]));
        }

        $cust1 = Customer::create(['name' => 'Nadia Putri', 'phone' => '081311223344', 'address' => 'Apartemen Taman Melati Margonda', 'points' => 45]);
        $cust2 = Customer::create(['name' => 'Bima Sakti', 'phone' => '085799887766', 'address' => 'Perumahan Pesona Khayangan', 'points' => 20]);
        $cust3 = Customer::create(['name' => 'Siti Rahma', 'phone' => '082144556677', 'address' => 'Jl. Arif Rahman Hakim No. 12', 'points' => 80]);

        $order1 = Order::create([
            'invoice_code' => 'INV-20261202-0001',
            'outlet_id' => $outlet1->id,
            'customer_id' => $cust1->id,
            'user_id' => $kasir->id,
            'status' => 'washing',
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'subtotal' => 75000,
            'discount' => 0,
            'delivery_fee' => 5000,
            'total_amount' => 80000,
            'estimated_ready_at' => now()->addHours(24),
            'notes' => 'Pisahkan baju putih dan gunakan parfum sakura.',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'service_id' => $createdServices[0]->id,
            'quantity' => 5,
            'unit_price' => 8000,
            'subtotal' => 40000,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'service_id' => $createdServices[3]->id,
            'quantity' => 1,
            'unit_price' => 35000,
            'subtotal' => 35000,
        ]);

        $order2 = Order::create([
            'invoice_code' => 'INV-20261202-0002',
            'outlet_id' => $outlet1->id,
            'customer_id' => $cust2->id,
            'user_id' => $kasir->id,
            'status' => 'ready',
            'payment_status' => 'unpaid',
            'payment_method' => null,
            'subtotal' => 45000,
            'discount' => 0,
            'delivery_fee' => 0,
            'total_amount' => 45000,
            'estimated_ready_at' => now()->addHours(2),
            'notes' => 'Ambil sendiri sore ini.',
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'service_id' => $createdServices[1]->id,
            'quantity' => 3,
            'unit_price' => 15000,
            'subtotal' => 45000,
        ]);

        $order3 = Order::create([
            'invoice_code' => 'INV-20261201-0098',
            'outlet_id' => $outlet2->id,
            'customer_id' => $cust3->id,
            'user_id' => $owner->id,
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'transfer',
            'subtotal' => 90000,
            'discount' => 10000,
            'delivery_fee' => 0,
            'total_amount' => 80000,
            'estimated_ready_at' => now()->subDay(),
            'notes' => 'Member VIP.',
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'service_id' => $createdServices[4]->id,
            'quantity' => 2,
            'unit_price' => 45000,
            'subtotal' => 90000,
        ]);

        Expense::create([
            'outlet_id' => $outlet1->id,
            'user_id' => $owner->id,
            'title' => 'Restock Deterjen Cair & Parfum Sakura 20L',
            'category' => 'detergen_parfum',
            'amount' => 320000,
            'expense_date' => now()->toDateString(),
            'notes' => 'Stok bulanan cabang Margonda',
        ]);
    }
}
