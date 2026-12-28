<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Data contoh slide hero beranda.
     */
    public function run(): void
    {
        $slides = [
            [
                'badge' => 'Pendidikan Vokasi Kebidanan',
                'judul' => 'Mencetak Bidan Profesional, Beretika, dan Mengabdi',
                'deskripsi' => 'Pendidikan vokasi kebidanan terakreditasi Baik Sekali yang memadukan teori klinis, praktik laboratorium modern, dan pengabdian masyarakat.',
                'gambar' => 'hero_midwifery_students.jpg',
                'gambar_alt' => 'Mahasiswi Akademi Kebidanan Cendekia Medika berjalan bersama di halaman kampus',
                'cta_utama_label' => 'Jelajahi Program Studi',
                'cta_utama_url' => '/program-studi',
                'cta_kedua_label' => 'Profil Akademi',
                'cta_kedua_url' => '/profil',
                'urutan' => 1,
            ],
            [
                'badge' => 'Praktik Laboratorium Terpadu',
                'judul' => 'Keterampilan Klinis Matang Sejak Bangku Kuliah',
                'deskripsi' => 'Didampingi dosen praktisi berpengalaman di laboratorium obstetri, neonatal, dan ruang simulasi OSCE berstandar nasional.',
                'gambar' => 'hero_lab_practice.jpg',
                'gambar_alt' => 'Mahasiswi kebidanan berlatih di laboratorium klinik bersama dosen pembimbing',
                'cta_utama_label' => 'Lihat Fasilitas Kampus',
                'cta_utama_url' => '/fasilitas',
                'cta_kedua_label' => null,
                'cta_kedua_url' => null,
                'urutan' => 2,
            ],
            [
                'badge' => 'Pengabdian Masyarakat',
                'judul' => 'Hadir Mendampingi Ibu dan Anak di Tengah Masyarakat',
                'deskripsi' => 'Program desa binaan, kelas ibu hamil, dan pendampingan posyandu bersama puskesmas mitra di berbagai kecamatan.',
                'gambar' => 'hero_community_service.jpg',
                'gambar_alt' => 'Kegiatan pengabdian masyarakat pemeriksaan ibu hamil di posyandu desa',
                'cta_utama_label' => 'Telusuri Program Pengabdian',
                'cta_utama_url' => '/pengabdian',
                'cta_kedua_label' => null,
                'cta_kedua_url' => null,
                'urutan' => 3,
            ],
        ];

        foreach ($slides as $item) {
            HeroSlide::updateOrCreate(
                ['judul' => $item['judul']],
                [
                    ...$item,
                    'status' => HeroSlide::STATUS_PUBLISHED,
                ]
            );
        }
    }
}
