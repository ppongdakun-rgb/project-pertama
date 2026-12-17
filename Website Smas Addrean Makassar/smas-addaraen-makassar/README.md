# Web Sekolah & Panel CMS — SMAS Addaraen Makassar

## Cara Memasang ke Proyek Laravel di Antigravity

1. Buat proyek Laravel baru:
   ```bash
   composer create-project laravel/laravel smas-addaraen-makassar
   cd smas-addaraen-makassar
   ```
2. Salin seluruh isi folder dari arsip ZIP ini ke dalam direktori proyek Laravel Anda (timpa file jika diminta).
3. Jalankan migrasi dan seeder akun uji coba RBAC:
   ```bash
   php artisan migrate --seed
   ```
4. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000/login-admin`.
