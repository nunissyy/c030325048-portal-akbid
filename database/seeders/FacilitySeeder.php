<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Data contoh fasilitas kampus bertema kebidanan.
     */
    public function run(): void
    {
        $fasilitas = [
            [
                'nama' => 'Laboratorium Keterampilan Kebidanan',
                'lokasi' => 'Gedung Cendekia Lantai 2',
                'deskripsi' => 'Manekin persalinan interaktif, phantom pemeriksaan kehamilan, dan alat penilaian keterampilan klinis untuk praktik asuhan kebidanan.',
                'gambar' => 'lab_obstetri.jpg',
                'gambar_alt' => 'Laboratorium Keterampilan Kebidanan Akademi Kebidanan Cendekia Medika',
                'urutan' => 1,
            ],
            [
                'nama' => 'Ruang Kelas',
                'lokasi' => 'Gedung Cendekia Lantai 1 dan 3',
                'deskripsi' => 'Ruang kelas berproyektor dan pendingin udara untuk pembelajaran teori kebidanan, diskusi kasus, dan bimbingan tugas akhir.',
                'gambar' => 'hero_midwifery_students.jpg',
                'gambar_alt' => 'Ruang kelas Akademi Kebidanan Cendekia Medika',
                'urutan' => 2,
            ],
            [
                'nama' => 'Perpustakaan',
                'lokasi' => 'Gedung Cendekia Lantai 1',
                'deskripsi' => 'Koleksi buku teks kebidanan, jurnal kesehatan, ruang baca tenang, serta akses basis data jurnal nasional dan internasional.',
                'gambar' => 'library_campus.jpg',
                'gambar_alt' => 'Perpustakaan Akademi Kebidanan Cendekia Medika',
                'urutan' => 3,
            ],
            [
                'nama' => 'Asrama Mahasiswi',
                'lokasi' => 'Kompleks Kampus Cendekia',
                'deskripsi' => 'Hunian asrama mahasiswi yang aman dan tertib dengan pendampingan pengelola serta lingkungan belajar yang kondusif.',
                'gambar' => 'hero_midwifery_students.jpg',
                'gambar_alt' => 'Asrama mahasiswi Akademi Kebidanan Cendekia Medika',
                'urutan' => 4,
            ],
            [
                'nama' => 'Laboratorium Obstetri dan Neonatal',
                'lokasi' => 'Gedung Cendekia Lantai 2',
                'deskripsi' => 'Manekin persalinan, inkubator bayi, dan alat pemeriksaan kehamilan untuk simulasi asuhan obstetri dan neonatal.',
                'gambar' => 'hero_lab_practice.jpg',
                'gambar_alt' => 'Laboratorium Obstetri dan Neonatal',
                'urutan' => 5,
            ],
            [
                'nama' => 'Laboratorium Komunitas',
                'lokasi' => 'Gedung Cendekia Lantai 1',
                'deskripsi' => 'Ruang belajar simulasi penyuluhan dan pendampingan masyarakat dengan perlengkapan media edukasi kesehatan ibu dan anak.',
                'gambar' => 'hero_community_service.jpg',
                'gambar_alt' => 'Laboratorium Komunitas dan Ruang Penyuluhan',
                'urutan' => 6,
            ],
        ];

        foreach ($fasilitas as $item) {
            Facility::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    ...$item,
                    'status' => Facility::STATUS_PUBLISHED,
                ]
            );
        }
    }
}
