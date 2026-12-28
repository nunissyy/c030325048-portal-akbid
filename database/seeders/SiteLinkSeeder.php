<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    /**
     * Data contoh tautan sistem informasi pada footer.
     */
    public function run(): void
    {
        $tautan = [
            ['label' => 'SIAKAD Mahasiswa', 'url' => '#', 'kategori' => 'Layanan Akademik', 'urutan' => 1],
            ['label' => 'E-Learning Kebidanan', 'url' => '#', 'kategori' => 'Layanan Akademik', 'urutan' => 2],
            ['label' => 'Perpustakaan Digital', 'url' => '#', 'kategori' => 'Layanan Akademik', 'urutan' => 3],
            ['label' => 'Portal Alumni', 'url' => '#', 'kategori' => 'Layanan Akademik', 'urutan' => 4],
            ['label' => 'Portal Admin', 'url' => '#', 'kategori' => 'Layanan Akademik', 'urutan' => 5],
            ['label' => 'Instagram', 'url' => '#', 'kategori' => 'Media Sosial', 'urutan' => 6],
            ['label' => 'Facebook', 'url' => '#', 'kategori' => 'Media Sosial', 'urutan' => 7],
            ['label' => 'YouTube', 'url' => '#', 'kategori' => 'Media Sosial', 'urutan' => 8],
            ['label' => 'WhatsApp Layanan PMB', 'url' => '#', 'kategori' => 'Media Sosial', 'urutan' => 9],
        ];

        foreach ($tautan as $item) {
            SiteLink::updateOrCreate(
                ['label' => $item['label']],
                [
                    ...$item,
                    'status' => SiteLink::STATUS_PUBLISHED,
                ]
            );
        }
    }
}
