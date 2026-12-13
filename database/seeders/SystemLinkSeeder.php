<?php

namespace Database\Seeders;

use App\Models\SystemLink;
use Illuminate\Database\Seeder;

class SystemLinkSeeder extends Seeder
{
    /**
     * Seed tautan sistem informasi kampus.
     */
    public function run(): void
    {
        $links = [
            [
                'name' => 'SIAKAD',
                'url' => 'https://siakad.ikb.ac.id',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'E-Learning',
                'url' => 'https://elearning.ikb.ac.id',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Perpustakaan',
                'url' => 'https://perpustakaan.ikb.ac.id',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'PMB',
                'url' => 'https://pmb.ikb.ac.id',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Repositori',
                'url' => 'https://repositori.ikb.ac.id',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($links as $link) {
            SystemLink::query()->updateOrCreate(
                ['name' => $link['name']],
                $link
            );
        }
    }
}
