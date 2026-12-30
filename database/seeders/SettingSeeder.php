<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Identitas Kampus
            ['key' => 'site_name', 'value' => 'Institut Nusantara', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Pendidikan Vokasi Unggul', 'group' => 'general'],

            // Hero
            ['key' => 'hero_badge', 'value' => 'Portal Informasi & Jurnal Ilmiah', 'group' => 'hero'],
            ['key' => 'hero_title', 'value' => 'Mencetak Talenta Vokasi Unggul & Mengembangkan Riset Terapan', 'group' => 'hero'],
            ['key' => 'hero_subtitle', 'value' => 'Institut Nusantara menyajikan informasi akademik terbaru, profil program studi, serta katalog jurnal ilmiah dan edisi terbit institusi dalam satu portal terpadu.', 'group' => 'hero'],
            ['key' => 'hero_image', 'value' => 'images/hero_kampus.jpg', 'group' => 'hero'],
            ['key' => 'hero_stat_absorption', 'value' => '94%', 'group' => 'hero'],
            ['key' => 'hero_stat_programs', 'value' => '16', 'group' => 'hero'],

            // Sambutan Rektor
            ['key' => 'director_name', 'value' => 'Dr. Ir. Hendra Wijaya, M.T.', 'group' => 'director'],
            ['key' => 'director_title', 'value' => 'Rektor Institut Nusantara', 'group' => 'director'],
            ['key' => 'director_photo', 'value' => 'images/direktur_portrait.jpg', 'group' => 'director'],
            ['key' => 'director_greeting_title', 'value' => 'Sinergi Pendidikan Vokasi dan Publikasi Ilmiah untuk Kemajuan Bangsa', 'group' => 'director'],
            ['key' => 'director_greeting_body', 'value' => "Selamat datang di portal resmi Institut Nusantara. Sebagai institusi pendidikan tinggi vokasi, kami berkomitmen menyelenggarakan pembelajaran berbasis praktik, penelitian terapan, serta penyebarluasan karya ilmiah yang bermanfaat bagi masyarakat luas.\n\nMelalui portal terpadu ini, calon mahasiswa, mahasiswa aktif, dosen, peneliti, dan masyarakat dapat mengakses informasi program studi, fasilitas kampus, berita terbaru, pengumuman resmi, serta katalog jurnal ilmiah institusi secara mudah dan transparan.", 'group' => 'director'],

            // Visi & Misi
            ['key' => 'vision', 'value' => 'Menjadi Institut Unggulan Berstandar Internasional yang Inovatif dalam Pendidikan Vokasi dan Riset Terapan pada Tahun 2035.', 'group' => 'vision_mission'],
            ['key' => 'mission', 'value' => "Menyelenggarakan pendidikan vokasi berbasis proyek dan kompetensi akademik unggul.\nMengembangkan riset terapan yang menjawab kebutuhan nyata masyarakat dan teknologi.\nMemperluas publikasi dan akses jurnal ilmiah institusi bagi dosen, peneliti, dan masyarakat.\nMembentuk lulusan berintegritas, profesional, dan berjiwa kewirausahaan teknologi.", 'group' => 'vision_mission'],

            // Bagian Fasilitas
            ['key' => 'facility_section_title', 'value' => 'Fasilitas Laboratorium & Akademik Terpadu', 'group' => 'facilities'],
            ['key' => 'facility_section_subtitle', 'value' => 'Setiap jurusan dilengkapi bengkel kerja, laboratorium riset terapan, dan ruang baca ilmiah untuk mendukung pembelajaran serta publikasi kampus.', 'group' => 'facilities'],
            ['key' => 'facility_section_image', 'value' => 'images/fasilitas_lab.jpg', 'group' => 'facilities'],

            // Kontak, Alamat & Media Sosial (Footer)
            ['key' => 'address', 'value' => 'Jl. Soekarno-Hatta No. 145, Kota Bandung, Jawa Barat 40235. Pusat Pendidikan Vokasi dan Publikasi Jurnal Ilmiah.', 'group' => 'footer'],
            ['key' => 'email', 'value' => 'humas@institut-nusantara.ac.id', 'group' => 'footer'],
            ['key' => 'phone', 'value' => '(022) 731-4580', 'group' => 'footer'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/institutnusantara', 'group' => 'footer'],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/@institutnusantara', 'group' => 'footer'],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com/school/institut-nusantara', 'group' => 'footer'],
            ['key' => 'footer_copyright', 'value' => '© 2026 Institut Nusantara. Hak Cipta Dilindungi.', 'group' => 'footer'],
            ['key' => 'footer_tagline', 'value' => 'Portal Informasi Kampus & Jurnal Ilmiah', 'group' => 'footer'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
