<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Data contoh halaman profil, sambutan pimpinan, dan visi-misi.
     */
    public function run(): void
    {
        $halaman = [
            [
                'slug' => 'profil',
                'judul' => 'Profil Akademi Kebidanan Cendekia Medika',
                'subjudul' => 'Institusi pendidikan vokasi kebidanan yang berkomitmen mencetak bidan profesional, beretika, dan siap mengabdi bagi masyarakat.',
                'isi' => implode("\n\n", [
                    'Akademi Kebidanan Cendekia Medika berdiri sebagai lembaga pendidikan vokasi di bawah Yayasan Cendekia Medika. Sejak awal penyelenggaraan, kampus mengedepankan pembelajaran berbasis praktik klinik dan pengabdian masyarakat.',
                    'Dengan dukungan dosen praktisi, laboratorium terpadu, serta jejaring lahan praktik di rumah sakit, puskesmas, dan praktik mandiri bidan, akademi terus berupaya menghasilkan lulusan yang kompeten dan berkarakter.',
                    'Nilai yang ditanamkan kepada mahasiswi adalah beretika, profesional, dan mengabdi demi kesehatan ibu, bayi, dan keluarga.',
                ]),
                'gambar' => 'hero_midwifery_students.jpg',
                'gambar_alt' => 'Mahasiswi Akademi Kebidanan Cendekia Medika di lingkungan kampus',
                'status' => Page::STATUS_PUBLISHED,
            ],
            [
                'slug' => 'sambutan',
                'judul' => 'Sambutan Pimpinan',
                'subjudul' => 'Menumbuhkan Bidan Terampil di Klinik dan Hangat di Masyarakat',
                'isi' => implode("\n\n", [
                    'Selama lebih dari dua dekade, Akademi Kebidanan Cendekia Medika mendidik calon bidan agar cakap secara klinis sekaligus berempati saat mendampingi ibu dan keluarga.',
                    'Melalui praktik laboratorium intensif, jejaring rumah sakit mitra, dan pengabdian masyarakat berkelanjutan, kami mengajak mahasiswi, orang tua, serta alumni bertumbuh bersama.',
                ]),
                'gambar' => 'director_portrait.jpg',
                'gambar_alt' => 'Direktur Akademi Kebidanan Cendekia Medika Dr. Hj. Siti Aminah, S.Si.T., M.Keb.',
                'status' => Page::STATUS_PUBLISHED,
            ],
            [
                'slug' => 'visi-misi',
                'judul' => 'Visi dan Misi',
                'subjudul' => 'Arah pengembangan pendidikan kebidanan Akademi Kebidanan Cendekia Medika.',
                'isi' => implode("\n\n", [
                    'Visi: Menjadi program studi kebidanan vokasi yang unggul, terpercaya, dan berdaya saing dalam menghasilkan bidan profesional yang beretika serta peduli terhadap kesehatan ibu dan anak.',
                    'Misi: Menyelenggarakan pendidikan kebidanan berbasis kompetensi yang memadukan teori dan praktik klinik secara terpadu; mengembangkan penelitian terapan yang mendukung peningkatan mutu asuhan kebidanan dan kesehatan reproduksi; melaksanakan pengabdian masyarakat yang bermanfaat bagi peningkatan derajat kesehatan ibu, bayi, dan keluarga; menanamkan nilai beretika, profesional, dan mengabdi dalam seluruh kegiatan akademik maupun kemahasiswaan.',
                ]),
                'gambar' => 'library_campus.jpg',
                'gambar_alt' => 'Suasana belajar mahasiswi kebidanan',
                'status' => Page::STATUS_PUBLISHED,
            ],
        ];

        foreach ($halaman as $item) {
            Page::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
