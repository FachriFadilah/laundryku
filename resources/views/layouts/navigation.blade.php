<aside
    :class="sidebarOpen ? 'w-64' : 'w-20'"
    class="hidden lg:flex lg:flex-col lg:fixed lg:inset-y-0 lg:z-40 bg-slate-900 text-slate-300 border-r border-slate-800 transition-all duration-300 ease-in-out select-none">

    <!-- Brand & Toggle Button -->
    <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800/80">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-500 to-blue-700 text-white flex items-center justify-center font-extrabold shrink-0 shadow-md shadow-sky-500/20">
                LK
            </div>
            <div x-show="sidebarOpen" x-transition.opacity.duration.200ms class="whitespace-nowrap">
                <div class="font-extrabold text-white text-base tracking-tight leading-none">LaundryKu</div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-sky-400 mt-1">SaaS POS System</div>
            </div>
        </a>

        <button @click="toggleSidebar()"
                title="Buka / Tutup Sidebar"
                class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition shrink-0">
            <svg :class="sidebarOpen ? '' : 'rotate-180'" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto">
        <div x-show="sidebarOpen" class="px-3 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
            Operasional
        </div>

        <a href="{{ route('dashboard') }}"
           title="Dashboard & Antrean"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('dashboard') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/25' : 'text-slate-400 hover:bg-slate-800/80 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span x-show="sidebarOpen" class="whitespace-nowrap">Dashboard</span>
        </a>

        <a href="{{ route('pos.create') }}"
           title="Kasir POS"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('pos.*') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/25' : 'text-slate-400 hover:bg-slate-800/80 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span x-show="sidebarOpen" class="whitespace-nowrap">Kasir POS</span>
        </a>

        <div x-show="sidebarOpen" class="px-3 pt-4 pb-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
            Manajemen
        </div>

        <a href="{{ route('services.index') }}"
           title="Paket Layanan"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('services.*') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/25' : 'text-slate-400 hover:bg-slate-800/80 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            <span x-show="sidebarOpen" class="whitespace-nowrap">Paket Layanan</span>
        </a>

        <a href="{{ route('expenses.index') }}"
           title="Pengeluaran"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition
           {{ request()->routeIs('expenses.*') ? 'bg-sky-600 text-white shadow-md shadow-sky-600/25' : 'text-slate-400 hover:bg-slate-800/80 hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span x-show="sidebarOpen" class="whitespace-nowrap">Pengeluaran</span>
        </a>

        <a href="{{ route('home') }}" target="_blank"
           title="Web Pelanggan"
           class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:bg-slate-800/80 hover:text-sky-400 transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            <span x-show="sidebarOpen" class="whitespace-nowrap">Web Pelanggan ↗</span>
        </a>
    </div>

    <!-- User Profile Footer -->
    <div class="p-3 border-t border-slate-800/80">
        <div class="flex items-center gap-3 p-2 rounded-xl bg-slate-800/60">
            <div class="w-9 h-9 rounded-lg bg-sky-500/20 text-sky-400 border border-sky-500/30 flex items-center justify-center font-extrabold text-xs shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div x-show="sidebarOpen" class="flex-1 min-w-0">
                <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</div>
                <div class="text-[10px] text-slate-400 truncate">{{ strtoupper(Auth::user()->role) }} • {{ Auth::user()->outlet?->code ?? 'ALL' }}</div>
            </div>
            <form x-show="sidebarOpen" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Keluar" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-slate-800 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Mobile Slide-Over Drawer -->
<div x-show="mobileMenuOpen" style="display: none;" class="fixed inset-0 z-50 lg:hidden">
    <div @click="mobileMenuOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
    <aside class="fixed inset-y-0 left-0 w-64 bg-slate-900 text-slate-300 p-4 flex flex-col justify-between z-50">
        <div>
            <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                <span class="font-extrabold text-white text-lg">LaundryKu</span>
                <button @click="mobileMenuOpen = false" class="p-1.5 rounded-lg text-slate-400 hover:text-white">✕</button>
            </div>
            <nav class="mt-4 space-y-1.5">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-sky-600 text-white' : 'hover:bg-slate-800' }}">Dashboard</a>
                <a href="{{ route('pos.create') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('pos.*') ? 'bg-sky-600 text-white' : 'hover:bg-slate-800' }}">+ Kasir POS</a>
                <a href="{{ route('services.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('services.*') ? 'bg-sky-600 text-white' : 'hover:bg-slate-800' }}">Paket Layanan</a>
                <a href="{{ route('expenses.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('expenses.*') ? 'bg-sky-600 text-white' : 'hover:bg-slate-800' }}">Pengeluaran</a>
                <a href="{{ route('home') }}" target="_blank" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-sky-400 hover:bg-slate-800">Web Pelanggan ↗</a>
            </nav>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="pt-4 border-t border-slate-800">
            @csrf
            <button type="submit" class="w-full py-2 rounded-xl bg-slate-800 text-rose-400 text-xs font-bold">Keluar ({{ Auth::user()->name }})</button>
        </form>
    </aside>
</div>
