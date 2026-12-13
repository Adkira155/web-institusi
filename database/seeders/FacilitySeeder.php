<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Seed fasilitas kampus.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Perpustakaan Modern',
                'description' => 'Menyediakan koleksi buku, jurnal elektronik, dan ruang baca nyaman dengan akses internet sepanjang jam operasional.',
                'image' => 'images/placeholder/facility.svg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium Komputer',
                'description' => 'Dilengkapi perangkat mutakhir untuk praktikum pemrograman, jaringan, keamanan siber, dan analisis data.',
                'image' => 'images/placeholder/facility.svg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Auditorium Serbaguna',
                'description' => 'Ruang berkapasitas besar untuk seminar, wisuda, kuliah umum, dan kegiatan kemahasiswaan.',
                'image' => 'images/placeholder/facility.svg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Studio Multimedia',
                'description' => 'Fasilitas produksi konten audio visual yang mendukung pembelajaran kreatif dan kegiatan organisasi mahasiswa.',
                'image' => 'images/placeholder/facility.svg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Koperasi Mahasiswa',
                'description' => 'Menyediakan kebutuhan sehari-hari mahasiswa sekaligus menjadi sarana pembelajaran kewirausahaan.',
                'image' => 'images/placeholder/facility.svg',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Lapangan Olahraga Terpadu',
                'description' => 'Area olahraga untuk futsal, basket, dan voli yang dapat digunakan untuk kegiatan perkuliahan maupun turnamen kampus.',
                'image' => 'images/placeholder/facility.svg',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                $facility
            );
        }
    }
}
