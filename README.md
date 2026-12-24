# Portal Akademik LPPM — Institut Teknologi Lentera Khatulistiwa (ITLK)

Portal resmi Institut Teknologi Lentera Khatulistiwa (ITLK) yang menampilkan profil kampus, publikasi ilmiah dan riset dosen yang dapat dicari, berita, pengumuman, program studi, serta fasilitas kampus. Proyek ini dibuat untuk memenuhi tugas UAS mata kuliah **Interaksi Manusia dan Komputer (IMK)**.

Institusi dan seluruh isi data pada proyek ini bersifat fiktif (data contoh).

## Teknologi yang Digunakan

| Komponen | Versi / Keterangan |
|---|---|
| PHP | `^8.3` |
| Laravel | `^13.17` |
| Blade | Template engine antarmuka |
| Tailwind CSS | `^4.0` (via `@tailwindcss/vite`) |
| Vite | `^8.0` |
| Alpine.js | `^3.17` |
| MySQL | Database lokal (produksi: PostgreSQL Supabase) |
| PHPUnit | `^12.5` untuk pengujian otomatis |

## Fitur Utama

### Halaman Publik

- **Beranda** (`/`) — hero, sambutan rektor, berita terbaru, pengumuman terbaru, visi & misi, program studi, fasilitas, dan publikasi terbaru.
- **Publikasi** (`/publikasi`) — daftar publikasi dengan pencarian kata kunci serta filter tahun, jenis, dan program studi; halaman detail (`/publikasi/{slug}`).
- **Dosen Peneliti** (`/peneliti`) — daftar dosen peneliti dengan pencarian dan filter; halaman profil (`/peneliti/{slug}`) berisi bidang riset dan daftar publikasi.
- **Berita** (`/berita`) — daftar berita dengan paginasi dan halaman detail (`/berita/{slug}`).
- **Pengumuman** (`/pengumuman`) — daftar pengumuman terurut berdasarkan tanggal.
- **Program Studi** — informasi program studi yang ditampilkan di beranda.
- **Fasilitas** — informasi fasilitas kampus yang ditampilkan di beranda.

### Panel Admin (`/admin`)

- **Autentikasi** — login admin dengan proteksi rate limit, seluruh rute `/admin` dilindungi middleware `auth` (tidak ada registrasi publik).
- **CRUD lengkap untuk 6 entitas**:
  1. Publikasi
  2. Dosen Peneliti
  3. Berita
  4. Pengumuman
  5. Program Studi
  6. Fasilitas
- Setiap modul dilengkapi **pencarian** (`whereLike`, kompatibel MySQL & PostgreSQL), **pagination** (10 data per halaman), validasi input, dan **upload gambar ke disk `public`** (foto peneliti, gambar berita, gambar fasilitas).
- Dashboard admin menampilkan ringkasan data.

## Panduan Instalasi & Menjalankan Secara Lokal

Pastikan PHP 8.3+, Composer, Node.js, dan MySQL sudah terpasang.

1. **Clone repositori dan masuk ke folder proyek**

   ```bash
   git clone <url-repositori>
   cd UAS_Web_Project3_Lizya-FINAL
   ```

2. **Install dependensi PHP dan JavaScript**

   ```bash
   composer install
   npm install
   ```

3. **Salin file environment dan sesuaikan konfigurasi database**

   ```bash
   copy .env.example .env
   ```

   Buka `.env`, atur koneksi database MySQL:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Lalu isi akun admin yang akan dibuat seeder (wajib diisi, seeder akan gagal jika kosong):

   ```env
   ADMIN_NAME="Admin LPPM ITLK"
   ADMIN_EMAIL=admin.lppm@itlk.ac.id
   ADMIN_PASSWORD=isi_password_admin_anda
   ```

4. **Generate application key**

   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi dan seeder**

   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage** (agar gambar yang diunggah ke disk `public` dapat diakses)

   ```bash
   php artisan storage:link
   ```

7. **Build aset frontend** (atau gunakan `npm run dev` untuk mode pengembangan)

   ```bash
   npm run build
   ```

8. **Jalankan server lokal**

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` di browser. Panel admin tersedia di `http://127.0.0.1:8000/admin`.

## Akun Login Admin Demo

Akun admin dibuat melalui `database/seeders/DatabaseSeeder.php` berdasarkan nilai `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`.

| Field | Nilai |
|---|---|
| URL Login | `/admin/login` |
| Email | `admin.lppm@itlk.ac.id` |
| Password | <isi_sesuai_ADMIN_PASSWORD_di_.env> |

> Pastikan nilai ADMIN_EMAIL dan ADMIN_PASSWORD sudah diatur pada .env lokal sebelum menjalankan php artisan migrate --seed.

## Menjalankan Pengujian Otomatis

```bash
php artisan test
```

Hasil terakhir: **53 tes lulus dengan 364 assertion** (mencakup halaman publik, pencarian/filter, autentikasi admin, serta CRUD keenam entitas admin).

## Struktur Singkat

- `routes/web.php` — definisi rute publik dan admin.
- `app/Http/Controllers/` — controller halaman publik.
- `app/Http/Controllers/Admin/` — controller panel admin (CRUD, auth, dashboard).
- `app/Http/Requests/` — validasi Form Request.
- `resources/views/` — tampilan Blade (publik dan admin).
- `database/migrations/` & `database/seeders/` — skema dan data contoh.
- `tests/Feature/` — pengujian fitur.
