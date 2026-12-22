# AGENTS.md — Portal ITLK

## Konteks
Baca `docs/PRD.md` sebelum mengubah apa pun. Desain acuan ada di `design/`.

## Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL lokal (online: PostgreSQL Supabase, deploy Vercel).

## Aturan kerja
- Kerjakan satu fitur per tugas; jelaskan rencana dan berkas yang diubah sebelum menulis kode.
- Teks antarmuka berbahasa Indonesia.
- Gunakan komponen Blade untuk bagian berulang (navbar, footer, kartu).
- Mobile first; cek 360 px dan 1366 px.
- Ikuti palet warna, tipografi, dan tata letak dari hasil ekspor Google Stitch di folder `design/`.
- Query lewat Eloquent; pencarian memakai `whereLike` agar jalan di MySQL dan PostgreSQL; kelompokkan `orWhere` dalam closure.
- Validasi memakai Form Request; semua rute `/admin` memakai middleware `auth`.
- Jangan commit `.env`, API key, atau password.
- Jangan menambah paket tanpa persetujuan.
- Setelah selesai, ringkas perubahan dan cara mengujinya.
