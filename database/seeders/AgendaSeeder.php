<?php

namespace Database\Seeders;

use App\Models\Agenda;
use Illuminate\Database\Seeder;

class AgendaSeeder extends Seeder
{
    /**
     * Seed agenda kegiatan kampus.
     */
    public function run(): void
    {
        $agendas = [
            [
                'title' => 'Seminar Nasional Transformasi Digital Kampus',
                'slug' => 'seminar-nasional-transformasi-digital-kampus',
                'description' => 'Seminar nasional yang membahas strategi transformasi digital perguruan tinggi, penguatan layanan akademik berbasis teknologi, dan kesiapan sumber daya manusia menghadapi era kecerdasan artifisial.',
                'event_date' => now()->addDays(5)->toDateString(),
                'end_date' => null,
                'location' => 'Auditorium Utama Kampus',
                'image' => 'images/placeholder/agenda.svg',
                'is_active' => true,
            ],
            [
                'title' => 'Workshop Penulisan Karya Ilmiah Mahasiswa',
                'slug' => 'workshop-penulisan-karya-ilmiah-mahasiswa',
                'description' => 'Pelatihan penulisan artikel ilmiah yang baik dan benar, mulai dari penyusunan gagasan, telaah pustaka, metodologi, hingga teknik submission ke jurnal nasional terakreditasi.',
                'event_date' => now()->addDays(12)->toDateString(),
                'end_date' => null,
                'location' => 'Ruang Rapat Fakultas',
                'image' => 'images/placeholder/agenda.svg',
                'is_active' => true,
            ],
            [
                'title' => 'Festival Inovasi dan Kewirausahaan Mahasiswa',
                'slug' => 'festival-inovasi-dan-kewirausahaan-mahasiswa',
                'description' => 'Pameran produk inovasi mahasiswa, kompetisi ide bisnis, serta temu mitra industri untuk mendorong lahirnya usaha rintisan berbasis kebutuhan masyarakat.',
                'event_date' => now()->addDays(20)->toDateString(),
                'end_date' => now()->addDays(22)->toDateString(),
                'location' => 'Lapangan Utama Kampus',
                'image' => 'images/placeholder/agenda.svg',
                'is_active' => true,
            ],
            [
                'title' => 'Kuliah Umum Kepemimpinan dan Kebangsaan',
                'slug' => 'kuliah-umum-kepemimpinan-dan-kebangsaan',
                'description' => 'Kuliah umum yang menghadirkan pemimpin nasional untuk membahas nilai kebangsaan, integritas, dan peran generasi muda dalam pembangunan Indonesia.',
                'event_date' => now()->addDays(30)->toDateString(),
                'end_date' => null,
                'location' => 'Aula Serbaguna Kampus',
                'image' => 'images/placeholder/agenda.svg',
                'is_active' => true,
            ],
        ];

        foreach ($agendas as $agenda) {
            Agenda::query()->updateOrCreate(
                ['slug' => $agenda['slug']],
                $agenda
            );
        }
    }
}
