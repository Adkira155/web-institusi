<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Seed berita kampus.
     */
    public function run(): void
    {
        $user = User::query()->first();

        if (! $user) {
            $user = User::factory()->create([
                'name' => 'Administrator Situs',
                'email' => 'admin@ikb.ac.id',
            ]);
        }

        $news = [
            [
                'title' => 'Institut Karya Bangsa Resmikan Gedung Smart Classroom Terintegrasi',
                'slug' => 'ikb-resmikan-gedung-smart-classroom-terintegrasi',
                'excerpt' => 'Peresmian gedung pembelajaran digital ini menjadi tonggak baru transformasi akademik kampus.',
                'content' => "Institut Karya Bangsa resmi mengoperasikan gedung smart classroom terintegrasi yang dilengkapi perangkat presentasi interaktif, sistem audio visual, dan koneksi internet berkecepatan tinggi.\n\nGedung ini memiliki sepuluh ruang kelas yang dirancang untuk mendukung pembelajaran hybrid serta kolaborasi mahasiswa lintas program studi. Rektor menyampaikan bahwa fasilitas tersebut merupakan bagian dari peta jalan transformasi digital kampus.\n\n\"Kami ingin setiap mahasiswa memperoleh pengalaman belajar yang setara, baik di kelas maupun secara daring,\" ujar Rektor dalam sambutannya.\n\nPenggunaan gedung baru akan dimulai pada awal semester ganjil tahun akademik 2026/2027.",
                'cover_image' => 'images/placeholder/news-1.svg',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'user_id' => $user->id,
            ],
            [
                'title' => 'Mahasiswa Teknik Informatika Raih Juara Nasional Kompetisi Kecerdasan Buatan',
                'slug' => 'mahasiswa-teknik-informatika-juara-nasional-kompetisi-ai',
                'excerpt' => 'Tim mahasiswa IKB berhasil menyabet juara pertama dalam kompetisi inovasi kecerdasan buatan tingkat nasional.',
                'content' => "Tim mahasiswa Teknik Informatika Institut Karya Bangsa berhasil meraih juara pertama pada kompetisi inovasi kecerdasan buatan tingkat nasional yang diikuti lebih dari seratus tim dari berbagai perguruan tinggi.\n\nKarya yang dilombakan berupa sistem pendeteksi dini kerusakan tanaman berbasis citra digital yang dapat membantu petani mengambil keputusan secara cepat.\n\nPembimbing tim menyatakan bahwa keberhasilan ini merupakan hasil kerja keras mahasiswa dalam mengembangkan model yang akurat dan mudah digunakan di lapangan.\n\nKampus berencana mengembangkan hasil karya tersebut melalui program inkubasi kewirausahaan.",
                'cover_image' => 'images/placeholder/news-2.svg',
                'status' => 'published',
                'published_at' => now()->subDays(6),
                'user_id' => $user->id,
            ],
            [
                'title' => 'Program Studi Manajemen Gelar Seminar Kewirausahaan Digital',
                'slug' => 'prodi-manajemen-seminar-kewirausahaan-digital',
                'excerpt' => 'Seminar menghadirkan praktisi industri untuk membekali mahasiswa dengan strategi berbisnis di era digital.',
                'content' => "Program Studi Manajemen Institut Karya Bangsa menyelenggarakan seminar kewirausahaan digital yang dihadiri ratusan mahasiswa dan pelaku usaha muda.\n\nSeminar membahas strategi pemasaran digital, pengelolaan keuangan usaha rintisan, serta pentingnya validasi pasar sebelum mengembangkan produk.\n\nPara peserta memperoleh kesempatan berkonsultasi langsung dengan praktisi mengenai ide usaha yang sedang mereka kembangkan.\n\nKegiatan ini merupakan bagian dari program penguatan kompetensi kewirausahaan yang rutin dilaksanakan setiap semester.",
                'cover_image' => 'images/placeholder/news-3.svg',
                'status' => 'published',
                'published_at' => now()->subDays(10),
                'user_id' => $user->id,
            ],
            [
                'title' => 'Pengabdian Masyarakat: Dosen IKB Latih UMKM Desa Sukamaju',
                'slug' => 'pengabdian-masyarakat-dosen-ikb-latih-umkm-desa-sukamaju',
                'excerpt' => 'Pelatihan pemasaran digital dan pembukuan sederhana membantu pelaku UMKM meningkatkan daya saing.',
                'content' => "Tim dosen Institut Karya Bangsa melaksanakan program pengabdian kepada masyarakat di Desa Sukamaju dengan tema penguatan UMKM berbasis digital.\n\nPelatihan mencakup pembuatan katalog produk daring, pengelolaan media sosial usaha, serta pencatatan keuangan sederhana.\n\nPuluhan pelaku usaha mengikuti kegiatan ini dengan antusias dan berharap pendampingan dapat dilanjutkan secara berkala.\n\nProgram ini juga melibatkan mahasiswa sebagai pendamping lapangan untuk memperkuat pengalaman belajar berbasis masyarakat.",
                'cover_image' => 'images/placeholder/news-1.svg',
                'status' => 'published',
                'published_at' => now()->subDays(15),
                'user_id' => $user->id,
            ],
            [
                'title' => 'Penerimaan Mahasiswa Baru Gelombang Kedua Resmi Dibuka',
                'slug' => 'penerimaan-mahasiswa-baru-gelombang-kedua-dibuka',
                'excerpt' => 'Calon mahasiswa dapat mendaftar secara daring melalui portal PMB hingga akhir bulan depan.',
                'content' => "Institut Karya Bangsa membuka pendaftaran mahasiswa baru gelombang kedua untuk tahun akademik 2026/2027.\n\nPendaftaran dilakukan secara daring melalui portal PMB resmi kampus. Calon mahasiswa dapat memilih program studi sesuai minat dan latar belakang pendidikan.\n\nTersedia beragam jalur seleksi, termasuk prestasi akademik, prestasi non-akademik, dan tes potensi dasar.\n\nPanitia mengimbau calon pendaftar melengkapi dokumen sebelum batas waktu untuk menghindari kendala teknis pada masa akhir pendaftaran.",
                'cover_image' => 'images/placeholder/news-2.svg',
                'status' => 'published',
                'published_at' => now()->subDays(20),
                'user_id' => $user->id,
            ],
            [
                'title' => 'Penyusunan Kurikulum Berbasis OBE Tahun Akademik 2027/2028',
                'slug' => 'penyusunan-kurikulum-berbasis-obe-2027-2028',
                'excerpt' => 'Seluruh program studi menyusun kurikulum berbasis capaian pembelajaran untuk meningkatkan mutu lulusan.',
                'content' => "Institut Karya Bangsa menggelar lokakarya penyusunan kurikulum berbasis Outcome Based Education (OBE) yang diikuti seluruh koordinator program studi.\n\nLokakarya membahas perumusan capaian pembelajaran lulusan, penyelarasan bahan kajian, serta penyusunan instrumen penilaian yang terukur.\n\nDraf kurikulum yang dihasilkan akan ditinjau oleh tim pengembang kurikulum sebelum ditetapkan pada tahun akademik 2027/2028.\n\nDokumen ini masih berstatus draf dan belum dipublikasikan secara resmi.",
                'cover_image' => 'images/placeholder/news-3.svg',
                'status' => 'draft',
                'published_at' => null,
                'user_id' => $user->id,
            ],
        ];

        foreach ($news as $item) {
            News::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
