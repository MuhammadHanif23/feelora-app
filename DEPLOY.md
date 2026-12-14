# Panduan Hosting Feelora (Production)

Feelora memakai **MySQL**, sesi/cache/antrean di database, dan **tanpa build frontend** (CSS/JS sudah jadi di `public/`).
Artinya cukup PHP 8.2+, ekstensi MySQL, dan Composer (atau folder `vendor/` yang ikut di zip).

## Checklist sebelum online
1. Salin `.env.example` → `.env`, lalu isi: `APP_URL` (https), `DB_*`, dan `APP_KEY` (`php artisan key:generate`).
2. `APP_ENV=production` dan `APP_DEBUG=false` (jangan pernah `true` di produksi).
3. `php artisan migrate --force`
4. `php artisan db:seed --force` → membuat akun admin. Isi `FEELORA_ADMIN_EMAIL` & `FEELORA_ADMIN_PASSWORD` di `.env` dulu; bila kosong, password acak dicetak di terminal. Data demo **tidak** dibuat di produksi.
5. Login admin → **Admin → Pengguna** → buat akun konselor.
6. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
7. Isi `OPENROUTER_API_KEY` (dan `OPENROUTER_MODEL`, default `nousresearch/hermes-4-70b`) di `.env` **server** untuk Teman AI. Setelah mengubah `.env` jalankan `php artisan config:clear` lalu `php artisan config:cache`. Pastikan hosting mengizinkan koneksi HTTPS keluar ke `openrouter.ai` (ekstensi PHP `curl` + `openssl` aktif).
8. Pastikan folder `storage/` dan `bootstrap/cache/` dapat ditulis oleh web server.
9. Aktifkan HTTPS (`SESSION_SECURE_COOKIE=true`).

## Opsi A — Shared hosting / cPanel
1. Buat database MySQL + user di cPanel.
2. Unggah isi zip ke, misalnya, `/home/user/feelora/` (di luar `public_html`).
3. Hapus isi `public_html`, lalu salin isi folder `public/` ke `public_html/`
   dan ubah dua baris di `public_html/index.php` agar menunjuk ke `/home/user/feelora/`
   (`require __DIR__.'/../feelora/vendor/autoload.php';` dan `require_once __DIR__.'/../feelora/bootstrap/app.php';`).
   - **Cara lebih mudah:** unggah seluruh proyek ke `public_html/feelora` dan pakai `.htaccess` di root proyek (sudah disertakan) yang mengarahkan ke `public/`. Kurang ideal, tapi jalan.
4. Lewat *Terminal* cPanel (atau SSH): `php artisan migrate --force && php artisan db:seed --force`.
5. Tanpa akses terminal? Impor skema lewat phpMyAdmin dari mesin lokal: jalankan `php artisan migrate` di lokal lalu ekspor database.

## Opsi B — VPS (Ubuntu + Nginx + PHP-FPM)
```nginx
server {
    server_name feelora.contoh.com;
    root /var/www/feelora/public;
    index index.php;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
    location ~ /\.(?!well-known).* { deny all; }
}
```
Lalu: `composer install --no-dev -o`, `chown -R www-data:www-data storage bootstrap/cache`, pasang sertifikat dengan `certbot --nginx`.

## Opsi C — Docker
```bash
cp .env.example .env      # isi APP_KEY, OPENROUTER_API_KEY, dst.
docker compose up --build # http://localhost:8080
```
`docker-entrypoint.sh` menjalankan migrasi dan cache otomatis. Untuk membuat admin: `docker compose exec app php artisan db:seed --force`.

## Keamanan
- Ganti sandi admin, dan jangan memakai akun demo di produksi.
- Simpan `OPENROUTER_API_KEY` hanya di `.env` server; jangan di-commit ke GitHub atau dibagikan.
- Perbarui nomor layanan darurat di `FEELORA_CRISIS_TEXT` / `config/feelora.php` agar sesuai layanan kampusmu.
- Hubungi pihak kampus mengenai kebijakan privasi & penanganan kasus berisiko sebelum dipakai nyata.
