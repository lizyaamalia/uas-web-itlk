---
name: "ITLK Academic Portal"
description: "Sistem desain modern, bersih, dan berwibawa untuk portal web Institut Teknologi Lentera Khatulistiwa dalam bahasa Indonesia."
---

## Overview

Sistem desain ini dirancang untuk portal akademik **Institut Teknologi Lentera Khatulistiwa (ITLK)** yang mengutamakan keterbacaan tinggi, struktur informasi yang teratur, serta kesan modern dan terpercaya bagi mahasiswa, dosen peneliti, calon pendaftar, dan pengelola riset.

Gaya visual menggabungkan pendekatan **Corporate / Modern** dengan **Minimalism** akademik: ruang putih yang lega, hierarki tipografi yang tegas dengan keluarga huruf **Inter**, kontras tinggi pada latar terang `#F8FAFC`, serta sudut kartu membulat yang ramah namun tetap formal.

## Colors

Palet warna berpusat pada biru tua akademik (`#0B3D91`) sebagai identitas institusi dan penanda aksi utama, dipadukan dengan aksen oranye hangat (`#F59E0B`) untuk penekanan penting, lencana status, dan sorotan navigasi aktif. Latar belakang menggunakan abu-abu sangat terang (`#F8FAFC`) dengan kartu putih bersih (`#FFFFFF`) dan teks utama slate gelap (`#0F172A`).

- **Primary (`#0B3D91`):** Warna utama institusi untuk tombol primer, header/footer, tautan aktif, dan elemen penanda identitas kampus.
- **Accent (`#F59E0B`):** Aksen oranye hangat untuk indikator sorotan, garis aksen terpilih, dan label kategori penting; dipasangkan dengan teks gelap (`#0F172A`) agar kontras terjaga.
- **Surface (`#F8FAFC`) & Container:** Latar halaman terang yang bersih dengan lapisan kartu putih (`#FFFFFF`) dan permukaan sekunder (`#F1F5F9`) untuk pemisahan antarbagian tanpa garis berat.
- **Semantic Roles:** Warna status (sukses, info, galat) digunakan khusus untuk umpan balik sistem, jenis publikasi, dan status pengumuman.

```yaml
colors:
  primary: "#0B3D91"
  on-primary: "#FFFFFF"
  primary-hover: "#002C71"
  primary-container: "#DAE2FF"
  on-primary-container: "#001947"
  accent: "#F59E0B"
  on-accent: "#0F172A"
  accent-container: "#FFEEDE"
  on-accent-container: "#472A00"
  surface: "#F8FAFC"
  on-surface: "#0F172A"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F1F5F9"
  surface-container: "#E2E8F0"
  on-surface-variant: "#475569"
  outline: "#64748B"
  outline-variant: "#CBD5E1"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#410002"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  info: "#0369A1"
  on-info: "#FFFFFF"
  info-container: "#E0F2FE"
  on-info-container: "#0C4A6E"
```

## Typography

Seluruh portal menggunakan **Inter** untuk judul, teks isi, dan antarmuka guna menjaga konsistensi akademik yang bersih dan keterbacaan optimal di desktop (`1366px`) maupun mobile (`360px`). **JetBrains Mono** digunakan khusus untuk kode DOI, ISSN, dan pengenal teknis publikasi. Setiap level tipografi di atas `32px` memiliki varian `-mobile` agar proporsional di layar sempit.

```yaml
typography:
  display-lg:
    fontFamily: "Inter"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: "Inter"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: "Inter"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.015em
  headline-lg-mobile:
    fontFamily: "Inter"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.015em
  headline-md:
    fontFamily: "Inter"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: "Inter"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.005em
  title-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.01em
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.01em
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.03em
  mono-sm:
    fontFamily: "JetBrains Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** pada desktop (`max-w-7xl` / `1240px` dalam viewport `1366px`, dengan margin horizontal `64px`) dan **Fluid Grid** pada mobile (`360px` dengan margin `16px`). Skala spasi berbasis kelipatan `4px` dan `8px` menjaga keselarasan antar-kartu, bagian, dan komponen.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki kedalaman mengandalkan **Tonal Layers** dan **Low-contrast Outlines** (garis tepi tipis `#CBD5E1` pada kartu `#FFFFFF` di atas latar `#F8FAFC`), ditambah bayangan halus (`shadow-sm` / `shadow-md`) hanya pada kartu interaktif dan menu dropdown/drawer agar tampilan tetap ringan dan akademik.

## Shapes

Seluruh kartu, tombol, dan kolom input menggunakan sudut membulat yang konsisten untuk memberi kesan modern dan mudah didekati. Kartu utama menggunakan `rounded-xl` (`16px`), input dan tombol menggunakan `rounded-md` (`8px`) atau `rounded-lg` (`12px`), dan lencana kategori menggunakan `rounded-full`.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 20px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat, fungsional, dan tidak mengganggu pembacaan konten ilmiah. Perubahan status tombol dan tautan berlangsung dalam `150ms`, sedangkan panel buka-tutup atau menu mobile menggunakan kurva deselerasi `220ms`. Seluruh animasi menghormati `prefers-reduced-motion` dan hanya menganimasikan `opacity`, `color`, dan `transform`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Formal-akademik, informatif, lugas, dan ramah dalam bahasa Indonesia baku (EYD V). Hindari istilah pemasaran yang berlebihan.
- **Kapitalisasi:** Gunakan *sentence case* untuk judul bagian, tombol, dan label filter; gunakan *title case* hanya untuk nama resmi program studi, jabatan, dan nama institusi.
- **Label aksi:** Gunakan kata kerja yang jelas (`Telusuri Publikasi`, `Unduh PDF`, `Lihat Profil`, `Masuk Admin`).
- **Format angka & tanggal:** Gunakan format tanggal Indonesia (`22 Desember 2026`) dan pemisah ribuan titik untuk statistik akademik (`1.240 publikasi`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
