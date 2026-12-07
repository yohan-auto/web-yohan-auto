# Frontend Yohan Auto

Frontend publik dibuat menggunakan Blade + CSS biasa, mengikuti struktur database/model yang sudah ada.

## Halaman
- `/` : beranda, pencarian mobil, filter merek, daftar mobil tersedia.
- `/mobil/{id}` : detail kendaraan, form booking, dan form jadwal test drive.
- `/admin` : panel Filament yang sudah ada di project (tidak diubah).

## File yang ditambahkan/diubah
- `routes/web.php`
- `app/Http/Controllers/FrontendController.php`
- `resources/views/layouts/store.blade.php`
- `resources/views/welcome.blade.php`
- `resources/views/mobils/show.blade.php`

## Cara menjalankan di Windows / Laragon
1. Ekstrak ZIP ini ke `C:\laragon\www\web-yohan-auto` (atau salin file yang berubah ke project yang sudah ada).
2. Pastikan `.env` sudah dibuat dari `.env.example` dan `APP_KEY` sudah di-generate.
3. Untuk SQLite, pastikan file `database/database.sqlite` tersedia dan `DB_CONNECTION=sqlite` di `.env`.
4. Jalankan dari folder project:
   ```bash
   composer install
   php artisan key:generate
   php artisan config:clear
   php artisan migrate
   php artisan storage:link
   npm install
   npm run build
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000`.

Catatan:
- Data mobil akan tampil setelah merek dan mobil ditambahkan melalui panel admin `/admin`.
- Foto mobil diunggah melalui panel admin. `storage:link` membuat foto dari disk public bisa ditampilkan.
- Foto hero dan foto cadangan memakai URL gambar Unsplash, sehingga perlu koneksi internet. Foto mobil yang diunggah sendiri akan digunakan bila tersedia.
- Form booking dan test drive menyimpan pelanggan serta permintaan ke tabel `customers`, `bookings`, dan `test_drives`.
- Sebelum menjalankan `migrate`, pastikan konfigurasi database sesuai. Perintah `migrate:fresh` tidak digunakan karena dapat menghapus data.
