# Prompt Frontend Halaman Publik — Portal Institut Teknologi Lentera Khatulistiwa (ITLK)

Berdasarkan `docs/PRD.md` dan `AGENTS.md` proyek Portal Institut Teknologi Lentera Khatulistiwa (ITLK), buatkan antarmuka frontend (halaman publik) menggunakan **Laravel 13 Blade components, Tailwind CSS, dan Alpine.js** dengan ketentuan berikut:

1. Identitas & Desain Visual
   - Gunakan skema warna konsisten sesuai desain Stitch: biru `#0B3D91` (dominan), aksen oranye `#F59E0B`, dan latar putih/abu terang, dengan font **Inter**.
   - Gunakan pendekatan *mobile-first* dan pastikan tampilan bersih, rapi, serta responsif tanpa *overflow* horizontal pada lebar **360 px (mobile)** dan **1366 px (desktop)**.
   - Sediakan seluruh teks antarmuka dalam bahasa Indonesia.
   - Sediakan layout utama (navbar dengan navigasi ke halaman publik, menu *hamburger* pada mobile, serta footer informasi kampus).

2. Halaman Publik yang Dibangun
   - **Beranda (`/`):** hero, sambutan rektor, ringkasan statistik akademik (dinamis dari database: jumlah publikasi, dosen peneliti, program studi), 3 berita terbaru, 3 pengumuman, visi-misi, program studi, fasilitas, publikasi terbaru, dan akses cepat ke publikasi/peneliti.
   - **Publikasi (`/publikasi` & `/publikasi/{slug}`):** daftar publikasi ilmiah dengan paginasi 10, pencarian berdasarkan judul, abstrak, nama penulis, atau DOI, serta filter gabungan berdasarkan Tahun Terbit, Jenis Publikasi, dan Program Studi. Pada halaman mobile, filter dibuat dalam panel buka-tutup (Alpine.js). Halaman detail menampilkan judul, daftar penulis berurutan, tahun, jenis, abstrak, dan tautan DOI/PDF.
   - **Dosen Peneliti (`/peneliti` & `/peneliti/{slug}`):** direktori dan profil dosen peneliti lengkap dengan foto, program studi, bidang riset, dan daftar publikasi terkait.
   - **Berita (`/berita` & `/berita/{slug}`):** daftar berita (paginasi) dengan thumbnail gambar, tanggal, dan halaman detail artikel.
   - **Pengumuman (`/pengumuman`):** daftar pengumuman akademik diurutkan berdasarkan tanggal terbaru.

3. Kebutuhan Teknis
   - Gunakan data dinamis dari model Eloquent (MySQL lokal dan kompatibel dengan PostgreSQL Supabase untuk produksi).
   - Gunakan relasi *many-to-many* `publication_researcher` dengan urutan penulis (`author_order`) serta relasi `study_programs` ke `researchers`.
   - Buat komponen Blade yang dapat digunakan ulang untuk bagian berulang (seperti kartu publikasi, kartu berita, dan kartu dosen peneliti) dengan ukuran yang seragam dan label jenis publikasi berwarna berbeda.
   - Pastikan URL gambar mendukung baik file upload lokal (`asset('storage/...')`) maupun path/URL eksternal.