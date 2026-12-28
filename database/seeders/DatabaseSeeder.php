<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Mengisi database dengan data contoh portal Akademi Kebidanan Cendekia Medika.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PageSeeder::class,
            PostSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            HeroSlideSeeder::class,
            TestimonialSeeder::class,
            SiteLinkSeeder::class,
            CommunityServiceSeeder::class,
        ]);
    }
}
