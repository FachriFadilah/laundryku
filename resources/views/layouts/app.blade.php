<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LaundryKu SaaS') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-800"
      x-data="{
          sidebarOpen: localStorage.getItem('laundryku_sidebar') !== 'false',
          mobileMenuOpen: false,
          lastScrollY: 0,
          toggleSidebar() {
              this.sidebarOpen = !this.sidebarOpen;
              localStorage.setItem('laundryku_sidebar', this.sidebarOpen);
          },
          handleScroll() {
              const currentY = window.scrollY;
              if (Math.abs(currentY - this.lastScrollY) > 25) {
                  if (this.mobileMenuOpen) this.mobileMenuOpen = false;
                  if (currentY > this.lastScrollY && currentY > 120 && this.sidebarOpen) {
                      this.sidebarOpen = false;
                  }
                  this.lastScrollY = currentY;
              }
          }
      }"
      @scroll.window="handleScroll()">

    @include('layouts.navigation')

    <div :class="sidebarOpen ? 'lg:pl-64' : 'lg:pl-20'" class="min-h-screen flex flex-col transition-all duration-300 ease-in-out">
        <header class="h-16 bg-white/85 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-20 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button @click="mobileMenuOpen = true" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <button @click="toggleSidebar()" class="hidden lg:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h16" />
                    </svg>
                    <span x-text="sidebarOpen ? 'Tutup Sidebar' : 'Buka Sidebar'"></span>
                </button>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    {{ Auth::user()->outlet?->name ?? 'Semua Cabang' }}
                </span>
                <a href="{{ route('profile.edit') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                    Profil
                </a>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
