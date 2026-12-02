<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderWebhookService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function updateStatus(Request $request, Order $order, OrderWebhookService $webhook)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:received,washing,ironing,ready,completed,cancelled'],
        ]);

        $order->update(['status' => $validated['status']]);
        $webhook->dispatch($order, 'order.status_' . $validated['status']);

        return back()->with('success', "Status {$order->invoice_code} diperbarui menjadi {$order->status_label} & webhook dipicu.");
    }

    public function markPaid(Request $request, Order $order, OrderWebhookService $webhook)
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:cash,qris,transfer,midtrans'],
        ]);

        $order->update([
            'payment_status' => 'paid',
            'payment_method' => $validated['payment_method'],
        ]);

        $webhook->dispatch($order, 'order.payment_paid');

        return back()->with('success', "Pembayaran {$order->invoice_code} lunas via " . strtoupper($validated['payment_method']) . ".");
    }

    public function receipt(Order $order)
    {
        $order->load(['outlet', 'customer', 'cashier', 'items.service']);
        return view('orders.receipt', compact('order'));
    }

    public function apiShow(string $invoice)
    {
        $order = Order::with(['outlet:id,name,code,phone', 'customer:id,name,phone,points', 'items.service:id,name,unit'])
            ->where('invoice_code', $invoice)
            ->first();

        if (! $order) {
            return response()->json(['success' => false, 'message' => 'Invoice tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'invoice_code' => $order->invoice_code,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'payment_status' => $order->payment_status,
                'total_amount' => (float) $order->total_amount,
                'estimated_ready_at' => $order->estimated_ready_at?->toIso8601String(),
                'outlet' => $order->outlet,
                'customer' => $order->customer,
                'items' => $order->items,
            ],
        ]);
    }
}
