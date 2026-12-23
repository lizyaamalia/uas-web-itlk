# Prompt Frontend Halaman Publik — Portal Akademik LPPM ITLK

Berdasarkan PRD proyek Portal Akademik LPPM Institut Teknologi Lentera Khatulistiwa (ITLK), buatkan antarmuka frontend (halaman publik) menggunakan Laravel 13 Blade components dan Tailwind CSS dengan ketentuan berikut:

1. Identitas & Desain Visual
   - Gunakan skema warna konsisten (dominan biru tua / slate dengan aksen amber/kuning dan latar putih/abu terang).
   - Pastikan tampilan bersih, modern, mudah dibaca, dan responsif di layar desktop maupun mobile.
   - Sediakan layout utama (navbar dengan navigasi ke semua halaman publik dan tautan login admin, serta footer informasi kampus).

2. Halaman Publik yang Dibangun
   - Beranda (`/`): hero section, ringkasan statistik akademik, kartu berita terbaru, pengumuman, dan akses cepat ke publikasi/peneliti.
   - Publikasi (`/publikasi` & detail): daftar publikasi ilmiah dengan fitur pencarian serta filter berdasarkan Tahun Terbit, Jenis Publikasi, dan Program Studi, plus tautan DOI dan daftar penulis.
   - Dosen Peneliti (`/peneliti` & detail): daftar profil dosen peneliti dengan foto, program studi, bidang keahlian, dan daftar publikasi terkait.
   - Berita (`/berita` & detail): kartu berita riset dan kegiatan kampus dengan thumbnail gambar, kategori, tanggal, dan halaman detail artikel.
   - Pengumuman (`/pengumuman` & detail): daftar pengumuman akademik terbaru dan informasi penting.
   - Program Studi (`/program-studi` & detail): informasi program studi beserta keterkaitannya dengan dosen peneliti dan publikasi.
   - Fasilitas (`/fasilitas`): katalog fasilitas/laboratorium kampus lengkap dengan foto dan deskripsi.

3. Kebutuhan Teknis
   - Gunakan data dinamis dari model dan database MySQL (Eloquent).
   - Gunakan komponen Blade yang dapat digunakan ulang (seperti `news-card` dan `researcher-card`).
   - Pastikan URL gambar mendukung baik file upload lokal (melalui `asset('storage/...')`) maupun path/URL eksternal.