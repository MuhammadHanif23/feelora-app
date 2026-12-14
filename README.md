# 🌙 Feelora — Ruang aman bercerita mahasiswa

Website Laravel 12 untuk **pelayanan konselor sebaya**: Teman AI (OpenRouter · Hermes), Konselor Sebaya, dan Kotak Surat Curhat anonim.
Tiga peran: **mahasiswa**, **konselor**, **admin**.

## Fitur
| Peran | Fitur |
|---|---|
| Mahasiswa | Check-in mood (mengubah warna situs) · Teman AI (riwayat, ganti judul, hapus) · Obrolan dengan konselor (anonim opsional, riwayat, ganti judul, hapus) · Kotak Surat anonim · Riwayat Akun (surat + balasan, obrolan, mood) |
| Konselor | Surat masuk (Pending → Dijawab, prioritas untuk kata berisiko) · Inbox obrolan (ganti label, sembunyikan) · Profil publik |
| Admin | Statistik · Kelola pengguna/peran · Pemantauan surat (identitas disembunyikan) |


## Menjalankan di lokal (XAMPP / php artisan serve)
```bash
# 1. buat database kosong "feelora_app" di MySQL (phpMyAdmin), sesuaikan DB_* di .env
php artisan migrate --seed
php artisan serve          # http://localhost:8000
```
Akun demo (hanya saat `APP_ENV=local`), sandi `password`:
`mahasiswa@feelora.test` · `konselor@feelora.test` · `admin@feelora.test`

> Folder `vendor/` ikut di zip. Jika error autoload, jalankan `composer install`.
> Frontend tidak butuh `npm` — CSS/JS ada di `public/css` dan `public/js`.

## OpenRouter · Hermes
Teman AI memanggil OpenRouter langsung dari server Laravel. Isi `OPENROUTER_API_KEY` di `.env`; model diatur lewat `OPENROUTER_MODEL` (default `nousresearch/hermes-4-70b`) dan model cadangan opsional lewat `OPENROUTER_FALLBACK_MODEL`. Jika API key belum diatur atau layanan gagal, Teman AI memakai **mode cadangan**. Setelah mengubah `.env` di server: `php artisan config:clear`.

## Hosting
Lihat **`DEPLOY.md`** (cPanel, VPS Nginx, Docker).

## Struktur singkat
```
app/Http/Controllers/{Student,Counselor,Admin}       controller per peran
app/Services/{OpenRouterClient,ChatBotService,CrisisDetector,FallbackResponder}.php
database/migrations/2026_11_13_*                     users+role, conversations, messages, letters, mood_logs
resources/views/{welcome,student,counselor,admin,partials}
public/css/feelora.css · public/js/{app,chat}.js
```

## Tes
```bash
php artisan test      # memakai SQLite in-memory (phpunit.xml), tidak menyentuh database MySQL-mu
```
