<?php

namespace Database\Factories;

use App\Models\CommunityService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CommunityService>
 */
class CommunityServiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->randomElement([
            'Kelas Ibu Hamil & Deteksi Dini Preeklamsia',
            'Posyandu Mawar Merah: Pemantauan Tumbuh Kembang Balita',
            'Penyuluhan Gizi Ibu Hamil Cegah Anemia',
            'Edukasi ASI Eksklusif & Konseling Menyusui',
            'Penyegaran Kader Posyandu Pencatatan KIA',
            'Sosialisasi Keluarga Sehat & Imunisasi Dasar',
        ]);

        $tanggalMulai = fake()->dateTimeBetween('-3 months', '+1 month');
        $tanggalSelesai = (clone $tanggalMulai)->modify('+'.fake()->numberBetween(0, 2).' days');

        return [
            'slug' => Str::slug($judul).'-'.fake()->unique()->numerify('####'),
            'judul' => $judul,
            'kategori' => fake()->randomElement([
                'Kesehatan Ibu',
                'Posyandu',
                'Gizi Ibu Hamil',
                'Pelatihan Kader',
                'Keluarga Sehat',
            ]),
            'ringkasan' => fake()->sentence(16),
            'deskripsi' => implode("\n\n", fake()->paragraphs(3)),
            'lokasi' => fake()->randomElement([
                'Puskesmas Melati, Ngemplak',
                'Balai Desa Sukamaju, Ngemplak',
                'Posyandu Mawar Merah, Ngemplak',
                'Klinik Pratama Cendekia, Sleman',
            ]),
            'tanggal_mulai' => $tanggalMulai->format('Y-m-d'),
            'tanggal_selesai' => $tanggalSelesai->format('Y-m-d'),
            'penanggung_jawab' => fake()->randomElement([
                'Bdn. Rina Kusumawati, M.Keb.',
                'Bdn. Sri Lestari, S.Si.T., M.Keb.',
                'Bdn. Anisa Rahmawati, M.Keb.',
                'Ns. Ratna Dewi, S.Kep., M.Keb.',
            ]),
            'mitra' => fake()->randomElement([
                'Puskesmas Melati',
                'Posyandu Mawar Merah',
                'PKK Desa Sukamaju',
                'Klinik Pratama Cendekia',
            ]),
            'jumlah_peserta' => fake()->numberBetween(20, 120),
            'peserta_rincian' => 'Ibu hamil, ibu menyusui, dan kader posyandu',
            'gambar' => fake()->randomElement([
                'pengabdian_posyandu.jpg',
                'hero_community_service.jpg',
                'hero_lab_practice.jpg',
                'hero_midwifery_students.jpg',
            ]),
            'gambar_alt' => 'Kegiatan pengabdian masyarakat kebidanan',
            'gambar_keterangan' => 'Dokumentasi kegiatan pengabdian masyarakat Akademi Kebidanan Cendekia Medika.',
            'status' => CommunityService::STATUS_PUBLISHED,
        ];
    }

    /**
     * Kegiatan berstatus published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CommunityService::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Kegiatan berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CommunityService::STATUS_DRAFT,
        ]);
    }
}
