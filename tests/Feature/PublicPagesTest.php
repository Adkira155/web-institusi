<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_semua_halaman_publik_utama_dapat_dibuka(): void
    {
        $routes = [
            'home',
            'profil',
            'study-programs.index',
            'facilities.index',
            'news.index',
            'announcements.index',
            'agendas.index',
            'contact.index',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))
                ->assertOk();
        }
    }

    public function test_halaman_detail_berita_dan_pengumuman_dapat_dibuka(): void
    {
        $news = News::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->firstOrFail();

        $announcement = Announcement::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->firstOrFail();

        $this->get(route('news.show', $news->slug))->assertOk();
        $this->get(route('announcements.show', $announcement->slug))->assertOk();
    }

    public function test_slug_berita_dan_pengumuman_yang_tidak_ada_memberi_404(): void
    {
        $this->get(route('news.show', 'berita-tidak-ada'))
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan');

        $this->get(route('announcements.show', 'pengumuman-tidak-ada'))
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan');
    }
}
