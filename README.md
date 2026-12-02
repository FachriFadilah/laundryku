# LaundryKu — Multi-Branch SaaS POS & Live QR Order Tracking

**LaundryKu** adalah aplikasi **SaaS Point of Sale (POS) & Manajemen Operasional Laundry Multi-Cabang** berbasis **Laravel 13**, **Tailwind CSS**, dan **Alpine.js**, dilengkapi pelacakan pesanan pelanggan *real-time* via QR Code serta integrasi **REST API & Webhook Otomasi** (siap dihubungkan ke **n8n**, **WhatsApp**, atau **Telegram**).

## Fitur Utama
- **Portal Pelanggan & Live QR Tracker:** Pelacakan progres cucian (*Diterima -> Dicuci -> Disetrika -> Siap Diambil -> Selesai*) dalam pop-up modal interaktif + simulasi kalkulator biaya instan.
- **Kasir POS & Struk Digital QR:** Transaksi cepat multi-cabang, poin loyalitas otomatis, dan cetak struk dengan QR Code unik.
- **Dashboard Owner, Analitik & Keuangan:** Grafik tren omzet 7 hari terakhir, manajemen katalog layanan, dan pencatatan pengeluaran operasional untuk perhitungan laba bersih otomatis.
- **REST API & Webhook Otomasi:** Endpoint publik `GET /api/orders/{invoice}` serta automatic webhook JSON (`N8N_LAUNDRY_WEBHOOK_URL`) dengan live log monitoring.

## Tech Stack
- **Backend:** PHP 8.3, Laravel 13, MySQL
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Integration:** RESTful JSON API, Outbound Webhook, QR Code Generator

## Instalasi Lokal
1. `composer install && npm install`
2. `cp .env.example .env && php artisan key:generate`
3. Sesuaikan koneksi database di `.env`, lalu jalankan `php artisan migrate --seed`
4. `npm run build && php artisan serve`

## Akun Demo (Seeder)
- **Owner:** `owner@laundryku.id` / `password`
- **Kasir:** `kasir@laundryku.id` / `password`
