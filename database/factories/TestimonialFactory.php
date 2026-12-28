<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = fake()->name();

        return [
            'kutipan' => 'Praktik laboratorium dan pendampingan dosen membuat saya lebih percaya diri menghadapi praktik klinik di lahan mitra.',
            'nama' => $nama,
            'peran' => fake()->randomElement([
                'Mahasiswi D3 Kebidanan',
                'Orang Tua Wali Mahasiswi',
                'Alumni Kebidanan',
                'Mitra Puskesmas',
            ]),
            'inisial' => strtoupper(mb_substr($nama, 0, 1).mb_substr(strrchr($nama, ' ') ?: '', 1, 1)),
            'warna' => fake()->randomElement(['primary', 'tertiary']),
            'foto' => null,
            'urutan' => fake()->numberBetween(1, 10),
            'status' => Testimonial::STATUS_PUBLISHED,
        ];
    }

    /**
     * Testimoni berstatus published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Testimonial::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Testimoni berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Testimonial::STATUS_DRAFT,
        ]);
    }
}
