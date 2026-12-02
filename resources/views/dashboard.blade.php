<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-2.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Header & Action Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dashboard Operasional</h1>
                    <p class="text-sm text-slate-500">Ringkasan omzet, grafik pendapatan 7 hari, antrean cucian, dan log webhook otomasi.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if(Auth::user()->isOwner())
                        <form method="GET" action="{{ route('dashboard') }}">
                            <select name="outlet_id" onchange="this.form.submit()"
                                    class="rounded-xl border-slate-300 text-sm font-semibold text-slate-700 focus:border-sky-500 focus:ring-sky-500">
                                <option value="">Semua Cabang ({{ $outlets->count() }})</option>
                                @foreach($outlets as $outlet)
                                    <option value="{{ $outlet->id }}" @selected($selectedOutletId == $outlet->id)>
                                        {{ $outlet->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    @endif

                    <a href="{{ route('pos.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-blue-700 text-white text-sm font-bold hover:from-sky-500 hover:to-blue-600 shadow-md shadow-sky-600/20 transition">
                        <span>+ Transaksi Baru (POS)</span>
                    </a>
                </div>
            </div>

            <!-- 4 KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:border-sky-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Omzet Hari Ini</span>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">Rp</span>
                    </div>
                    <div class="mt-3 text-2xl font-extrabold text-slate-900">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                    <div class="mt-1 text-xs text-emerald-600 font-semibold">Transaksi lunas terverifikasi</div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:border-sky-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Sedang Diproses</span>
                        <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold text-xs">⚙</span>
                    </div>
                    <div class="mt-3 text-2xl font-extrabold text-sky-600">{{ $activeCount }} <span class="text-sm font-semibold text-slate-400">nota</span></div>
                    <div class="mt-1 text-xs text-slate-500">Diterima • Dicuci • Setrika</div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:border-sky-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Siap Diambil</span>
                        <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">✓</span>
                    </div>
                    <div class="mt-3 text-2xl font-extrabold text-amber-600">{{ $readyCount }} <span class="text-sm font-semibold text-slate-400">nota</span></div>
                    <div class="mt-1 text-xs text-slate-500">Menunggu pengambilan / kurir</div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm hover:border-sky-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                            {{ Auth::user()->isOwner() ? 'Laba Bersih Bulan Ini' : 'Tagihan Belum Lunas' }}
                        </span>
                        <span class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">%</span>
                    </div>
                    @if(Auth::user()->isOwner())
                        @php $netProfit = $monthRevenue - $monthExpense; @endphp
                        <div class="mt-3 text-2xl font-extrabold {{ $netProfit >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            Rp {{ number_format($netProfit, 0, ',', '.') }}
                        </div>
                        <div class="mt-1 text-[11px] text-slate-500">Omzet Rp {{ number_format($monthRevenue, 0, ',', '.') }} - Biaya Rp {{ number_format($monthExpense, 0, ',', '.') }}</div>
                    @else
                        <div class="mt-3 text-2xl font-extrabold text-rose-600">Rp {{ number_format($unpaidAmount, 0, ',', '.') }}</div>
                        <div class="mt-1 text-xs text-slate-500">Ditagih saat pengambilan</div>
                    @endif
                </div>
            </div>

            <!-- Analytics Chart (7 Hari) + Webhook Automation Monitor -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Grafik Omzet 7 Hari Terakhir -->
                <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Tren Omzet 7 Hari Terakhir</h2>
                            <p class="text-xs text-slate-500">Akumulasi pembayaran lunas harian berdasarkan filter cabang aktif.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                            Live Chart
                        </span>
                    </div>

                    <div class="h-48 flex items-end justify-between gap-3 pt-6 px-2 border-b border-slate-100">
                        @foreach($chartDays as $day)
                            @php
                                $heightPercent = $day['amount'] > 0 ? max(12, round(($day['amount'] / $maxChartAmount) * 100)) : 6;
                            @endphp
                            <div class="flex-1 flex flex-col items-center group h-full justify-end">
                                <div class="mb-2 opacity-0 group-hover:opacity-100 transition text-[10px] font-extrabold bg-slate-900 text-white px-2 py-1 rounded-lg whitespace-nowrap shadow">
                                    Rp {{ number_format($day['amount'], 0, ',', '.') }}
                                </div>
                                <div style="height: {{ $heightPercent }}%"
                                     class="w-full max-w-[44px] rounded-t-xl transition-all duration-300 {{ $day['amount'] > 0 ? 'bg-gradient-to-t from-sky-600 to-cyan-400 group-hover:from-blue-700 group-hover:to-sky-400 shadow-sm' : 'bg-slate-100' }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-between gap-3 pt-3 px-2 text-center">
                        @foreach($chartDays as $day)
                            <div class="flex-1 text-[11px] font-bold text-slate-500">{{ $day['label'] }}</div>
                        @endforeach
                    </div>
                </div>

                <!-- Monitor Webhook Otomasi (n8n / Telegram / WA) -->
                <div class="lg:col-span-5 bg-slate-900 text-white p-6 rounded-2xl border border-slate-800 shadow-lg flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-sky-400">Webhook Automation Log</h2>
                                </div>
                                <p class="text-xs text-slate-400 mt-0.5">Event JSON otomatis ke n8n / Telegram / WhatsApp</p>
                            </div>
                            <span class="text-[10px] font-mono px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 border border-slate-700">
                                REST API Ready
                            </span>
                        </div>

                        <div class="space-y-2.5 mt-4">
                            @forelse($webhookLogs as $log)
                                <div class="p-3 rounded-xl bg-slate-950/80 border border-slate-800 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-mono font-bold text-sky-300 truncate">{{ $log->event }}</span>
                                            <span class="text-[10px] text-slate-500">• {{ $log->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="text-[11px] text-slate-400 truncate mt-0.5">
                                            Nota: <strong class="text-slate-200">{{ $log->order?->invoice_code }}</strong> ({{ $log->payload['customer']['name'] ?? '-' }})
                                        </div>
                                    </div>
                                    <span class="shrink-0 px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                        {{ $log->delivery_status }}
                                    </span>
                                </div>
                            @empty
                                <div class="p-5 rounded-xl bg-slate-950/60 border border-dashed border-slate-800 text-center text-xs text-slate-400">
                                    Ubah status cucian di tabel bawah untuk memicu event webhook otomatis pertama!
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between text-[11px] text-slate-400">
                        <span>Public API Endpoint:</span>
                        <code class="text-sky-400 font-mono">/api/orders/{invoice}</code>
                    </div>
                </div>
            </div>

            <!-- Tabel Antrean & Manajemen Order -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1.5">
                        @php
                            $tabs = [
                                '' => 'Semua',
                                'received' => 'Diterima',
                                'washing' => 'Dicuci',
                                'ironing' => 'Setrika',
                                'ready' => 'Siap Diambil',
                                'completed' => 'Selesai',
                            ];
                        @endphp
                        @foreach($tabs as $key => $label)
                            <a href="{{ route('dashboard', array_filter(['outlet_id' => $selectedOutletId, 'status' => $key, 'q' => $search])) }}"
                               class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ (string)$statusFilter === (string)$key ? 'bg-sky-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <form method="GET" action="{{ route('dashboard') }}" class="flex gap-2">
                        @if($selectedOutletId)
                            <input type="hidden" name="outlet_id" value="{{ $selectedOutletId }}">
                        @endif
                        @if($statusFilter)
                            <input type="hidden" name="status" value="{{ $statusFilter }}">
                        @endif
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari invoice / nama / HP..."
                               class="rounded-xl border-slate-300 text-xs px-3.5 py-2 focus:border-sky-500 focus:ring-sky-500">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800">Cari</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold uppercase text-slate-500">
                                <th class="py-3.5 px-4">Invoice & Cabang</th>
                                <th class="py-3.5 px-4">Pelanggan</th>
                                <th class="py-3.5 px-4">Layanan</th>
                                <th class="py-3.5 px-4">Total & Pembayaran</th>
                                <th class="py-3.5 px-4">Status Cucian (Trigger Webhook)</th>
                                <th class="py-3.5 px-4 text-right">Nota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($orders as $order)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-4">
                                        <div class="font-extrabold text-slate-900">{{ $order->invoice_code }}</div>
                                        <div class="text-xs text-slate-500">{{ $order->outlet->name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $order->created_at->format('d M Y H:i') }}</div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-slate-800">{{ $order->customer->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $order->customer->phone }}</div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="space-y-0.5 text-xs text-slate-700">
                                            @foreach($order->items as $item)
                                                <div>• {{ $item->service->name }} ({{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->service->unit }})</div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-extrabold text-slate-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                                        @if($order->payment_status === 'paid')
                                            <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-800">
                                                LUNAS ({{ strtoupper($order->payment_method ?? 'CASH') }})
                                            </span>
                                        @else
                                            <form method="POST" action="{{ route('orders.pay', $order) }}" class="mt-1 flex items-center gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <select name="payment_method" class="rounded-lg border-amber-300 bg-amber-50 text-[11px] py-0.5 px-1.5 font-bold text-amber-900">
                                                    <option value="cash">Cash</option>
                                                    <option value="qris">QRIS</option>
                                                    <option value="transfer">Transfer</option>
                                                </select>
                                                <button type="submit" class="px-2.5 py-0.5 rounded-lg bg-amber-600 text-white text-[11px] font-bold hover:bg-amber-700">
                                                    Lunasi
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <form method="POST" action="{{ route('orders.status', $order) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()"
                                                    class="rounded-xl border-slate-300 text-xs font-bold py-1.5 px-2.5
                                                    {{ $order->status === 'ready' ? 'bg-amber-50 text-amber-800 border-amber-300' : ($order->status === 'completed' ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : 'bg-sky-50 text-sky-800 border-sky-200') }}">
                                                <option value="received" @selected($order->status === 'received')>1. Diterima</option>
                                                <option value="washing" @selected($order->status === 'washing')>2. Sedang Dicuci</option>
                                                <option value="ironing" @selected($order->status === 'ironing')>3. Proses Setrika</option>
                                                <option value="ready" @selected($order->status === 'ready')>4. Siap Diambil</option>
                                                <option value="completed" @selected($order->status === 'completed')>5. Selesai</option>
                                                <option value="cancelled" @selected($order->status === 'cancelled')>Dibatalkan</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <a href="{{ route('orders.receipt', $order) }}" target="_blank"
                                           class="inline-flex items-center px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 hover:border-sky-300 transition">
                                            Struk / QR
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-sm text-slate-500">
                                        Belum ada data transaksi pada filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($orders->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
