<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    /**
     * Seed program studi.
     */
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Teknik Informatika',
                'level' => 'S1',
                'slug' => 'teknik-informatika',
                'description' => 'Mempelajari pengembangan perangkat lunak, kecerdasan buatan, keamanan siber, dan infrastruktur jaringan untuk menjawab kebutuhan transformasi digital.',
                'accreditation' => 'Unggul',
                'head_of_program' => 'Dr. Rian Prasetyo, S.Kom., M.T.',
                'image' => 'images/placeholder/program.svg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Sistem Informasi',
                'level' => 'S1',
                'slug' => 'sistem-informasi',
                'description' => 'Mengintegrasikan teknologi informasi dengan proses bisnis untuk menghasilkan solusi sistem yang efektif, efisien, dan berorientasi pada pengguna.',
                'accreditation' => 'Baik Sekali',
                'head_of_program' => 'Dewi Anggraini, S.Kom., M.M.',
                'image' => 'images/placeholder/program.svg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Manajemen',
                'level' => 'S1',
                'slug' => 'manajemen',
                'description' => 'Membekali mahasiswa dengan kemampuan perencanaan strategis, pengelolaan sumber daya, dan kepemimpinan organisasi di era bisnis digital.',
                'accreditation' => 'Baik Sekali',
                'head_of_program' => 'Dr. Bambang Sutrisno, S.E., M.M.',
                'image' => 'images/placeholder/program.svg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Akuntansi',
                'level' => 'D4',
                'slug' => 'akuntansi',
                'description' => 'Menyiapkan tenaga profesional di bidang akuntansi keuangan, akuntansi manajemen, perpajakan, dan audit dengan penguasaan teknologi informasi.',
                'accreditation' => 'Baik',
                'head_of_program' => 'Ratna Kusumawardani, S.E., M.Ak.',
                'image' => 'images/placeholder/program.svg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Administrasi Perkantoran',
                'level' => 'D3',
                'slug' => 'administrasi-perkantoran',
                'description' => 'Mengembangkan keterampilan administrasi, pengelolaan dokumen, komunikasi bisnis, dan pelayanan prima untuk mendukung operasional organisasi.',
                'accreditation' => 'Baik',
                'head_of_program' => 'Hendra Wijaya, S.Sos., M.AP.',
                'image' => 'images/placeholder/program.svg',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                $program
            );
        }
    }
}
