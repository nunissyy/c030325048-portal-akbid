<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => fake()->randomElement([
                'SIAKAD Mahasiswa',
                'E-Learning Kebidanan',
                'Perpustakaan Digital',
                'Portal Alumni',
                'Portal Admin',
            ]),
            'url' => '#',
            'kategori' => 'Layanan Akademik',
            'ikon' => null,
            'urutan' => fake()->numberBetween(1, 10),
            'status' => SiteLink::STATUS_PUBLISHED,
        ];
    }

    /**
     * Tautan berstatus published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SiteLink::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Tautan berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SiteLink::STATUS_DRAFT,
        ]);
    }
}
