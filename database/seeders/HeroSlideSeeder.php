<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Seed banner utama beranda.
     */
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Selamat Datang di Institut Karya Bangsa',
                'subtitle' => 'Kampus modern yang membentuk profesional unggul melalui pembelajaran berbasis praktik dan teknologi.',
                'image' => 'images/placeholder/hero-1.svg',
                'button_text' => 'Daftar PMB',
                'button_link' => '/pmb',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Penerimaan Mahasiswa Baru 2026/2027',
                'subtitle' => 'Bergabunglah bersama ribuan mahasiswa yang siap tumbuh menjadi pemimpin masa depan bangsa.',
                'image' => 'images/placeholder/hero-2.svg',
                'button_text' => 'Informasi Pendaftaran',
                'button_link' => '/pmb',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Beasiswa Prestasi untuk Generasi Berprestasi',
                'subtitle' => 'Raih kesempatan memperoleh beasiswa penuh bagi calon mahasiswa dengan prestasi akademik dan non-akademik.',
                'image' => 'images/placeholder/hero-3.svg',
                'button_text' => 'Lihat Beasiswa',
                'button_link' => '/beasiswa',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $slide['title']],
                $slide
            );
        }
    }
}
