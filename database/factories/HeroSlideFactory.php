<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'badge' => 'Pendidikan Vokasi Kebidanan',
            'judul' => fake()->randomElement([
                'Mencetak Bidan Profesional, Beretika, dan Mengabdi',
                'Keterampilan Klinis Matang Sejak Bangku Kuliah',
                'Hadir Mendampingi Ibu dan Anak di Tengah Masyarakat',
            ]),
            'deskripsi' => 'Pendidikan kebidanan yang memadukan teori, praktik laboratorium, dan pengabdian masyarakat.',
            'gambar' => fake()->randomElement([
                'hero_midwifery_students.jpg',
                'hero_lab_practice.jpg',
                'hero_community_service.jpg',
            ]),
            'gambar_alt' => 'Kegiatan Akademi Kebidanan Cendekia Medika',
            'cta_utama_label' => 'Jelajahi Program Studi',
            'cta_utama_url' => '/program-studi',
            'cta_kedua_label' => 'Profil Akademi',
            'cta_kedua_url' => '/profil',
            'urutan' => 1,
            'status' => HeroSlide::STATUS_PUBLISHED,
        ];
    }

    /**
     * Slide berstatus published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => HeroSlide::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Slide berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => HeroSlide::STATUS_DRAFT,
        ]);
    }
}
