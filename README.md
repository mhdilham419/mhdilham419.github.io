# MM Rent & Tour — Prototype Kerangka Website Travel (Laravel)

Prototype kerangka website travel & rental mobil bergaya modern (terinspirasi struktur layanan *Amubatrip*) untuk **MM Rent & Tour**.

## 1. Struktur File yang Sudah Dibuat

- `routes/web.php` — Routing untuk Beranda, Paket Wisata (list & detail), Rental Mobil, Glamping, Blog, Kontak, dan redirect pemesanan WhatsApp.
- `app/Http/Controllers/` — `HomeController.php`, `PackageController.php`, `RentalController.php`, `BlogController.php`, `BookingController.php`.
- `app/Support/DummyCatalog.php` — Loader data katalog sementara dari `database/data/catalog.json` (bisa diganti Eloquent Model setelah database aktif).
- `database/data/catalog.json` — Data contoh Paket Wisata, Armada Mobil, Glamping, Testimoni, dan Artikel Blog.
- `database/migrations/2026_01_01_000001_create_travel_tables.php` — Skema tabel database siap pakai (`tour_packages`, `rental_cars`, `glampings`, `blog_posts`, `booking_inquiries`).
- `resources/views/` — Layout Blade (`layouts/app.blade.php`), komponen (`components/package-card.blade.php`, `components/car-card.blade.php`), dan seluruh halaman view.
- `preview/` — Preview HTML statis interaktif yang dapat langsung dibuka di browser **tanpa perlu menginstal PHP/Laravel terlebih dahulu**.

---

## 2. Cara Melihat Preview Tampilan Sekarang (Tanpa PHP)

Buka file berikut langsung di Chrome / Edge (klik ganda di File Explorer atau buka URL file di browser):
- `d:\mmrentandtour\preview\index.html`

---

## 3. Cara Menjalankan sebagai Project Laravel Penuh di Windows

Saat ini PHP & Composer belum terpasang di komputer Anda. Ikuti langkah berikut:

1. **Install Environment PHP + Composer:**
   - Unduh dan instal **Laravel Herd** (`https://herd.laravel.com/windows`) atau **Laragon** (`https://laragon.org/download`).
2. **Buat Project Laravel Baru di Folder Sementara, lalu Gabungkan:**
   ```powershell
   cd d:\
   composer create-project laravel/laravel mmrentandtour-base
   ```
3. **Salin file prototype dari `d:\mmrentandtour` ke `d:\mmrentandtour-base`** (timpa `routes/web.php`, tambahkan folder `app/`, `database/`, `resources/views/`), atau pindahkan isi `mmrentandtour-base` ke `mmrentandtour` tanpa menimpa file yang sudah dibuat.
4. **Jalankan Migrasi & Server Lokal:**
   ```powershell
   cd d:\mmrentandtour
   php artisan migrate
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000` di browser.

---

## 4. Pengembangan Lanjutan yang Disarankan

1. **Panel Admin (FilamentPHP / Breeze + CRUD):** Agar admin bisa menambah paket wisata, mengubah harga mobil, dan menulis artikel blog tanpa menyentuh kode.
2. **Kompilasi Asset Vite + Tailwind:** Pindahkan CDN Tailwind pada `resources/views/layouts/app.blade.php` ke `@vite(['resources/css/app.css', 'resources/js/app.js'])` untuk performa produksi maksimal.
3. **Integrasi Pembayaran Online (Opsional):** Tambahkan Midtrans/Xendit jika ingin mendukung pembayaran DP otomatis selain booking via WhatsApp.
