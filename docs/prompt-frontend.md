# Prompt Frontend Halaman Publik — Portal Institut Teknologi Lentera Khatulistiwa (ITLK)

Kumpulan prompt bertahap yang digunakan pada OpenCode untuk membangun halaman publik berdasarkan `docs/PRD.md`, `AGENTS.md`, dan hasil ekspor desain di folder `design/`.

## 1. Fondasi & Beranda (`/`)
Berdasarkan `docs/PRD.md`, `AGENTS.md`, dan folder `design/`, siapkan fondasi proyek Laravel 13 dan bangun halaman Beranda (`/`):
- Impor *design tokens* dari `design/` ke `resources/css/app.css` (warna biru `#0B3D91`, aksen oranye `#F59E0B`, font Inter).
- Aktifkan Alpine.js di `resources/js/app.js` dan salin gambar ilustrasi ke `public/images/`.
- Buat migrasi, model, dan seeder data contoh untuk 8 tabel sesuai PRD (6 program studi, 6 peneliti, 18 publikasi, berita, pengumuman, fasilitas, dan halaman).
- Buat layout utama (`layouts.public`), navbar (dengan drawer mobile), footer, dan komponen Blade berulang (`badge`, `button`, `card`, `section-heading`).
- Bangun rute `/` (`HomeController@index`) dan `home.blade.php` yang responsif tanpa *scroll* horizontal pada lebar 360 px dan 1366 px.

## 2. Halaman Berita (`/berita` & `/berita/{news:slug}`)
Lanjutkan ke halaman Berita sesuai PRD dan mockup di `design/`:
- Buat `NewsController` beserta rute `/berita` dan `/berita/{news:slug}`.
- Buat komponen Blade berulang: `news-card`, `announcement-list`, dan `pagination`.
- Bangun tampilan `news/index.blade.php` (daftar paginasi 10, sidebar pengumuman di desktop, dan tab Alpine "Berita Kampus" / "Pengumuman" di mobile).
- Bangun tampilan `news/show.blade.php` (breadcrumb, tanggal, gambar, isi berita).
- Tambahkan feature test dan pastikan responsif pada 360 px dan 1366 px.

## 3. Halaman Pengumuman (`/pengumuman`)
Lanjutkan ke halaman Pengumuman sesuai PRD dan mockup di `design/`:
- Buat `AnnouncementController@index` dan rute `/pengumuman` (`announcements.index`).
- Sesuaikan komponen `announcement-list` (opsi menyembunyikan judul) dan `pagination` dengan label dinamis.
- Bangun `announcements/index.blade.php` berisi daftar pengumuman urut terbaru, ringkasan jumlah, paginasi 10, dan *state* kosong jika belum ada data.
- Tambahkan feature test dan verifikasi responsif 360 px dan 1366 px.

## 4. Halaman Publikasi (`/publikasi` & `/publikasi/{publication:slug}`)
Lanjutkan ke halaman Publikasi sesuai PRD dan mockup di `design/`:
- Buat `PublicationController`, `PublicationIndexRequest`, dan rute `/publikasi` serta `/publikasi/{publication:slug}`.
- Terapkan pencarian `whereLike` (judul, abstrak, DOI, dan nama penulis) serta filter gabungan Tahun, Jenis, dan Program Studi (`?q=&year=&type=&prodi=`) yang hanya menampilkan data `is_published`, dengan paginasi 10 (`withQueryString()`).
- Buat sidebar filter di desktop dan panel lipat Alpine di mobile, *state* kosong "Publikasi tidak ditemukan", serta komponen kartu dan meta publikasi.
- Bangun halaman detail lengkap dengan urutan penulis, abstrak, venue, DOI, dan tautan PDF/DOI.
- Tambahkan feature test dan verifikasi responsif 360 px dan 1366 px.

## 5. Halaman Dosen Peneliti (`/peneliti` & `/peneliti/{researcher:slug}`)
Lanjutkan ke halaman publik terakhir yaitu Direktori Dosen Peneliti sesuai PRD dan mockup di `design/`:
- Buat `ResearcherController`, `ResearcherIndexRequest`, dan rute `/peneliti` serta `/peneliti/{researcher:slug}`.
- Terapkan pencarian nama/kepakaran (`whereLike`), filter program studi (`?q=&prodi=`), paginasi 12, dan komponen berulang `researcher-card`.
- Bangun halaman profil peneliti berisi foto, NIDN, jabatan, bidang riset, biografi, dan daftar publikasi yang terhubung ke halaman detail publikasi.
- Tambahkan feature test dan verifikasi responsif 360 px dan 1366 px.