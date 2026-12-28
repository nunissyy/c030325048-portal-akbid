<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $daftar = [
            'Laboratorium Keterampilan Kebidanan' => ['Gedung Cendekia Lantai 2', 'Manekin persalinan, phantom pemeriksaan kehamilan, dan alat penilaian keterampilan klinis mahasiswi.'],
            'Ruang Kelas' => ['Gedung Cendekia Lantai 1', 'Ruang kelas berproyektor dan pendingin udara untuk pembelajaran teori kebidanan.'],
            'Perpustakaan' => ['Gedung Cendekia Lantai 1', 'Koleksi buku teks kebidanan, jurnal kesehatan, dan ruang baca yang nyaman.'],
            'Asrama Mahasiswi' => ['Kompleks Kampus Cendekia', 'Hunian asrama yang aman dan tertib dengan pendampingan pengelola kampus.'],
            'Laboratorium Obstetri dan Neonatal' => ['Gedung Cendekia Lantai 2', 'Manekin persalinan interaktif dan inkubator bayi untuk simulasi asuhan kebidanan.'],
            'Laboratorium Komunitas' => ['Gedung Cendekia Lantai 1', 'Ruang simulasi penyuluhan dan pendampingan masyarakat dengan media edukasi kesehatan.'],
        ];

        $nama = fake()->randomElement(array_keys($daftar));
        [$lokasi, $deskripsi] = $daftar[$nama];

        return [
            'nama' => $nama,
            'lokasi' => $lokasi,
            'deskripsi' => $deskripsi,
            'gambar' => fake()->randomElement([
                'lab_obstetri.jpg',
                'hero_lab_practice.jpg',
                'library_campus.jpg',
                'hero_midwifery_students.jpg',
                'hero_community_service.jpg',
            ]),
            'gambar_alt' => $nama.' Akademi Kebidanan Cendekia Medika',
            'urutan' => fake()->numberBetween(1, 10),
            'status' => Facility::STATUS_PUBLISHED,
        ];
    }

    /**
     * Fasilitas berstatus published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Facility::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Fasilitas berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Facility::STATUS_DRAFT,
        ]);
    }
}
