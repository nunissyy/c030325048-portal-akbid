<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judulBerita = [
            'Mahasiswi Kebidanan Ikuti Simulasi Asuhan Persalinan Normal',
            'Workshop Deteksi Dini Preeklamsia bagi Mahasiswi Semester Akhir',
            'Praktik Klinik Mahasiswi di Puskesmas Mitra Berjalan Lancar',
            'Kelas Ibu Hamil Kembali Digelar di Desa Binaan',
            'Edukasi ASI Eksklusif Menjangkau Ibu Menyusui di Posyandu',
            'Uji Kompetensi Mahasiswi D3 Kebidanan Mencapai Kelulusan Tinggi',
            'Perpustakaan Kampus Perbarui Koleksi Buku Asuhan Kebidanan',
            'Seminar Kesehatan Reproduksi Remaja Putri Bersama Sekolah Mitra',
        ];

        $judulPengumuman = [
            'Jadwal Pengisian KRS Semester Genap 2026/2027',
            'Pembukaan Pendaftaran Mahasiswi Baru Gelombang I',
            'Pemutakhiran Data Alumni dan Tracer Study Lulusan Kebidanan',
            'Jadwal Praktik Klinik Mahasiswi Semester V',
        ];

        $tipe = fake()->randomElement([Post::TIPE_BERITA, Post::TIPE_PENGUMUMAN]);
        $judul = $tipe === Post::TIPE_PENGUMUMAN
            ? fake()->randomElement($judulPengumuman)
            : fake()->randomElement($judulBerita);

        $kategori = $tipe === Post::TIPE_PENGUMUMAN
            ? fake()->randomElement(['Akademik', 'PMB 2027', 'Alumni'])
            : fake()->randomElement(['Akademik', 'Kemitraan', 'Kemahasiswaan', 'Kesehatan Ibu']);

        return [
            'user_id' => User::factory(),
            'tipe' => $tipe,
            'slug' => Str::slug($judul).'-'.fake()->unique()->numerify('####'),
            'judul' => $judul,
            'kategori' => $kategori,
            'ringkasan' => fake()->sentence(14),
            'isi' => implode("\n\n", fake()->paragraphs(3)),
            'gambar' => fake()->randomElement([
                'news_yudisium.jpg',
                'hero_lab_practice.jpg',
                'lab_obstetri.jpg',
                'hero_midwifery_students.jpg',
                'library_campus.jpg',
                'pengabdian_posyandu.jpg',
            ]),
            'gambar_alt' => 'Kegiatan akademik kebidanan Akademi Kebidanan Cendekia Medika',
            'gambar_keterangan' => 'Dokumentasi kegiatan Akademi Kebidanan Cendekia Medika.',
            'kutipan_teks' => null,
            'kutipan_sumber' => null,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    /**
     * Berita kampus.
     */
    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipe' => Post::TIPE_BERITA,
        ]);
    }

    /**
     * Pengumuman resmi.
     */
    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipe' => Post::TIPE_PENGUMUMAN,
        ]);
    }

    /**
     * Konten berstatus published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => $attributes['published_at'] ?? now(),
        ]);
    }

    /**
     * Konten berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_DRAFT,
        ]);
    }
}
