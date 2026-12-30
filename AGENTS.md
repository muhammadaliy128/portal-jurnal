# AGENTS.md

## Proyek
Portal Institut Nusantara (fiktif). Acuan utama: docs/PRD.md.

## Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase dan Vercel (online).

## Aturan kerja
- Baca docs/PRD.md sebelum menulis kode.
- Kerjakan satu fitur dalam satu waktu.
- Jelaskan perubahan dengan bahasa sederhana setelah selesai.
- Jangan menambah fitur atau pustaka di luar PRD tanpa bertanya.

## Aturan kode
- Ikuti konvensi Laravel (model, migration, controller, route).
- Pakai layout dan komponen Blade agar kode tidak berulang.
- Validasi semua input form.
- Query harus berjalan di MySQL dan PostgreSQL.
- Teks antarmuka berbahasa Indonesia.
- Desain ada di folder design/. Harus rapi di 360 px dan 1366 px.

## Keamanan
- Jangan commit .env, API key, atau password.
- Semua route admin wajib dilindungi login.
