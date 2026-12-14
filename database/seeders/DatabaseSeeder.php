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
        $this->call(RolePermissionSeeder::class);

        $legacyAdmin = User::query()->firstOrCreate(
            ['email' => 'admin@ikb.ac.id'],
            [
                'name' => 'Administrator Situs',
                'password' => 'password',
                'is_active' => true,
            ]
        );

        $legacyAdmin->syncRoles(['super_admin']);

        $this->call([
            SiteSettingSeeder::class,
            HeroSlideSeeder::class,
            LeaderMessageSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            AgendaSeeder::class,
            VisionMissionSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            TestimonialSeeder::class,
            SystemLinkSeeder::class,
        ]);
    }
}
