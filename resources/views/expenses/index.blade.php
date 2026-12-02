<x-app-layout>
    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
            @endif

            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Pengeluaran Operasional</h1>
                <p class="text-sm text-slate-500">Catat pembelian deterjen, parfum, listrik, air, dan perawatan mesin untuk perhitungan laba bersih otomatis.</p>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <form method="POST" action="{{ route('expenses.store') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 h-fit">
                    @csrf
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">+ Catat Pengeluaran</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cabang Outlet</label>
                        <select name="outlet_id" class="w-full rounded-xl border-slate-300 text-sm">
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}" @selected(Auth::user()->outlet_id == $outlet->id)>{{ $outlet->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Pengeluaran</label>
                        <input type="text" name="title" required placeholder="Misal: Beli Parfum Sakura 10 Liter" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                            <select name="category" class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="detergen_parfum">Deterjen & Parfum</option>
                                <option value="listrik_air">Listrik & Air</option>
                                <option value="gaji">Gaji Karyawan</option>
                                <option value="perawatan_mesin">Perawatan Mesin</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                            <input type="date" name="expense_date" required value="{{ now()->toDateString() }}" class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                        <input type="number" name="amount" required min="100" placeholder="150000" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-sky-600 text-white text-sm font-bold hover:bg-sky-700">Simpan Pengeluaran</button>
                </form>

                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-500">
                                <th class="py-3.5 px-4">Tanggal & Cabang</th>
                                <th class="py-3.5 px-4">Keterangan</th>
                                <th class="py-3.5 px-4">Kategori</th>
                                <th class="py-3.5 px-4 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($expenses as $exp)
                                <tr>
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-slate-900">{{ $exp->expense_date->format('d M Y') }}</div>
                                        <div class="text-xs text-slate-500">{{ $exp->outlet->name }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-slate-800">{{ $exp->title }}</td>
                                    <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ str_replace('_', ' ', ucfirst($exp->category)) }}</span></td>
                                    <td class="py-3.5 px-4 text-right font-bold text-rose-600">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-500">Belum ada data pengeluaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
