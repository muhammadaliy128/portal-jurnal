<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Penerimaan Naskah Jurnal Ilmiah Edisi Semester Genap 2027',
                'slug' => 'penerimaan-naskah-jurnal-ilmiah-edisi-semester-genap-2027',
                'summary' => 'Penerimaan artikel riset terapan dibuka bagi dosen, mahasiswa, dan peneliti eksternal.',
                'content' => "Diumumkan kepada seluruh dosen, mahasiswa, dan peneliti bahwa penerimaan naskah untuk edisi terbaru jurnal ilmiah Institut Nusantara Semester Genap 2027 telah resmi dibuka.\n\nPenulis dapat meninjau fokus dan ruang lingkup masing-masing jurnal ilmiah institusi, mengikuti pedoman penulisan resmi, serta mengirimkan naskah hasil penelitian terapan sesuai tenggat waktu terbit.\n\nPastikan artikel telah melalui pemeriksaan plagiarisme dan dilengkapi abstrak berbahasa Indonesia serta Inggris sebelum dikirimkan ke redaksi.",
                'published_at' => now()->subDay(),
                'is_important' => true,
                'is_published' => true,
            ],
            [
                'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'summary' => 'Mahasiswa wajib berkonsultasi dengan dosen wali sebelum batas akhir pengisian KRS.',
                'content' => "Biro Akademik menginformasikan bahwa pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Akademik 2026/2027 dilaksanakan secara daring mulai tanggal 2 hingga 10 Januari 2027.\n\nSeluruh mahasiswa diwajibkan melakukan konsultasi akademik bersama dosen wali sebelum melakukan pengesahan KRS. Bagi mahasiswa tingkat akhir yang sedang menyusun tugas akhir atau artikel ilmiah, harap melampirkan lembar persetujuan dosen pembimbing.\n\nKendala teknis terkait akun akademik dapat dilaporkan ke loket layanan Biro Akademik pada jam kerja.",
                'published_at' => now()->subDays(5),
                'is_important' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Beasiswa Prestasi Akademik & Riset Semester Genap',
                'slug' => 'beasiswa-prestasi-akademik-riset-semester-genap',
                'summary' => 'Berkas pengajuan diterima Bagian Kemahasiswaan paling lambat 15 Januari 2027.',
                'content' => "Institut Nusantara kembali membuka kesempatan Beasiswa Prestasi Akademik dan Riset untuk Semester Genap 2026/2027 bagi mahasiswa berprestasi.\n\nPersyaratan utama meliputi status mahasiswa aktif minimal semester 3, IPK minimal 3,30, serta rekam jejak keaktifan organisasi, publikasi ilmiah, atau prestasi kompetisi bidang vokasi.\n\nBerkas pendaftaran dalam format PDF dapat diserahkan ke Bagian Kemahasiswaan Gedung Rektorat Lantai 2 paling lambat tanggal 15 Januari 2027 pukul 15.00 WIB.",
                'published_at' => now()->subDays(13),
                'is_important' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Pemeliharaan Terjadwal Sistem Informasi Akademik',
                'slug' => 'pemeliharaan-terjadwal-sistem-informasi-akademik',
                'summary' => 'Layanan portal akademik tidak dapat diakses sementara pada akhir pekan pukul 22.00–02.00 WIB.',
                'content' => "Dalam rangka peningkatan keamanan dan performa server, Unit Teknologi Informasi akan melakukan pemeliharaan rutin Sistem Informasi Akademik pada hari Sabtu pukul 22.00 hingga Minggu pukul 02.00 WIB.\n\nSelama jadwal tersebut, akses pengisian nilai dan unduh dokumen akademik akan dihentikan sementara. Portal informasi publik dan katalog jurnal ilmiah tetap dapat diakses seperti biasa.",
                'published_at' => now()->subDays(20),
                'is_important' => false,
                'is_published' => true,
            ],
        ];

        foreach ($items as $item) {
            Announcement::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
