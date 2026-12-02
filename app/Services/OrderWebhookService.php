<?php

namespace App\Services;

use App\Models\Order;
use App\Models\WebhookLog;
use Illuminate\Support\Facades\Http;

class OrderWebhookService
{
    public function dispatch(Order $order, string $event): void
    {
        $order->loadMissing(['customer', 'outlet', 'items.service']);

        $payload = [
            'event' => $event,
            'timestamp' => now()->toIso8601String(),
            'invoice_code' => $order->invoice_code,
            'outlet' => [
                'code' => $order->outlet->code,
                'name' => $order->outlet->name,
            ],
            'customer' => [
                'name' => $order->customer->name,
                'phone' => $order->customer->phone,
                'points' => $order->customer->points,
            ],
            'status' => $order->status,
            'status_label' => $order->status_label,
            'payment_status' => $order->payment_status,
            'total_amount' => (float) $order->total_amount,
            'tracking_url' => route('home', ['invoice' => $order->invoice_code]),
        ];

        $webhookUrl = config('services.n8n.laundry_webhook');
        $deliveryStatus = 'queued_ready';

        if (! empty($webhookUrl)) {
            try {
                $response = Http::timeout(4)->post($webhookUrl, $payload);
                $deliveryStatus = $response->successful() ? 'sent_200' : 'failed_' . $response->status();
            } catch (\Throwable $e) {
                $deliveryStatus = 'error_timeout';
            }
        }

        WebhookLog::create([
            'order_id' => $order->id,
            'event' => $event,
            'target_url' => $webhookUrl ?: 'N8N_LAUNDRY_WEBHOOK_URL (Belum diset di .env)',
            'payload' => $payload,
            'delivery_status' => $deliveryStatus,
        ]);
    }
}
