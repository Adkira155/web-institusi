<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Seed pengaturan umum situs.
     */
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'institution_name' => 'Institut Karya Bangsa',
                'abbreviation' => 'IKB',
                'tagline' => 'Membangun Generasi Profesional, Berintegritas, dan Berdaya Saing Global',
                'logo' => 'images/placeholder/logo.svg',
                'address' => 'Jl. Merdeka No. 128, Kota Bandung, Jawa Barat 40115',
                'phone' => '(022) 8765-4321',
                'email' => 'info@ikb.ac.id',
                'service_hours' => 'Senin - Jumat, 08.00 - 16.00 WIB',
                'facebook' => 'https://facebook.com/institutkaryabangsa',
                'instagram' => 'https://instagram.com/institutkaryabangsa',
                'youtube' => 'https://youtube.com/@institutkaryabangsa',
                'footer_text' => 'Institut Karya Bangsa berkomitmen menyelenggarakan pendidikan tinggi yang bermutu, inklusif, dan berorientasi pada kebutuhan industri.',
                'primary_color' => '#2456A0',
                'accent_color' => '#F5D98B',
            ]
        );
    }
}
