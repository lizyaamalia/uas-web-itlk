# PRD — Portal Institut Teknologi Lentera Khatulistiwa (ITLK)

Project 3 | Lizya Amalia Putri | C030325016 | TI 3B
Institusi ini fiktif; semua isi adalah data contoh.

## 1. Latar belakang dan tujuan
Portal resmi institut yang menampilkan profil kampus serta **publikasi dan riset dosen yang dapat dicari**.
Pengguna: calon mahasiswa, mahasiswa, dosen, peneliti/mitra, admin.

## 2. Fitur publik
| Halaman | Isi |
|---|---|
| Beranda `/` | hero, sambutan rektor, 3 berita, 3 pengumuman, visi-misi, program studi, fasilitas, publikasi terbaru, footer |
| Berita `/berita`, `/berita/{slug}` | daftar (paginasi) dan detail |
| Pengumuman `/pengumuman` | daftar urut tanggal |
| Publikasi `/publikasi` | daftar + pencarian dan filter |
| Detail publikasi `/publikasi/{slug}` | judul, penulis, tahun, jenis, abstrak, tautan DOI/PDF |
| Dosen peneliti `/peneliti`, `/peneliti/{slug}` | profil, bidang riset, daftar publikasinya |

### Pencarian publikasi (modul khusus)
- Kata kunci mencocokkan judul, abstrak, atau nama penulis.
- Filter: tahun, jenis (jurnal, prosiding, buku), program studi.
- Parameter tersimpan di URL (`?q=&year=&type=&prodi=`), paginasi 10, ada pesan "tidak ditemukan".

## 3. Fitur admin (`/admin`, wajib login)
CRUD: berita, pengumuman, program studi, fasilitas, **researchers**, **publications**, serta ubah sambutan dan visi-misi.

## 4. Hak akses
| Peran | Lihat publik | CRUD konten |
|---|---|---|
| Pengunjung | ya | tidak |
| Admin | ya | ya |

Tidak ada registrasi publik. Akun admin dibuat lewat seeder; password diambil dari `.env`.

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email (unik), password |
| study_programs | name, slug, degree, description |
| researchers | study_program_id, name, slug, nidn (contoh), expertise, bio, photo |
| publications | title, slug, abstract, year, type, venue, doi, file_url, is_published |
| publication_researcher | publication_id, researcher_id, author_order |
| news | title, slug, body, image, published_at |
| announcements | title, body, published_at |
| facilities | name, description, image |
| pages | key (sambutan, visi, misi), content |

Relasi: prodi 1–N researchers; publications N–N researchers.

## 6. Nonfungsional
- Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal); online: Supabase PostgreSQL + Vercel.
- Rapi pada lebar 360 px dan 1366 px, tanpa scroll horizontal.
- Validasi input, CSRF, password di-hash, rate limit login, `.env` tidak masuk Git.
- Pencarian harus berjalan di MySQL dan PostgreSQL (`whereLike`).
- Aksesibilitas: kontras cukup, label form, alt gambar.

## 7. Kriteria selesai
- [ ] Semua halaman publik tampil dengan data contoh (min. 5 peneliti, 15 publikasi)
- [ ] Pencarian dan ketiga filter bekerja, bisa digabung
- [ ] CRUD researchers dan publications berjalan, termasuk memilih banyak penulis
- [ ] `/admin` menolak pengunjung yang belum login
- [ ] Tampilan lolos cek 360 px dan 1366 px
- [ ] Online dan dapat dibuka tanpa login (kecuali admin)
