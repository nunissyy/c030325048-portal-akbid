<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = 'Diploma III (D3) Kebidanan';

        return [
            'slug' => Str::slug($nama).'-'.fake()->unique()->numerify('####'),
            'nama' => $nama,
            'jenjang' => 'D3',
            'gelar' => 'Ahli Madya Kebidanan (A.Md.Keb.)',
            'masa_studi' => '6 semester (3 tahun)',
            'akreditasi' => 'Baik Sekali',
            'sk' => 'SK LAM-PTKes No. 0412/2025',
            'deskripsi' => implode("\n\n", [
                'Program Studi Diploma III Kebidanan menyiapkan lulusan yang mampu memberikan asuhan kebidanan kepada ibu, bayi, dan keluarga secara aman, etis, dan berbasis bukti.',
                'Kurikulum memadukan praktik laboratorium, praktik klinik di lahan mitra, dan pengabdian masyarakat sejak semester awal.',
            ]),
            'keunggulan' => [
                [
                    'ikon' => 'pregnant_woman',
                    'judul' => 'Asuhan Kebidanan Komprehensif',
                    'deskripsi' => 'Asuhan kehamilan, persalinan normal, masa nifas, bayi baru lahir, serta KB berbasis bukti ilmiah.',
                ],
                [
                    'ikon' => 'clinical_notes',
                    'judul' => 'Praktik Klinik di Lahan Mitra',
                    'deskripsi' => 'Penempatan praktik di rumah sakit, puskesmas, dan praktik mandiri bidan mitra.',
                ],
            ],
            'kompetensi' => [
                'Memberikan asuhan kebidanan komprehensif pada masa kehamilan, bersalin, nifas, dan bayi baru lahir.',
                'Melakukan deteksi dini komplikasi kehamilan serta rujukan tepat waktu.',
                'Memberikan edukasi kesehatan reproduksi, gizi, imunisasi, dan keluarga berencana.',
            ],
            'prospek' => [
                'Bidan di rumah sakit, puskesmas, klinik bersalin, dan praktik mandiri bidan.',
                'Bidan desa dan pengelola posyandu serta program kesehatan ibu dan anak.',
            ],
            'catatan_pmb' => 'Informasi penerimaan mahasiswa baru disampaikan melalui pengumuman resmi kampus.',
            'gambar' => 'hero_midwifery_students.jpg',
            'status' => StudyProgram::STATUS_PUBLISHED,
            'urutan' => 1,
        ];
    }

    /**
     * Program studi berstatus published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StudyProgram::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Program studi berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StudyProgram::STATUS_DRAFT,
        ]);
    }
}
