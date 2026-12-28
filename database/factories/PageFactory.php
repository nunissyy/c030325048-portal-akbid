<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->randomElement([
            'Profil Akademi Kebidanan Cendekia Medika',
            'Sambutan Direktur Akademi Kebidanan',
            'Visi dan Misi Program Studi Kebidanan',
            'Sejarah Pendidikan Bidan Cendekia Medika',
        ]);

        return [
            'slug' => Str::slug($judul).'-'.fake()->unique()->numerify('####'),
            'judul' => $judul,
            'subjudul' => 'Informasi resmi Akademi Kebidanan Cendekia Medika',
            'isi' => implode("\n\n", fake()->paragraphs(3)),
            'gambar' => 'director_portrait.jpg',
            'gambar_alt' => 'Suasana kampus Akademi Kebidanan Cendekia Medika',
            'status' => Page::STATUS_PUBLISHED,
        ];
    }

    /**
     * Halaman berstatus published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Page::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Halaman berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Page::STATUS_DRAFT,
        ]);
    }
}
