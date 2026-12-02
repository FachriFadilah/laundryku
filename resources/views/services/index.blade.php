<x-app-layout>
    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('success') }}</div>
            @endif

            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Katalog Paket Layanan</h1>
                <p class="text-sm text-slate-500">Atur tarif kiloan, satuan, dan express yang tampil di kasir maupun halaman pelanggan.</p>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <form method="POST" action="{{ route('services.store') }}" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 h-fit">
                    @csrf
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">+ Tambah Paket Baru</h2>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Layanan</label>
                        <input type="text" name="name" required placeholder="Misal: Cuci Karpet Tebal" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                            <select name="category" class="w-full rounded-xl border-slate-300 text-sm">
                                <option value="kiloan">Kiloan</option>
                                <option value="satuan">Satuan</option>
                                <option value="express">Express</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                            <input type="text" name="unit" required value="kg" placeholder="kg / pcs / meter" class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                            <input type="number" name="price" required min="500" placeholder="10000" class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Estimasi (Jam)</label>
                            <input type="number" name="duration_hours" required min="1" value="48" class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-sky-600 text-white text-sm font-bold hover:bg-sky-700">Simpan Layanan</button>
                </form>

                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-500">
                                <th class="py-3.5 px-4">Nama Layanan</th>
                                <th class="py-3.5 px-4">Kategori</th>
                                <th class="py-3.5 px-4">Tarif</th>
                                <th class="py-3.5 px-4">Estimasi</th>
                                <th class="py-3.5 px-4 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($services as $srv)
                                <tr>
                                    <td class="py-3.5 px-4 font-bold text-slate-900">{{ $srv->name }}</td>
                                    <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 uppercase">{{ $srv->category }}</span></td>
                                    <td class="py-3.5 px-4 font-semibold">Rp {{ number_format($srv->price, 0, ',', '.') }} / {{ $srv->unit }}</td>
                                    <td class="py-3.5 px-4 text-slate-500">{{ $srv->duration_hours }} Jam</td>
                                    <td class="py-3.5 px-4 text-right">
                                        <form method="POST" action="{{ route('services.toggle', $srv) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1 rounded-full text-xs font-bold {{ $srv->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                                {{ $srv->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
