<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Data contoh testimoni mahasiswi, orang tua, dan mitra.
     */
    public function run(): void
    {
        $testimoni = [
            [
                'kutipan' => 'Praktik laboratorium di sini sangat intensif. Saat praktik klinik di rumah sakit mitra, saya sudah percaya diri karena sering berlatih di ruang OSCE.',
                'nama' => 'Nadia Safitri',
                'peran' => 'Mahasiswi Semester V',
                'inisial' => 'NS',
                'warna' => 'primary',
                'urutan' => 1,
            ],
            [
                'kutipan' => 'Sebagai orang tua dari luar kota, kami tenang karena kampus memiliki asrama yang tertib, lingkungan ramah, serta laporan akademik transparan.',
                'nama' => 'Bapak Hendra Santoso',
                'peran' => 'Orang Tua Wali Mahasiswi',
                'inisial' => 'HS',
                'warna' => 'tertiary',
                'urutan' => 2,
            ],
            [
                'kutipan' => 'Lulusan Akademi Kebidanan Cendekia Medika di puskesmas kami memiliki komunikasi yang santun kepada ibu hamil dan cekatan dalam pencatatan KIA.',
                'nama' => 'Bidan Dewi Wahyuni, S.Tr.Keb.',
                'peran' => 'Mitra Puskesmas & Alumni',
                'inisial' => 'DW',
                'warna' => 'primary',
                'urutan' => 3,
            ],
        ];

        foreach ($testimoni as $item) {
            Testimonial::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    ...$item,
                    'status' => Testimonial::STATUS_PUBLISHED,
                ]
            );
        }
    }
}
