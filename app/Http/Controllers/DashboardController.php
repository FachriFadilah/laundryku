<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\WebhookLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $outlets = Outlet::where('is_active', true)->get();

        $selectedOutletId = $user->isOwner()
            ? $request->query('outlet_id')
            : $user->outlet_id;

        $orderQuery = Order::with(['customer', 'outlet', 'items.service'])
            ->when($selectedOutletId, fn ($q) => $q->where('outlet_id', $selectedOutletId));

        $todayRevenue = (clone $orderQuery)->whereDate('created_at', today())->where('payment_status', 'paid')->sum('total_amount');
        $monthRevenue = (clone $orderQuery)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->where('payment_status', 'paid')->sum('total_amount');
        $monthExpense = Expense::when($selectedOutletId, fn ($q) => $q->where('outlet_id', $selectedOutletId))
            ->whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year)->sum('amount');

        $activeCount = (clone $orderQuery)->whereIn('status', ['received', 'washing', 'ironing'])->count();
        $readyCount = (clone $orderQuery)->where('status', 'ready')->count();
        $unpaidAmount = (clone $orderQuery)->where('payment_status', 'unpaid')->where('status', '!=', 'cancelled')->sum('total_amount');

        $chartDays = collect(range(6, 0))->map(function ($daysAgo) use ($selectedOutletId) {
            $date = now()->subDays($daysAgo);
            $rev = Order::when($selectedOutletId, fn ($q) => $q->where('outlet_id', $selectedOutletId))
                ->whereDate('created_at', $date->toDateString())
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            return [
                'label' => $date->format('d M'),
                'amount' => (float) $rev,
            ];
        });
        $maxChartAmount = max(1, (float) $chartDays->max('amount'));

        $statusFilter = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $orders = (clone $orderQuery)
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('invoice_code', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $webhookLogs = class_exists(WebhookLog::class)
            ? WebhookLog::with('order')->latest()->take(5)->get()
            : collect();

        return view('dashboard', compact(
            'outlets', 'selectedOutletId', 'todayRevenue', 'monthRevenue',
            'monthExpense', 'activeCount', 'readyCount', 'unpaidAmount',
            'orders', 'statusFilter', 'search', 'chartDays', 'maxChartAmount', 'webhookLogs'
        ));
    }
}
