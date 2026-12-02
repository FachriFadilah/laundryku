<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $order->invoice_code }} — LaundryKu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-slate-100 py-8 px-4 text-slate-800 antialiased">
    @php
        $trackingUrl = route('home', ['invoice' => $order->invoice_code]);
        $qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' . urlencode($trackingUrl);
    @endphp

    <div class="max-w-md mx-auto space-y-4">
        <div class="no-print flex items-center justify-between gap-2">
            <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">
                ← Dashboard
            </a>
            <div class="flex gap-2">
                <a href="{{ $trackingUrl }}" target="_blank" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-sky-700 hover:bg-sky-50">
                    Lihat Tracker ↗
                </a>
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-sky-600 text-white text-xs font-bold hover:bg-sky-700 shadow-sm">
                    Cetak Nota
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="text-center border-b border-dashed border-slate-300 pb-4">
                <div class="font-extrabold text-xl text-slate-900 tracking-tight">{{ $order->outlet->name }}</div>
                <div class="text-xs text-slate-500 mt-0.5">{{ $order->outlet->address }}</div>
                <div class="text-xs text-slate-500">Telp/WA: {{ $order->outlet->phone }}</div>
            </div>

            <div class="text-xs space-y-1.5 border-b border-dashed border-slate-300 pb-4">
                <div class="flex justify-between">
                    <span class="text-slate-500">No. Invoice</span>
                    <span class="font-bold text-slate-900">{{ $order->invoice_code }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Tanggal Masuk</span>
                    <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Estimasi Selesai</span>
                    <span class="font-semibold">{{ $order->estimated_ready_at?->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Pelanggan</span>
                    <span class="font-bold">{{ $order->customer->name }} ({{ $order->customer->phone }})</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Kasir</span>
                    <span>{{ $order->cashier->name }}</span>
                </div>
            </div>

            <div class="space-y-2.5 border-b border-dashed border-slate-300 pb-4 text-xs">
                @foreach($order->items as $item)
                    <div>
                        <div class="font-bold text-slate-900">{{ $item->service->name }}</div>
                        <div class="flex justify-between text-slate-600">
                            <span>{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->service->unit }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                            <span class="font-semibold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="space-y-1.5 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount > 0)
                    <div class="flex justify-between text-emerald-600">
                        <span>Diskon</span>
                        <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                    </div>
                @endif
                @if($order->delivery_fee > 0)
                    <div class="flex justify-between text-slate-600">
                        <span>Biaya Antar-Jemput</span>
                        <span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-base font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                    <span>TOTAL</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between pt-1">
                    <span class="text-slate-500">Status Pembayaran</span>
                    <span class="font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $order->payment_status === 'paid' ? 'LUNAS (' . strtoupper($order->payment_method ?? 'CASH') . ')' : 'BELUM LUNAS' }}
                    </span>
                </div>
            </div>

            <div class="pt-4 border-t border-dashed border-slate-300 text-center space-y-2">
                <img src="{{ $qrApiUrl }}" alt="QR Tracking {{ $order->invoice_code }}" class="w-32 h-32 mx-auto rounded-lg border border-slate-200 p-1">
                <div class="text-[11px] font-semibold text-slate-700">Scan QR untuk Cek Progres Cucian Live</div>
                <div class="text-[10px] text-slate-400 break-all">{{ $trackingUrl }}</div>
            </div>
        </div>
    </div>
</body>
</html>
