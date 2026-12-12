# Ruang Materi — Sistem Informasi Pengelolaan Materi Pembelajaran
UAS Bahasa Pemrograman III (Laravel · PHP · MySQL) · Tema 3

## 1. Pasang (XAMPP/Laragon, PHP 8.2+, Composer)
```bash
composer create-project laravel/laravel ruang-materi
cd ruang-materi
composer require barryvdh/laravel-dompdf
```
Salin isi folder zip ini (`app`, `database`, `public`, `resources`, `routes`) ke folder `ruang-materi`, pilih **Replace/Timpa** bila ditanya.

Buat database kosong `ruang_materi` di phpMyAdmin, lalu edit `.env`:
```env
APP_NAME="Ruang Materi"
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ruang_materi
DB_USERNAME=root
DB_PASSWORD=
```
```bash
php artisan migrate:fresh --seed   # jika sudah punya data: cukup php artisan migrate
php artisan storage:link
php artisan serve
```
Buka http://localhost:8000. Akun contoh (kata sandi `password`): `admin@sekolah.test` dan `guru@sekolah.test`.

Jika unggah file besar gagal, naikkan `upload_max_filesize` dan `post_max_size` (misal 25M) di `php.ini`.

## 2. Pemetaan ke panduan UAS
| Persyaratan | Di aplikasi |
|---|---|
| Database min. 4 tabel berelasi | 5 tabel: users, mata_pelajarans, kategoris, materis, unduhans (lihat `docs/`) |
| 2 modul CRUD | 3 modul: Materi, Mata pelajaran, Kategori |
| Login/logout | `AuthController` (`/masuk`, `/keluar`) |
| Hak akses + middleware | `auth` + `RoleMiddleware`: admin kelola master data, guru hanya ubah/hapus materi miliknya |
| Upload file | Materi: PDF, Word, PPT, Excel, gambar, MP4, ZIP (maks. 20 MB), bisa diganti dan dihapus |
| Laporan PDF | Menu Laporan, memakai barryvdh/laravel-dompdf, ada filter |
| Cari, filter, pagination | Pencarian langsung (otomatis), filter mapel/kategori/kelas, 8 data per halaman |
| Inovasi (bonus) | Dashboard bergaya shadcn dengan grafik (area, garis, donut) dari data asli, pilihan periode 7-90 hari, tema terang/gelap (tombol D), sidebar bisa dilipat, pratinjau PDF/gambar/video, hitung unduhan, beranda publik dengan animasi robot menulis |

## 3. GitHub
```bash
git init && git add . && git commit -m "UAS Ruang Materi"
git branch -M main
git remote add origin [https://github.com/USERNAME/ruang-materi.git](https://github.com/USERNAME/ruang-materi.git)
git push -u origin main
```
`.env` sudah otomatis diabaikan `.gitignore`. Sertakan `docs/database.sql` di repo.

## 4. Hosting online
GitHub tidak bisa menjalankan Laravel. Pakai hosting yang mendukung PHP 8.2+ dan MySQL (shared hosting cPanel, VPS, atau platform PaaS). Langkah umum di cPanel:
1. Upload proyek (zip lalu ekstrak), arahkan document root ke folder `public`.
2. Buat database MySQL dan isi `.env` dengan kredensialnya, `APP_ENV=production`, `APP_DEBUG=false`.
3. `composer install --no-dev`, `php artisan key:generate`, `php artisan migrate --seed --force`, `php artisan storage:link` (jika tanpa SSH, buat symlink lewat Terminal cPanel atau impor `docs/database.sql`).
4. Ganti kata sandi akun contoh sebelum dipublikasikan.

## 5. Pengumpulan
Source code, tautan GitHub, tautan aplikasi online, `docs/database.sql` + `docs/STRUKTUR_DATABASE.md`, dan poster satu lembar (bukan PowerPoint).

---

<img src="Gemini_Generated_Image_sl4qyesl4qyesl4q.jpeg" alt="Poster Ruang Materi" width="520" />
