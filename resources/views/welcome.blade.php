<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LaundryKu — Smart Laundry & Live Order Tracking</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-grid-pattern {
            background-image: linear-gradient(to right, rgba(14, 165, 233, 0.08) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(14, 165, 233, 0.08) 1px, transparent 1px);
            background-size: 36px 36px;
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(0.6deg); }
        }
        @keyframes pulseGlow {
            0%, 100% { opacity: 0.45; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.08); }
        }
        @keyframes springPop {
            0% { opacity: 0; transform: scale(0.9) translateY(20px); }
            70% { opacity: 1; transform: scale(1.02) translateY(-2px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-float-slow { animation: floatSlow 5.5s ease-in-out infinite; }
        .animate-pulse-glow { animation: pulseGlow 7s ease-in-out infinite; }
        .animate-spring-pop { animation: springPop 0.42s cubic-bezier(0.22, 1, 0.36, 1) forwards; }

        .btn-shimmer { position: relative; overflow: hidden; }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: 0; left: -120%;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.35), transparent);
            transform: skewX(-20deg);
            transition: left 0.6s ease;
        }
        .btn-shimmer:hover::after { left: 140%; }

        /* Reveal sebelum masuk layar */
        .reveal-card {
            opacity: 0;
            transform: translateY(24px) scale(0.95);
            transition: opacity 0.45s ease-out, transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .reveal-card.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Hover lift instan & responsif tanpa bentrok */
        .card-interactive {
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.28s ease, border-color 0.22s ease !important;
        }
        .card-interactive.is-visible:hover,
        .card-interactive:hover {
            transform: translateY(-9px) scale(1.025) !important;
            box-shadow: 0 22px 40px -12px rgba(14, 165, 233, 0.22) !important;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-sky-500 selection:text-white" x-data="{ navVisible: true, lastY: 0 }" @scroll.window="let y = window.scrollY; if (Math.abs(y - lastY) > 15) { navVisible = (y < lastY || y < 80); lastY = y; }">
    <header :class="navVisible ? 'translate-y-0' : '-translate-y-full'" class="bg-white/85 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40 transition-transform duration-300 ease-in-out">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-sky-500 via-blue-600 to-indigo-700 text-white flex items-center justify-center font-extrabold shadow-lg shadow-sky-500/25 group-hover:scale-105 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                    </svg>
                </div>
                <div>
                    <span class="font-extrabold text-xl text-slate-900 tracking-tight">LaundryKu</span>
                    <span class="hidden sm:inline-block ml-1.5 text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200">SaaS POS</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#tracker" class="hover:text-sky-600 transition">Lacak Cucian</a>
                <a href="#layanan" class="hover:text-sky-600 transition">Daftar Harga</a>
                <a href="#keunggulan" class="hover:text-sky-600 transition">Fitur Unggulan</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 shadow-md transition">
                        <span>Dashboard</span>
                        <span>→</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 shadow-md transition">
                        <span>Login Staff / Owner</span>
                        <span class="text-sky-400">→</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <section id="tracker" class="relative overflow-hidden bg-grid-pattern pt-12 pb-20 lg:pt-20 lg:pb-24 border-b border-slate-200">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-sky-400/25 rounded-full blur-3xl pointer-events-none animate-pulse-glow"></div>
            <div class="absolute top-12 right-0 w-96 h-96 bg-indigo-400/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="grid lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-7 text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-sky-200 shadow-sm text-xs font-bold text-sky-700 mb-6">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                            <span>Real-Time QR Order Tracking • Multi-Cabang</span>
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-extrabold text-slate-900 tracking-tight leading-[1.1]">
                            Pantau Cucianmu <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-600">Secara Real-Time.</span>
                        </h1>

                        <p class="mt-5 text-slate-600 text-base sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                            Masukkan nomor invoice dari struk digital atau scan QR Code untuk melihat progres pencucian, setrika uap, estimasi selesai, hingga rincian tagihan secara transparan.
                        </p>

                        <form action="{{ route('home') }}#hasil-tracking" method="GET" class="mt-8 max-w-xl mx-auto lg:mx-0">
                            <div class="p-2 bg-white rounded-2xl border border-slate-200/90 shadow-xl shadow-slate-200/60 flex flex-col sm:flex-row gap-2">
                                <div class="flex-1 flex items-center px-3.5">
                                    <svg class="w-5 h-5 text-sky-500 mr-2.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                    </svg>
                                    <input type="text" name="invoice" value="{{ $invoice }}"
                                           placeholder="Ketik No. Invoice (misal: INV-20261202-0001)"
                                           class="w-full border-0 focus:ring-0 text-sm font-bold text-slate-900 placeholder:text-slate-400 bg-transparent">
                                </div>
                                <button type="submit" class="btn-shimmer px-7 py-3.5 rounded-xl bg-gradient-to-r from-sky-600 to-blue-700 text-white font-bold text-sm hover:from-sky-500 hover:to-blue-600 shadow-lg shadow-sky-600/25 transition shrink-0">
                                    Lacak Sekarang
                                </button>
                            </div>
                        </form>

                        <div class="mt-4 flex flex-wrap items-center justify-center lg:justify-start gap-2 text-xs text-slate-500">
                            <span class="font-medium">Klik nota demo:</span>
                            <a href="{{ route('home', ['invoice' => 'INV-20261202-0001']) }}#hasil-tracking"
                               class="px-3 py-1 rounded-lg bg-white border border-slate-200 font-bold text-sky-700 hover:border-sky-400 hover:bg-sky-50 transition shadow-sm">
                                INV-20261202-0001
                            </a>
                            <a href="{{ route('home', ['invoice' => 'INV-20261202-0002']) }}#hasil-tracking"
                               class="px-3 py-1 rounded-lg bg-white border border-slate-200 font-bold text-sky-700 hover:border-sky-400 hover:bg-sky-50 transition shadow-sm">
                                INV-20261202-0002
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="bg-slate-900 text-white rounded-3xl p-6 sm:p-7 shadow-2xl shadow-slate-900/25 border border-slate-800 relative animate-float-slow hover:border-sky-500/40 transition-colors duration-300">
                            <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                                <div>
                                    <div class="text-[11px] uppercase tracking-wider text-slate-400 font-bold">Live Preview Tracker</div>
                                    <div class="text-base font-extrabold text-white mt-0.5">INV-20261202-0001</div>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                    ● Sedang Dicuci
                                </span>
                            </div>

                            <div class="mt-5 space-y-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-8 h-8 rounded-xl bg-sky-500 text-white flex items-center justify-center text-xs font-extrabold">✓</div>
                                    <div class="flex-1">
                                        <div class="text-sm font-bold">1. Cucian Diterima & Ditimbang</div>
                                        <div class="text-xs text-slate-400">Cabang Pusat Margonda • 5.0 kg + 1 Bed Cover</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3.5">
                                    <div class="w-8 h-8 rounded-xl bg-sky-500 text-white flex items-center justify-center text-xs font-extrabold animate-pulse">2</div>
                                    <div class="flex-1">
                                        <div class="text-sm font-bold text-sky-300">2. Proses Cuci & Parfum Sakura</div>
                                        <div class="text-xs text-slate-400">Mesin #03 • Higienis terpisah 1 pelanggan 1 mesin</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3.5 opacity-45">
                                    <div class="w-8 h-8 rounded-xl bg-slate-800 text-slate-400 flex items-center justify-center text-xs font-bold">3</div>
                                    <div class="flex-1">
                                        <div class="text-sm font-bold">3. Setrika Uap & Siap Diambil</div>
                                        <div class="text-xs text-slate-400">Notifikasi otomatis terkirim ke pelanggan</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between text-xs">
                                <span class="text-slate-400">Sistem Otomasi</span>
                                <span class="font-mono text-sky-400 font-semibold">QR Receipt + Webhook API ✓</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="hasil-tracking">
                    @if($notFound || $order)
                        <div x-data="{ openModal: true, copied: false }"
                             x-show="openModal"
                             @keydown.escape.window="openModal = false"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto">

                            <!-- Backdrop Blur -->
                            <div @click="openModal = false" class="fixed inset-0 bg-slate-950/70 backdrop-blur-md"></div>

                            @if($notFound)
                                <!-- Not Found Modal Card -->
                                <div x-show="openModal"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                     class="relative z-10 w-full max-w-md bg-white rounded-3xl border border-slate-200 shadow-2xl p-7 text-center animate-spring-pop">
                                    <button @click="openModal = false" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center font-bold transition">✕</button>
                                    <div class="w-16 h-16 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-extrabold text-slate-900">Invoice Tidak Ditemukan</h3>
                                    <p class="mt-2 text-sm text-slate-500">
                                        Kode nota <span class="font-mono font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded">{{ $invoice }}</span> tidak terdaftar di sistem kami.
                                    </p>
                                    <button @click="openModal = false" class="mt-6 w-full py-3 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                                        Coba Masukkan Ulang
                                    </button>
                                </div>
                            @endif

                            @if($order)
                                @php
                                    $steps = [
                                        'received' => 'Diterima',
                                        'washing' => 'Dicuci',
                                        'ironing' => 'Disetrika',
                                        'ready' => 'Siap Diambil',
                                        'completed' => 'Selesai',
                                    ];
                                    $keys = array_keys($steps);
                                    $currentIdx = array_search($order->status, $keys);
                                    $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=' . urlencode(route('home', ['invoice' => $order->invoice_code]));
                                @endphp

                                <!-- Order Tracking Modal Card -->
                                <div x-show="openModal"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                     class="relative z-10 w-full max-w-2xl bg-white rounded-3xl border border-slate-200/80 shadow-2xl overflow-hidden my-auto animate-spring-pop">

                                    <!-- Header Gradient -->
                                    <div class="relative bg-gradient-to-br from-slate-900 via-slate-900 to-sky-950 text-white p-6 sm:p-7">
                                        <button @click="openModal = false" title="Tutup Pop-up"
                                                class="absolute top-5 right-5 w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-sm font-bold backdrop-blur transition">
                                            ✕
                                        </button>

                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pr-10">
                                            <div>
                                                <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-sky-400">
                                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                                    <span>Live Tracking Receipt</span>
                                                </div>
                                                <div class="mt-1 flex items-center gap-2.5">
                                                    <h3 class="text-2xl font-extrabold tracking-tight">{{ $order->invoice_code }}</h3>
                                                    <button type="button"
                                                            @click="navigator.clipboard.writeText('{{ $order->invoice_code }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                            class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-[11px] font-semibold text-sky-200 transition">
                                                        <span x-text="copied ? 'Tersalin ✓' : 'Salin'"></span>
                                                    </button>
                                                </div>
                                                <p class="text-xs text-slate-300 mt-1">
                                                    {{ $order->outlet->name }} • Pelanggan: <strong class="text-white">{{ $order->customer->name }}</strong>
                                                </p>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="px-3 py-1.5 rounded-full text-xs font-extrabold {{ $order->payment_status === 'paid' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-amber-500/20 text-amber-300 border border-amber-400/30' }}">
                                                    {{ $order->payment_status === 'paid' ? 'LUNAS • ' . strtoupper($order->payment_method ?? 'CASH') : 'BELUM LUNAS' }}
                                                </span>
                                                <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-sky-500 text-white shadow-lg shadow-sky-500/30">
                                                    {{ $order->status_label }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Stepper Timeline -->
                                    <div class="px-6 py-6 bg-slate-50 border-b border-slate-200/80">
                                        <div class="grid grid-cols-5 gap-2 text-center relative">
                                            @foreach($steps as $key => $label)
                                                @php
                                                    $idx = array_search($key, $keys);
                                                    $isDone = $currentIdx !== false && $idx < $currentIdx;
                                                    $isCurrent = $currentIdx !== false && $idx === $currentIdx;
                                                @endphp
                                                <div class="flex flex-col items-center relative z-10">
                                                    <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-xs font-extrabold mb-2 transition
                                                        {{ $isCurrent ? 'bg-gradient-to-br from-sky-500 to-blue-600 text-white ring-4 ring-sky-200 shadow-lg shadow-sky-500/30 scale-105' : ($isDone ? 'bg-emerald-500 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-400') }}">
                                                        {{ $isDone ? '✓' : ($idx + 1) }}
                                                    </div>
                                                    <span class="text-[11px] sm:text-xs font-bold {{ ($isDone || $isCurrent) ? 'text-slate-900' : 'text-slate-400' }}">
                                                        {{ $label }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>

                                        @if($order->estimated_ready_at)
                                            <div class="mt-5 flex justify-center">
                                                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-slate-200 text-xs text-slate-600 shadow-sm">
                                                    <span>⏱ Estimasi Selesai:</span>
                                                    <strong class="text-slate-900">{{ $order->estimated_ready_at->format('d M Y, H:i') }} WIB</strong>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Order Items + QR -->
                                    <div class="p-6 sm:p-7 space-y-5 max-h-[55vh] overflow-y-auto">
                                        <div class="flex flex-col sm:flex-row gap-5 items-start justify-between">
                                            <div class="flex-1 w-full">
                                                <h4 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 mb-3">Rincian Layanan</h4>
                                                <div class="divide-y divide-slate-100 border border-slate-100 rounded-2xl px-4 bg-slate-50/50">
                                                    @foreach($order->items as $item)
                                                        <div class="py-3 flex items-center justify-between text-sm">
                                                            <div>
                                                                <div class="font-bold text-slate-900">{{ $item->service->name }}</div>
                                                                <div class="text-xs text-slate-500">{{ rtrim(rtrim(number_format($item->quantity, 2), '0'), '.') }} {{ $item->service->unit }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                                                            </div>
                                                            <span class="font-extrabold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <!-- Mini QR Box -->
                                            <div class="shrink-0 mx-auto sm:mx-0 p-3 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                                                <img src="{{ $qrUrl }}" alt="QR {{ $order->invoice_code }}" class="w-24 h-24 rounded-xl mx-auto">
                                                <div class="text-[10px] font-bold text-slate-500 mt-1.5">Scan QR Nota</div>
                                            </div>
                                        </div>

                                        <!-- Summary -->
                                        <div class="p-4 rounded-2xl bg-sky-50/70 border border-sky-100 space-y-1.5 text-sm">
                                            @if($order->discount > 0)
                                                <div class="flex justify-between text-emerald-600 font-semibold text-xs">
                                                    <span>Diskon Member</span>
                                                    <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                                                </div>
                                            @endif
                                            @if($order->delivery_fee > 0)
                                                <div class="flex justify-between text-slate-600 text-xs">
                                                    <span>Biaya Antar-Jemput</span>
                                                    <span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                                                </div>
                                            @endif
                                            <div class="flex justify-between items-center text-base font-extrabold text-slate-900 pt-1">
                                                <span>Total Pembayaran</span>
                                                <span class="text-xl text-sky-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-end gap-2.5 pt-1">
                                            <button type="button" @click="openModal = false"
                                                    class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                                Tutup
                                            </button>
                                            <a href="{{ route('home') }}"
                                               class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                                                Lacak Nota Lain
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div></div>
        </section>

        <section id="layanan"
                 x-data="{
                     selectedSrv: null,
                     simQty: 3,
                     openService(srv) {
                         this.selectedSrv = srv;
                         this.simQty = srv.unit === 'kg' ? 3 : 1;
                     },
                     formatRp(val) {
                         return new Intl.NumberFormat('id-ID').format(Math.round(val || 0));
                     }
                 }"
                 class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-extrabold uppercase tracking-wider text-sky-600">Tarif &amp; Layanan</span>
                <h2 class="mt-2 text-3xl font-extrabold text-slate-900">Paket Perawatan Pakaian</h2>
                <p class="mt-2 text-sm text-slate-500">Klik kartu layanan untuk melihat detail pengerjaan &amp; simulasi estimasi biaya.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($services as $index => $srv)
                    @php
                        $badgeStyle = match($srv->category) {
                            'express' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'satuan' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            default => 'bg-sky-100 text-sky-800 border-sky-200',
                        };
                    @endphp
                    <div @click="openService({
                             name: @js($srv->name),
                             category: @js($srv->category),
                             unit: @js($srv->unit),
                             price: {{ (float) $srv->price }},
                             duration_hours: {{ (int) $srv->duration_hours }}
                         })"
                         class="reveal-card card-interactive cursor-pointer group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-2xl hover:shadow-sky-900/10 hover:border-sky-400 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full border {{ $badgeStyle }}">
                                    {{ $srv->category }}
                                </span>
                                <span class="text-xs font-semibold text-slate-500">⏱ Est. {{ $srv->duration_hours }} Jam</span>
                            </div>
                            <h3 class="mt-4 text-lg font-extrabold text-slate-900 group-hover:text-sky-600 transition">{{ $srv->name }}</h3>
                            <p class="mt-1.5 text-xs text-slate-400 group-hover:text-slate-600 transition">Klik kartu untuk simulasi harga →</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-baseline justify-between">
                            <div class="text-2xl font-extrabold text-slate-900">
                                Rp {{ number_format($srv->price, 0, ',', '.') }}
                                <span class="text-xs font-medium text-slate-500">/ {{ $srv->unit }}</span>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-xs font-bold text-sky-600 group-hover:bg-sky-600 group-hover:text-white transition">Detail</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Interactive Service Quick-View & Price Simulator Modal -->
            <div x-show="selectedSrv !== null"
                 style="display: none;"
                 @keydown.escape.window="selectedSrv = null"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4">

                <div @click="selectedSrv = null" class="fixed inset-0 bg-slate-950/65 backdrop-blur-md"></div>

                <div x-show="selectedSrv !== null"
                     class="relative z-10 w-full max-w-md bg-white rounded-3xl border border-slate-200 shadow-2xl overflow-hidden animate-spring-pop">
                    <div class="p-6 bg-gradient-to-br from-slate-900 to-sky-950 text-white relative">
                        <button @click="selectedSrv = null" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs font-bold transition">✕</button>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full bg-sky-500/20 text-sky-300 border border-sky-400/30" x-text="selectedSrv?.category"></span>
                        <h3 class="mt-2.5 text-xl font-extrabold" x-text="selectedSrv?.name"></h3>
                        <p class="text-xs text-slate-300 mt-1">Estimasi pengerjaan <strong class="text-white" x-text="selectedSrv?.duration_hours + ' Jam'"></strong> • 1 Mesin 1 Pelanggan</p>
                    </div>

                    <div class="p-6 space-y-5">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                            <div class="flex items-center justify-between text-xs font-bold text-slate-600">
                                <span>Simulasi Jumlah (<span x-text="selectedSrv?.unit"></span>)</span>
                                <span>Tarif: Rp <span x-text="formatRp(selectedSrv?.price)"></span>/<span x-text="selectedSrv?.unit"></span></span>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="simQty = Math.max(1, simQty - 1)" class="w-10 h-10 rounded-xl bg-white border border-slate-300 font-extrabold text-slate-700 hover:bg-slate-100">-</button>
                                <input type="number" min="1" step="0.5" x-model.number="simQty" class="flex-1 text-center rounded-xl border-slate-300 font-extrabold text-base text-slate-900">
                                <button type="button" @click="simQty = Number(simQty) + 1" class="w-10 h-10 rounded-xl bg-white border border-slate-300 font-extrabold text-slate-700 hover:bg-slate-100">+</button>
                            </div>
                            <div class="pt-2 border-t border-slate-200 flex items-center justify-between">
                                <span class="text-xs font-semibold text-slate-500">Estimasi Total Biaya</span>
                                <span class="text-xl font-extrabold text-sky-600">Rp <span x-text="formatRp((selectedSrv?.price || 0) * (simQty || 0))"></span></span>
                            </div>
                        </div>

                        <div class="flex gap-2.5">
                            <button type="button" @click="selectedSrv = null" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">Tutup</button>
                            <a href="{{ route('login') }}" class="flex-1 py-2.5 rounded-xl bg-sky-600 text-white text-center text-xs font-bold hover:bg-sky-700 shadow-md shadow-sky-600/20">Order via Kasir →</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="keunggulan" class="relative overflow-hidden bg-slate-950 text-white py-24 border-t border-slate-800/80">
            <!-- Ambient Glow Effects -->
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-indigo-500/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <!-- Section Header -->
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sky-500/10 border border-sky-400/20 text-sky-400 text-xs font-bold uppercase tracking-wider mb-4">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>Kenapa LaundryKu Berbeda</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                            Dirancang untuk <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 via-cyan-300 to-indigo-400">Kecepatan Kasir</span> &amp; Kenyamanan Pelanggan.
                        </h2>
                    </div>
                    <p class="text-slate-400 text-sm sm:text-base max-w-md leading-relaxed">
                        Menggabungkan standar higienis 1 mesin 1 pelanggan dengan sistem POS multi-cabang dan notifikasi otomatis real-time.
                    </p>
                </div>

                <!-- Bento Grid Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Card 1 (Large Feature - 7 cols): higienis & SOP -->
                    <div class="reveal-card card-interactive lg:col-span-7 group relative rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-slate-800/90 border border-slate-800 hover:border-sky-500/50 p-7 sm:p-9 overflow-hidden transition duration-300 shadow-2xl">
                        <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-sky-500/10 rounded-full blur-2xl group-hover:bg-sky-500/20 transition"></div>
                        <div class="relative z-10 flex flex-col justify-between h-full gap-8">
                            <div>
                                <div class="flex items-center justify-between gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-500 to-blue-600 text-white flex items-center justify-center shadow-lg shadow-sky-500/30">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                        </svg>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                        100% Anti Tertukar
                                    </span>
                                </div>
                                <h3 class="mt-6 text-2xl font-extrabold text-white">1 Mesin 1 Pelanggan &amp; Tagging Barcode</h3>
                                <p class="mt-3 text-slate-400 text-sm sm:text-base leading-relaxed">
                                    Setiap nota langsung terikat ke nomor mesin cuci dan rak penyimpanan khusus. Pakaian tidak pernah dicampur dengan pelanggan lain, lengkap dengan pemisahan pakaian putih dan berwarna.
                                </p>
                            </div>

                            <!-- Mini Visual Status Pills -->
                            <div class="grid grid-cols-3 gap-3 pt-4 border-t border-slate-800/90">
                                <div class="p-3 rounded-2xl bg-slate-950/70 border border-slate-800">
                                    <div class="text-xs text-slate-400">Detergen</div>
                                    <div class="text-sm font-extrabold text-sky-400 mt-0.5">Eco-Antibakteri</div>
                                </div>
                                <div class="p-3 rounded-2xl bg-slate-950/70 border border-slate-800">
                                    <div class="text-xs text-slate-400">Setrika</div>
                                    <div class="text-sm font-extrabold text-emerald-400 mt-0.5">Steam Uap Boiler</div>
                                </div>
                                <div class="p-3 rounded-2xl bg-slate-950/70 border border-slate-800">
                                    <div class="text-xs text-slate-400">Garansi</div>
                                    <div class="text-sm font-extrabold text-amber-400 mt-0.5">Cuci Ulang Gratis</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 (5 cols): QR Live Receipt -->
                    <div class="reveal-card card-interactive lg:col-span-5 group relative rounded-3xl bg-gradient-to-br from-slate-900 to-indigo-950/50 border border-slate-800 hover:border-indigo-500/50 p-7 sm:p-9 overflow-hidden transition duration-300 shadow-2xl">
                        <div class="relative z-10 flex flex-col justify-between h-full gap-6">
                            <div>
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-lg shadow-indigo-500/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625h2.25v2.25H13.5v-2.25zm4.5 0h2.25v2.25H18v-2.25zm-2.25 2.25H18v2.25h-2.25v-2.25zm2.25 2.25h2.25v2.25H18v-2.25zm-4.5 0h2.25v2.25H13.5v-2.25z" />
                                    </svg>
                                </div>
                                <h3 class="mt-6 text-2xl font-extrabold text-white">Struk Digital &amp; QR Tracker</h3>
                                <p class="mt-3 text-slate-400 text-sm leading-relaxed">
                                    Tanpa install aplikasi tambahan. Pelanggan cukup arahkan kamera HP ke QR Code di nota untuk melihat posisi cucian secara langsung.
                                </p>
                            </div>

                            <!-- Simulated Scan Card -->
                            <div class="p-4 rounded-2xl bg-slate-950/80 border border-indigo-500/25 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-white p-1.5 shrink-0">
                                        <div class="w-full h-full bg-slate-900 rounded-sm grid grid-cols-2 gap-0.5 p-0.5">
                                            <span class="bg-white"></span><span class="bg-sky-400"></span>
                                            <span class="bg-sky-400"></span><span class="bg-white"></span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-white">Instant QR Scan</div>
                                        <div class="text-[11px] text-indigo-300 font-mono">/track/INV-2026...</div>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 text-[11px] font-bold">Live 24/7</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 (4 cols): Webhook & Notification -->
                    <div class="reveal-card card-interactive lg:col-span-4 group rounded-3xl bg-slate-900/90 border border-slate-800 hover:border-emerald-500/50 p-7 transition duration-300 shadow-xl flex flex-col justify-between gap-6">
                        <div>
                            <div class="w-11 h-11 rounded-2xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-extrabold text-white">Notifikasi Otomatis Siap Ambil</h3>
                            <p class="mt-2 text-sm text-slate-400 leading-relaxed">
                                Terintegrasi Webhook API (n8n / WhatsApp / Telegram) yang langsung mengirim pesan ke pelanggan begitu status berubah menjadi <em>Siap Diambil</em>.
                            </p>
                        </div>
                        <div class="text-xs font-mono text-emerald-400 bg-emerald-950/50 border border-emerald-500/20 px-3 py-2 rounded-xl">
                            POST /webhook/order.status_ready → 200 OK
                        </div>
                    </div>

                    <!-- Card 4 (4 cols): Multi-Branch & Poin -->
                    <div class="reveal-card card-interactive lg:col-span-4 group rounded-3xl bg-slate-900/90 border border-slate-800 hover:border-amber-500/50 p-7 transition duration-300 shadow-xl flex flex-col justify-between gap-6">
                        <div>
                            <div class="w-11 h-11 rounded-2xl bg-amber-500/15 text-amber-400 border border-amber-500/30 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-extrabold text-white">Multi-Cabang &amp; Poin Loyalitas</h3>
                            <p class="mt-2 text-sm text-slate-400 leading-relaxed">
                                Satu akun member berlaku di seluruh cabang LaundryKu. Kumpulkan poin otomatis setiap kelipatan transaksi Rp 10.000 untuk potongan diskon.
                            </p>
                        </div>
                        <div class="flex items-center justify-between text-xs text-amber-300 bg-amber-950/40 border border-amber-500/20 px-3 py-2 rounded-xl font-bold">
                            <span>Reward Member</span>
                            <span>+1 Poin / Rp 10.000</span>
                        </div>
                    </div>

                    <!-- Card 5 (4 cols): Express & Payment -->
                    <div class="reveal-card card-interactive lg:col-span-4 group rounded-3xl bg-slate-900/90 border border-slate-800 hover:border-sky-500/50 p-7 transition duration-300 shadow-xl flex flex-col justify-between gap-6">
                        <div>
                            <div class="w-11 h-11 rounded-2xl bg-sky-500/15 text-sky-400 border border-sky-500/30 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-extrabold text-white">Layanan Kilat 6 Jam &amp; QRIS</h3>
                            <p class="mt-2 text-sm text-slate-400 leading-relaxed">
                                Butuh pakaian bersih mendadak? Pilih paket Express 6 Jam dengan pembayaran fleksibel tunai, QRIS instan, atau transfer bank terverifikasi.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 text-[11px] font-bold text-slate-300">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700">QRIS</span>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700">Transfer</span>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700">Cash</span>
                        </div>
                    </div>
                </div>

                <!-- Bottom CTA Banner -->
                <div class="mt-12 rounded-3xl bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-700 p-8 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl shadow-sky-900/40">
                    <div>
                        <h3 class="text-2xl font-extrabold text-white">Siap Kelola Bisnis Laundry Lebih Modern?</h3>
                        <p class="text-sky-100 text-sm mt-1">Masuk ke Portal Staff / Owner untuk mencoba POS Kasir, Grafik Laba Bersih, dan Webhook Otomasi.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <a href="#tracker" class="px-5 py-3 rounded-xl bg-white/15 hover:bg-white/25 text-white text-sm font-bold backdrop-blur transition">
                            Coba Lacak Nota
                        </a>
                        <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-white text-slate-900 hover:bg-slate-100 text-sm font-extrabold shadow-lg transition">
                            Masuk ke Dashboard →
                        </a>
                    </div>
                </div>
            </div>
        </section></section>
    </main>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        <div class="max-w-7xl mx-auto px-4">
            © {{ date('Y') }} <strong class="text-white">LaundryKu SaaS POS</strong> — Multi-Branch Laundry Management & Live Tracking System.
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.reveal-card');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, i) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('is-visible');
                        }, Math.min(i * 45, 220));
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08 });

            cards.forEach(card => observer.observe(card));
        });
    </script>
</body>
</html>
