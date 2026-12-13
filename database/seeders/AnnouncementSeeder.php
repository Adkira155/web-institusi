<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Seed pengumuman kampus.
     */
    public function run(): void
    {
        $userId = User::query()->value('id');

        $announcements = [
            [
                'title' => 'Jadwal Ujian Tengah Semester Ganjil 2026/2027',
                'slug' => 'jadwal-ujian-tengah-semester-ganjil-2026-2027',
                'content' => "Ujian Tengah Semester (UTS) ganjil tahun akademik 2026/2027 dilaksanakan mulai 19 Oktober hingga 30 Oktober 2026.\n\nMahasiswa diharapkan memeriksa jadwal mata kuliah pada portal SIAKAD masing-masing dan memastikan tidak ada benturan jadwal ujian.\n\nKartu ujian dapat diunduh setelah seluruh kewajiban administrasi terpenuhi.",
                'attachment' => null,
                'published_at' => now()->subDays(4),
                'expires_at' => now()->addDays(10),
                'status' => 'published',
            ],
            [
                'title' => 'Batas Akhir Pengisian Kartu Rencana Studi Semester Ganjil',
                'slug' => 'batas-akhir-pengisian-krs-semester-ganjil',
                'content' => "Pengisian Kartu Rencana Studi (KRS) semester ganjil ditutup pada 12 September 2026 pukul 23.59 WIB.\n\nMahasiswa yang belum melakukan pengisian KRS dianggap tidak aktif pada semester berjalan.\n\nBagi mahasiswa yang mengalami kendala teknis, silakan menghubungi layanan akademik melalui surel akademik@ikb.ac.id.",
                'attachment' => null,
                'published_at' => now()->subDays(8),
                'expires_at' => now()->addDays(5),
                'status' => 'published',
            ],
            [
                'title' => 'Pendaftaran Beasiswa Prestasi Akademik 2026',
                'slug' => 'pendaftaran-beasiswa-prestasi-akademik-2026',
                'content' => "Pendaftaran beasiswa prestasi akademik tahun 2026 dibuka hingga 30 November 2026.\n\nCalon penerima harus memiliki indeks prestasi kumulatif minimal 3,50 dan tidak sedang menerima beasiswa lain dari institusi.\n\nBerkas pendaftaran meliputi transkrip nilai, surat keterangan aktif kuliah, dan sertifikat prestasi pendukung.",
                'attachment' => null,
                'published_at' => now()->subDays(12),
                'expires_at' => now()->addDays(30),
                'status' => 'published',
            ],
            [
                'title' => 'Pemeliharaan Terjadwal Sistem SIAKAD',
                'slug' => 'pemeliharaan-terjadwal-sistem-siakad',
                'content' => "Sistem SIAKAD akan menjalani pemeliharaan terjadwal pada Sabtu, 20 September 2026 pukul 22.00 hingga Minggu, 21 September 2026 pukul 04.00 WIB.\n\nSelama proses pemeliharaan, layanan pengisian KRS dan pengunduhan dokumen akademik sementara tidak dapat diakses.\n\nKami mengucapkan terima kasih atas pengertian seluruh pengguna.",
                'attachment' => null,
                'published_at' => now()->subDays(1),
                'expires_at' => now()->addDays(2),
                'status' => 'published',
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['user_id' => $userId])
            );
        }
    }
}
