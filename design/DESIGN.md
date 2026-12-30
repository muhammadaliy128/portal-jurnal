---
name: "Institut Nusantara"
description: "Sistem desain portal resmi Institut Nusantara yang modern, bersih, dan profesional dengan dominasi biru tua, aksen oranye, dan latar putih."
---

## Overview

Institut Nusantara adalah institusi pendidikan tinggi vokasi unggulan yang mengembangkan pembelajaran terapan dan publikasi jurnal ilmiah. Sistem desain ini mengusung gaya **Corporate / Modern** yang bersih, terstruktur, dan kredibel—dirancang untuk melayani calon mahasiswa, mahasiswa aktif, dosen, peneliti, serta masyarakat.

Komposisi visual mengutamakan keterbacaan tinggi di atas latar putih yang lapang, dipadukan dengan biru tua sebagai warna otoritas akademik dan oranye sebagai aksen energi vokasi serta ajakan bertindak (CTA).

## Colors

Palet warna berpusat pada biru tua institusional (`#0F2A4A`) untuk navigasi, tajuk utama, dan elemen struktural, serta aksen oranye (`#D04B00` dan `#FD651E`) untuk penekanan, status penting, dan tombol tindakan utama. Latar belakang putih bersih (`#FFFFFF`) menjaga ruang napas visual tetap terang dan profesional.

- **Primary:** Biru tua (`#0F2A4A`) untuk identitas utama, navbar, dan tombol utama.
- **Accent:** Oranye hangat (`#D04B00`) untuk sorotan, lencana kuota, dan tombol aksi sekunder/CTA.
- **Surface:** Putih bersih (`#FFFFFF`) dengan lapisan kontainer abu-abu sejuk yang sangat halus (`#F4F3F6` dan `#EFEDF0`) untuk memisahkan kartu dan bagian tanpa garis tebal.

```yaml
colors:
  accent: "#D04B00"
  on-accent: "#060606"
  accent-soft: "#FFEDE7"
  on-accent-soft: "#5A1C00"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-soft: "#DCFCE7"
  on-success-soft: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-soft: "#FEF3C7"
  on-warning-soft: "#78350F"
  light:
    primary: "#0F2A4A"
    on-primary: "#FFFFFF"
    primary-container: "#EBF1FF"
    on-primary-container: "#00152F"
    secondary: "#A73A00"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFDBCE"
    on-secondary-container: "#571A00"
    background: "#FFFFFF"
    on-background: "#1A1C1E"
    surface: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F3F6"
    surface-container: "#EFEDF0"
    surface-container-high: "#E9E7EB"
    on-surface: "#1A1C1E"
    on-surface-variant: "#43474E"
    outline: "#74777F"
    outline-variant: "#C4C6CF"
    inverse-surface: "#00152F"
    inverse-on-surface: "#F2F0F3"
  dark:
    primary: "#B0C8F0"
    on-primary: "#173151"
    primary-container: "#0F2A4A"
    on-primary-container: "#D4E3FF"
    secondary: "#FFB599"
    on-secondary: "#5A1C00"
    secondary-container: "#7F2B00"
    on-secondary-container: "#FFDBCE"
    background: "#121316"
    on-background: "#E3E2E5"
    surface: "#121316"
    surface-container-lowest: "#0D0E11"
    surface-container-low: "#1A1C1E"
    surface-container: "#1F2022"
    surface-container-high: "#292A2C"
    on-surface: "#E3E2E5"
    on-surface-variant: "#C4C6CF"
    outline: "#8E9198"
    outline-variant: "#43474E"
    inverse-surface: "#E3E2E5"
    inverse-on-surface: "#2F3033"
```

## Typography

Sistem tipografi memadukan **Red Hat Text** untuk tajuk yang tegas dan modern dengan **Instrument Sans** untuk teks tubuh yang bersih dan mudah dipindai, serta **Source Code Pro** untuk kode program studi, kuota, atau angka tabular. Setiap ukuran di atas `32px` memiliki padanan `-mobile` untuk keterbacaan optimal pada layar ponsel.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Text"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Red Hat Text"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Red Hat Text"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Red Hat Text"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Red Hat Text"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Source Code Pro"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** 12 kolom pada desktop (maksimal `1280px` dengan margin horizontal `24px`–`32px`) dan **Fluid Grid** satu kolom pada mobile (`390px` dengan margin `16px`). Skala spasi berbasis kelipatan `4px` dan `8px` menjaga ritme vertikal antarbagian tetap teratur dan lapang.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-sm: 40px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines** di atas latar putih. Kartu menggunakan latar `#FFFFFF` dengan garis tepi halus (`outline-variant`) atau diletakkan di atas bagian berlatar `surface-container-low` (`#F4F3F6`). Bayangan hanya digunakan secara sangat halus pada navbar lengket dan kartu interaktif saat diarahkan kursor (`hover`), tanpa efek blur kaca atau bayangan berat.

## Shapes

Bahasa bentuk mengedepankan sudut membulat yang rapi dan modern: `8px` (`DEFAULT`) untuk tombol dan kolom input, `12px` (`md`) untuk kartu konten dan katalog jurnal, `16px` (`lg`) untuk panel hero atau blok sambutan, dan `9999px` (`full`) untuk lencana kategori serta chip filter.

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

Gerakan bersifat cepat, fungsional, dan tidak berlebihan. Perubahan status tombol, tautan navigasi, dan kartu merespons dalam `150ms` dengan kurva `ease-out`, hanya menganimasikan `opacity`, `transform`, dan warna. Semua animasi menghormati `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Gaya bahasa:** Formal-hangat, informatif, lugas, dan berbahasa Indonesia baku yang mudah dipahami mahasiswa, dosen, peneliti, maupun masyarakat. Hindari jargon berlebihan atau kalimat promosi klise.
- **Kapitalisasi:** Gunakan *Title Case* untuk nama institusi, nama program studi, dan judul bagian; gunakan *Sentence case* untuk paragraf, label input, dan tautan navigasi sekunder.
- **Label tombol:** Gunakan kata kerja tindakan yang jelas dan spesifik, seperti `Lihat Jurnal`, `Baca Edisi`, `Unduh Naskah`, dan `Cari Jurnal`.
- **Format angka & tanggal:** Gunakan format tanggal Indonesia (`28 Desember 2026`, `15 Januari 2027`) dan angka kuota yang konsisten (`12 Kuota`, `32 Program Studi`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
