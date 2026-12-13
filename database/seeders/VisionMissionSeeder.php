<?php

namespace Database\Seeders;

use App\Models\VisionMission;
use Illuminate\Database\Seeder;

class VisionMissionSeeder extends Seeder
{
    /**
     * Seed visi, misi, dan tujuan institusi.
     */
    public function run(): void
    {
        $items = [
            [
                'type' => 'visi',
                'content' => 'Menjadi institusi pendidikan tinggi yang unggul dan berdaya saing global dalam pengembangan ilmu pengetahuan, teknologi, dan kewirausahaan yang berlandaskan nilai kebangsaan.',
                'sort_order' => 1,
            ],
            [
                'type' => 'misi',
                'content' => 'Menyelenggarakan pendidikan tinggi yang bermutu, inklusif, dan relevan dengan kebutuhan dunia kerja.',
                'sort_order' => 1,
            ],
            [
                'type' => 'misi',
                'content' => 'Mengembangkan penelitian dan inovasi yang memberikan manfaat bagi masyarakat dan industri.',
                'sort_order' => 2,
            ],
            [
                'type' => 'misi',
                'content' => 'Melaksanakan pengabdian kepada masyarakat berbasis kebutuhan dan potensi daerah.',
                'sort_order' => 3,
            ],
            [
                'type' => 'misi',
                'content' => 'Membangun budaya akademik yang menjunjung integritas, kolaborasi, dan keberlanjutan.',
                'sort_order' => 4,
            ],
            [
                'type' => 'misi',
                'content' => 'Memperluas kemitraan strategis dengan perguruan tinggi, industri, dan lembaga pemerintah.',
                'sort_order' => 5,
            ],
            [
                'type' => 'tujuan',
                'content' => 'Menghasilkan lulusan yang kompeten, berkarakter, dan siap bersaing di tingkat nasional maupun global.',
                'sort_order' => 1,
            ],
            [
                'type' => 'tujuan',
                'content' => 'Meningkatkan kualitas dan relevansi penelitian serta inovasi yang berdampak nyata.',
                'sort_order' => 2,
            ],
            [
                'type' => 'tujuan',
                'content' => 'Memperkuat tata kelola institusi yang transparan, akuntabel, dan berorientasi pada mutu.',
                'sort_order' => 3,
            ],
        ];

        foreach ($items as $item) {
            VisionMission::query()->updateOrCreate(
                [
                    'type' => $item['type'],
                    'sort_order' => $item['sort_order'],
                ],
                $item
            );
        }
    }
}
