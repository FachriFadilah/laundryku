<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();
        $outlets = Outlet::where('is_active', true)->get();
        $defaultOutletId = $user->outlet_id ?? $outlets->first()?->id;
        $services = Service::where('is_active', true)->orderBy('category')->orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();

        return view('pos.create', compact('outlets', 'defaultOutletId', 'services', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'outlet_id' => ['required', 'exists:outlets,id'],
            'customer_mode' => ['required', 'in:existing,new'],
            'customer_id' => ['required_if:customer_mode,existing', 'nullable', 'exists:customers,id'],
            'customer_name' => ['required_if:customer_mode,new', 'nullable', 'string', 'max:120'],
            'customer_phone' => ['required_if:customer_mode,new', 'nullable', 'string', 'max:30'],
            'customer_address' => ['nullable', 'string', 'max:255'],
            'payment_status' => ['required', 'in:unpaid,paid'],
            'payment_method' => ['nullable', 'in:cash,qris,transfer,midtrans'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'delivery_fee' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_id' => ['required', 'exists:services,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.1'],
        ]);

        $order = DB::transaction(function () use ($validated, $request) {
            if ($validated['customer_mode'] === 'new') {
                $customer = Customer::firstOrCreate(
                    ['phone' => trim($validated['customer_phone'])],
                    ['name' => trim($validated['customer_name']), 'address' => $validated['customer_address'] ?? null, 'points' => 0]
                );
            } else {
                $customer = Customer::findOrFail($validated['customer_id']);
            }

            $subtotal = 0;
            $maxHours = 24;
            $preparedItems = [];

            foreach ($validated['items'] as $row) {
                $service = Service::findOrFail($row['service_id']);
                $qty = (float) $row['quantity'];
                $lineTotal = round($service->price * $qty, 2);
                $subtotal += $lineTotal;
                $maxHours = max($maxHours, (int) $service->duration_hours);

                $preparedItems[] = [
                    'service_id' => $service->id,
                    'quantity' => $qty,
                    'unit_price' => $service->price,
                    'subtotal' => $lineTotal,
                ];
            }

            $discount = (float) ($validated['discount'] ?? 0);
            $deliveryFee = (float) ($validated['delivery_fee'] ?? 0);
            $totalAmount = max(0, $subtotal - $discount + $deliveryFee);
            $invoiceCode = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $order = Order::create([
                'invoice_code' => $invoiceCode,
                'outlet_id' => $validated['outlet_id'],
                'customer_id' => $customer->id,
                'user_id' => $request->user()->id,
                'status' => 'received',
                'payment_status' => $validated['payment_status'],
                'payment_method' => $validated['payment_status'] === 'paid' ? ($validated['payment_method'] ?? 'cash') : null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $totalAmount,
                'estimated_ready_at' => now()->addHours($maxHours),
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create(array_merge($item, ['order_id' => $order->id]));
            }

            $earnedPoints = (int) floor($totalAmount / 10000);
            if ($earnedPoints > 0) {
                $customer->increment('points', $earnedPoints);
            }

            return $order;
        });

        return redirect()->route('orders.receipt', $order)->with('success', "Transaksi {$order->invoice_code} berhasil dibuat!");
    }
}
