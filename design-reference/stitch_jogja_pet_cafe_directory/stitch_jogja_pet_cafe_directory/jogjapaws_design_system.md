---
name: "JogjaPaws — Panduan Kafe Pet-Friendly"
description: "Sistem desain hangat dan organis untuk direktori kafe ramah hewan peliharaan di Yogyakarta."
---

## Overview

**JogjaPaws** adalah direktori kurasi kafe pet-friendly di Yogyakarta yang dirancang agar pengunjung dapat menemukan tempat nongkrong nyaman bersama hewan peliharaan tanpa kerumitan. Kepribadian desainnya ramah, membumi, dan praktis—seperti rekomendasi dari teman lokal di Jogja.

Gaya visual memadukan **Botanical Minimalism** dengan sentuhan **Soft Organic**: latar belakang krem kehijauan yang sejuk di mata, aksen hijau pandan yang segar, serta kartu bersudut lembut dengan batas tipis yang rapi.

## Colors

Palet warna terinspirasi dari suasana taman teduh kafe-kafe di Yogyakarta: hijau pandan sebagai warna utama (*primary*) untuk aksi dan penanda aktif, serta kuning kunyit/amber hangat (*secondary*) sebagai aksen sorotan kategori atau status buka. Semua pasangan warna memenuhi rasio kontras WCAG AA.

```yaml
colors:
  primary: "#0F5238"
  on-primary: "#FFFFFF"
  primary-container: "#2D6A4F"
  on-primary-container: "#FFFFFF"
  secondary: "#904D00"
  on-secondary: "#FFFFFF"
  secondary-container: "#FFEDE3"
  on-secondary-container: "#4D2600"
  background: "#F8FAF6"
  on-background: "#191C1A"
  surface: "#F8FAF6"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F2F4F0"
  surface-container: "#ECEEEB"
  surface-container-high: "#E7E9E5"
  on-surface: "#191C1A"
  surface-variant: "#DBE5DD"
  on-surface-variant: "#404943"
  outline: "#707973"
  outline-variant: "#BFC9C1"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

Sistem tipografi memadukan **Bricolage Grotesque** untuk judul yang ekspresif dan ramah, serta **Sora** untuk teks antarmuka, label, dan deskripsi yang mudah dipindai di layar desktop maupun ponsel. **Spline Sans Mono** digunakan secara selektif untuk jam operasional atau penanda waktu agar angka sejajar rapi (`tabular-nums`).

```yaml
typography:
  display-lg:
    fontFamily: "Bricolage Grotesque"
    fontSize: 40px
    fontWeight: 700
    lineHeight: 48px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Bricolage Grotesque"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Bricolage Grotesque"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Bricolage Grotesque"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: -0.2px
  title-lg:
    fontFamily: "Bricolage Grotesque"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Sora"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Sora"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Sora"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 21px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Sora"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Sora"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Sora"
    fontSize: 11px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.2px
  mono-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (maksimal `1200px` di desktop) dengan margin samping yang lega dan beralih mulus ke 1 kolom di ponsel (`390px`) serta 2–3 kolom di tablet/desktop. Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal dan horizontal tetap konsisten.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant` 1px) daripada bayangan berat. Kartu berdiri di atas latar `surface` dengan warna `surface-container-lowest` (`#FFFFFF`) dan garis tepi tipis; saat di-*hover*, kartu mendapat bayangan lembut bernuansa netral dan sedikit terangkat (`-translate-y-0.5`).

## Shapes

Bahasa bentuk **Soft Organic** menggunakan sudut membulat yang ramah namun tetap terstruktur: `16px` (`lg`) untuk kartu kafe dan kontainer utama, `12px` (`md`) untuk kolom pencarian, dropdown filter, dan tombol utama, serta `9999px` (`full`) untuk lencana kategori.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan terasa ringan dan responsif. Umpan balik interaktif pada tombol, input, dan kartu berlangsung cepat (`120ms`–`180ms`) menggunakan transisi warna, opasitas, dan `transform` tanpa pergeseran tata letak. Hormati preferensi `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  card-hover:
    duration: 180ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Ramah, lokal, dan informatif—seperti teman di Jogja yang tahu sudut kafe paling nyaman untuk membawa anjing atau kucing. Hindari jargon pemasaran yang berlebihan.
- **Kapitalisasi:** Gunakan *sentence case* untuk judul bagian, tombol, dan label filter; gunakan *title case* hanya untuk nama kafe dan nama kecamatan/area.
- **Terminologi:** Gunakan kata **"Kafe"** (bukan *coffee shop* atau *outlet*), **"Area"** untuk kecamatan/wilayah di Yogyakarta, dan **"Buka di Google Maps"** untuk tautan peta eksternal.
- **Label aksi:** Selalu gunakan kata kerja yang jelas (*"Lihat Detail"*, *"Buka di Google Maps"*, *"Kembali ke Daftar"*, *"Reset Filter"*).
- **Keadaan kosong (*empty state*):** Jika pencarian atau filter tidak menemukan hasil, tampilkan pesan ramah beserta tombol *"Reset Filter"* untuk kembali melihat semua kafe.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Searchbar** → `@components/searchbar.html` — `searchbar-standard`, `searchbar-with-suggestions`
- **Select** → `@components/select.html` — `select-native`, `select-custom`
