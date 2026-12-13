<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@ikb.ac.id'],
            [
                'name' => 'Administrator Situs',
                'password' => 'password',
            ]
        );

        $this->call([
            SiteSettingSeeder::class,
            HeroSlideSeeder::class,
            LeaderMessageSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            VisionMissionSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            TestimonialSeeder::class,
            SystemLinkSeeder::class,
        ]);
    }
}
