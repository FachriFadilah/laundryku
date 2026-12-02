<x-app-layout>
    <div class="py-8" x-data="posApp({
        services: @js($services),
        defaultOutletId: @js($defaultOutletId)
    })">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Kasir POS Laundry</h1>
                    <p class="text-sm text-slate-500">Input timbangan kiloan, item satuan, dan cetak nota digital QR otomatis.</p>
                </div>
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">← Kembali ke Dashboard</a>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pos.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @csrf
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">1. Cabang & Data Pelanggan</h2>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Cabang Outlet</label>
                                <select name="outlet_id" class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                                    @foreach($outlets as $outlet)
                                        <option value="{{ $outlet->id }}" @selected($defaultOutletId == $outlet->id)>{{ $outlet->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Pelanggan</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" @click="customerMode = 'existing'"
                                            :class="customerMode === 'existing' ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-700 border-slate-300'"
                                            class="py-2 px-3 rounded-xl border text-xs font-bold transition">
                                        Pelanggan Lama
                                    </button>
                                    <button type="button" @click="customerMode = 'new'"
                                            :class="customerMode === 'new' ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-slate-700 border-slate-300'"
                                            class="py-2 px-3 rounded-xl border text-xs font-bold transition">
                                        + Pelanggan Baru
                                    </button>
                                </div>
                                <input type="hidden" name="customer_mode" :value="customerMode">
                            </div>
                        </div>

                        <div x-show="customerMode === 'existing'">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Pelanggan</label>
                            <select name="customer_id" class="w-full rounded-xl border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->id }}">{{ $cust->name }} — {{ $cust->phone }} ({{ $cust->points }} Poin)</option>
                                @endforeach
                            </select>
                        </div>

                        <div x-show="customerMode === 'new'" class="grid sm:grid-cols-2 gap-4" style="display: none;">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelanggan *</label>
                                <input type="text" name="customer_name" placeholder="Nama lengkap" class="w-full rounded-xl border-slate-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp *</label>
                                <input type="text" name="customer_phone" placeholder="0812xxxxxxxx" class="w-full rounded-xl border-slate-300 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Antar-Jemput (Opsional)</label>
                                <input type="text" name="customer_address" placeholder="Alamat lengkap pelanggan" class="w-full rounded-xl border-slate-300 text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4">2. Pilih Layanan Laundry</h2>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <template x-for="srv in services" :key="srv.id">
                                <button type="button" @click="addItem(srv)"
                                        class="text-left p-4 rounded-xl border border-slate-200 hover:border-sky-500 hover:bg-sky-50/40 transition flex items-center justify-between">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-slate-100 text-slate-600" x-text="srv.category"></span>
                                        <div class="font-bold text-slate-900 text-sm mt-1" x-text="srv.name"></div>
                                        <div class="text-xs text-sky-600 font-semibold mt-0.5">
                                            Rp <span x-text="formatNumber(srv.price)"></span> / <span x-text="srv.unit"></span>
                                        </div>
                                    </div>
                                    <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 font-bold flex items-center justify-center">+</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm h-fit space-y-5">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">3. Keranjang & Pembayaran</h2>

                    <div class="space-y-3">
                        <template x-if="cart.length === 0">
                            <div class="p-6 text-center rounded-xl border border-dashed border-slate-300 text-xs text-slate-400">
                                Klik layanan di sebelah kiri untuk menambahkan ke nota.
                            </div>
                        </template>

                        <template x-for="(item, index) in cart" :key="item.service_id">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="text-xs font-bold text-slate-900" x-text="item.name"></div>
                                        <div class="text-[11px] text-slate-500">Rp <span x-text="formatNumber(item.price)"></span> / <span x-text="item.unit"></span></div>
                                    </div>
                                    <button type="button" @click="removeItem(index)" class="text-xs text-rose-600 font-bold hover:underline">Hapus</button>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <input type="hidden" :name="`items[${index}][service_id]`" :value="item.service_id">
                                        <input type="number" step="0.1" min="0.1" :name="`items[${index}][quantity]`" x-model.number="item.quantity"
                                               class="w-24 rounded-lg border-slate-300 text-xs font-bold py-1 px-2">
                                        <span class="text-xs text-slate-600 font-medium" x-text="item.unit"></span>
                                    </div>
                                    <div class="text-xs font-extrabold text-slate-900">
                                        Rp <span x-text="formatNumber(item.price * item.quantity)"></span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Diskon (Rp)</label>
                            <input type="number" min="0" name="discount" x-model.number="discount" class="w-full rounded-xl border-slate-300 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Antar-Jemput (Rp)</label>
                            <input type="number" min="0" name="delivery_fee" x-model.number="deliveryFee" class="w-full rounded-xl border-slate-300 text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Status Bayar</label>
                            <select name="payment_status" x-model="paymentStatus" class="w-full rounded-xl border-slate-300 text-xs font-semibold">
                                <option value="unpaid">Bayar Nanti (Unpaid)</option>
                                <option value="paid">Lunas Sekarang (Paid)</option>
                            </select>
                        </div>
                        <div x-show="paymentStatus === 'paid'">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Metode Bayar</label>
                            <select name="payment_method" class="w-full rounded-xl border-slate-300 text-xs font-semibold">
                                <option value="cash">Tunai (Cash)</option>
                                <option value="qris">QRIS</option>
                                <option value="transfer">Transfer Bank</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Catatan Cucian</label>
                        <textarea name="notes" rows="2" placeholder="Misal: Pisahkan baju luntur, parfum lavender..." class="w-full rounded-xl border-slate-300 text-xs"></textarea>
                    </div>

                    <div class="p-4 rounded-xl bg-sky-50 border border-sky-200 space-y-1">
                        <div class="flex justify-between text-xs text-slate-600">
                            <span>Subtotal</span>
                            <span>Rp <span x-text="formatNumber(subtotal())"></span></span>
                        </div>
                        <div class="flex justify-between text-base font-extrabold text-slate-900 pt-1">
                            <span>Total Akhir</span>
                            <span class="text-sky-700">Rp <span x-text="formatNumber(grandTotal())"></span></span>
                        </div>
                    </div>

                    <button type="submit" :disabled="cart.length === 0"
                            class="w-full py-3.5 rounded-xl bg-sky-600 text-white font-bold text-sm hover:bg-sky-700 disabled:opacity-40 shadow-sm transition">
                        Simpan & Cetak Struk QR →
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function posApp({ services, defaultOutletId }) {
            return {
                services,
                customerMode: 'existing',
                cart: [],
                discount: 0,
                deliveryFee: 0,
                paymentStatus: 'paid',
                addItem(srv) {
                    const existing = this.cart.find(i => i.service_id === srv.id);
                    if (existing) {
                        existing.quantity = Number((existing.quantity + 1).toFixed(2));
                    } else {
                        this.cart.push({
                            service_id: srv.id,
                            name: srv.name,
                            unit: srv.unit,
                            price: Number(srv.price),
                            quantity: 1
                        });
                    }
                },
                removeItem(idx) {
                    this.cart.splice(idx, 1);
                },
                subtotal() {
                    return this.cart.reduce((sum, i) => sum + (i.price * (Number(i.quantity) || 0)), 0);
                },
                grandTotal() {
                    return Math.max(0, this.subtotal() - (Number(this.discount) || 0) + (Number(this.deliveryFee) || 0));
                },
                formatNumber(val) {
                    return new Intl.NumberFormat('id-ID').format(Math.round(val || 0));
                }
            }
        }
    </script>
</x-app-layout>
