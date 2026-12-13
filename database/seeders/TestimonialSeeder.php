<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Seed testimoni mahasiswa, alumni, dan mitra.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Nadia Putri Ramadhani',
                'origin' => 'mahasiswa',
                'content' => 'Dosen selalu terbuka terhadap diskusi dan mendorong kami terlibat dalam proyek nyata. Fasilitas laboratorium sangat membantu saya mendalami minat di bidang analisis data.',
                'photo' => 'images/placeholder/testimonial.svg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Fajar Nugroho',
                'origin' => 'alumni',
                'content' => 'Pengalaman magang yang difasilitasi kampus menjadi bekal berharga saat saya mulai bekerja. Budaya kolaborasi di IKB membuat saya percaya diri menghadapi tantangan industri.',
                'photo' => 'images/placeholder/testimonial.svg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Siti Marlina',
                'origin' => 'alumni',
                'content' => 'Pembelajaran berbasis studi kasus membuat saya terbiasa berpikir sistematis. Kini saya bekerja sebagai analis keuangan dan merasakan langsung manfaat kurikulum yang aplikatif.',
                'photo' => 'images/placeholder/testimonial.svg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Andi Kurniawan',
                'origin' => 'mitra',
                'content' => 'Sebagai mitra industri, kami melihat lulusan IKB memiliki etos kerja tinggi dan cepat beradaptasi. Kolaborasi program magang berjalan baik dan menghasilkan talenta yang siap pakai.',
                'photo' => 'images/placeholder/testimonial.svg',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial
            );
        }
    }
}
