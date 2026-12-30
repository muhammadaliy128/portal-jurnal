# PRD Portal Institut Nusantara (nama fiktif)

## 1. Latar belakang
Calon mahasiswa, mahasiswa, dan masyarakat membutuhkan satu tempat untuk mendapat informasi kampus. Jurnal ilmiah institusi beserta edisi terbitnya juga perlu mudah ditemukan.

## 2. Tujuan
- Menyajikan informasi kampus yang jelas dan terbaru.
- Menampilkan katalog jurnal ilmiah institusi.
- Memudahkan pembaca menelusuri edisi terbit tiap jurnal.
- Memudahkan admin mengelola konten tanpa mengubah kode.

## 3. Pengguna
| Pengguna | Kebutuhan |
|---|---|
| Calon mahasiswa | Program studi, fasilitas, visi-misi |
| Mahasiswa | Berita dan pengumuman |
| Dosen, peneliti, dan masyarakat | Katalog jurnal dan edisi terbit |
| Admin | Mengelola konten |

## 4. Fitur publik
- Hero, sambutan, visi-misi, footer
- Berita dan pengumuman
- Program studi dan fasilitas
- Katalog jurnal (daftar dan detail)
- Edisi terbit (daftar per jurnal dan detail)

## 5. Fitur admin
- Login dan logout
- CRUD berita, pengumuman, program studi, fasilitas
- CRUD jurnal dan edisi terbit

## 6. Hak akses
| Peran | Boleh |
|---|---|
| Pengunjung | Melihat halaman publik |
| Admin | Login dan mengelola semua konten |

## 7. Data
| Tabel | Kolom |
|---|---|
| settings | pengaturan hero, sambutan, visi-misi, footer |
| users | id, name, email, password |
| news | id, title, slug, content, image_path, published_at |
| announcements | id, title, slug, content, published_at |
| study_programs | id, name, slug, description |
| facilities | id, name, description, image_path |
| journals | id, name, slug, issn, description, cover_image |
| issues | id, journal_id, volume, number, year, title, file_url, published_at |

Satu jurnal memiliki banyak edisi (relasi one-to-many).

Sambutan dan visi-misi dikelola admin lewat tabel settings. Kolom tambahan yang sudah ada di kode tetap dipertahankan.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL di Supabase, dan Vercel (online).

## 9. Kriteria selesai
- [ ] Rapi di lebar 360 px dan 1366 px
- [ ] Semua fitur publik tampil
- [ ] CRUD admin berjalan dan hasilnya tampil di halaman publik
- [ ] Halaman admin tidak bisa dibuka tanpa login
- [ ] Versi online bisa diakses
- [ ] File .env, API key, dan password tidak ada di GitHub
