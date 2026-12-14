<?php

namespace Database\Seeders;

use App\Models\LeaderMessage;
use Illuminate\Database\Seeder;

class LeaderMessageSeeder extends Seeder
{
    /**
     * Seed sambutan pimpinan institusi.
     */
    public function run(): void
    {
        $messages = [
            [
                'name' => 'Prof. Dr. Ahmad Fauzi, M.Si.',
                'position' => 'Rektor',
                'photo' => 'images/placeholder/leader.svg',
                'content' => 'Assalamualaikum warahmatullahi wabarakatuh. Selamat datang di Institut Karya Bangsa. Kami percaya bahwa pendidikan bukan sekadar transfer ilmu, melainkan proses membentuk karakter, integritas, dan kemampuan berpikir kritis. Melalui kurikulum yang adaptif serta kemitraan dengan industri, kami berkomitmen menyiapkan lulusan yang siap berkontribusi bagi masyarakat dan pembangunan bangsa.',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Siti Rahmawati, S.E., M.M.',
                'position' => 'Wakil Rektor Bidang Akademik',
                'photo' => 'images/placeholder/leader.svg',
                'content' => 'Kami terus mendorong inovasi pembelajaran yang berpusat pada mahasiswa. Dukungan dosen berpengalaman, laboratorium modern, serta program merdeka belajar menjadi bagian dari upaya kami memastikan setiap mahasiswa tumbuh sesuai potensinya.',
                'is_active' => false,
            ],
            [
                'name' => 'Dr. Budi Santosa, S.T., M.T.',
                'position' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
                'photo' => 'images/placeholder/leader.svg',
                'content' => 'Mahasiswa adalah mitra utama kami dalam membangun budaya kampus yang kreatif dan inklusif. Berbagai organisasi, komunitas, dan kegiatan kewirausahaan kami fasilitasi agar lulusan tidak hanya unggul secara akademik, tetapi juga tangguh dan berdaya saing.',
                'is_active' => false,
            ],
        ];

        foreach ($messages as $message) {
            LeaderMessage::query()->updateOrCreate(
                ['name' => $message['name']],
                $message
            );
        }
    }
}
