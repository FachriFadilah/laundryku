<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $invoice = trim((string) $request->query('invoice', ''));
        $order = null;
        $notFound = false;

        if ($invoice !== '') {
            $order = Order::with(['outlet', 'customer', 'items.service'])
                ->where('invoice_code', $invoice)
                ->first();

            if (! $order) {
                $notFound = true;
            }
        }

        $services = Service::where('is_active', true)->orderBy('category')->get();

        return view('welcome', compact('order', 'invoice', 'notFound', 'services'));
    }
}
