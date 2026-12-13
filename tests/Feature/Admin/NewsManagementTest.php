<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class NewsManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $adminKonten;

    private User $editor;

    private User $otherEditor;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'berita.lihat',
            'berita.tambah',
            'berita.ubah',
            'berita.hapus',
            'berita.terbitkan',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $superAdminRole = Role::findOrCreate('super_admin', 'web');
        $adminKontenRole = Role::findOrCreate('admin_konten', 'web');
        $editorRole = Role::findOrCreate('editor', 'web');

        $superAdminRole->syncPermissions($permissions);
        $adminKontenRole->syncPermissions($permissions);
        $editorRole->syncPermissions(['berita.lihat', 'berita.tambah', 'berita.ubah']);

        $this->superAdmin = User::factory()->create(['name' => 'Super Admin']);
        $this->superAdmin->assignRole('super_admin');

        $this->adminKonten = User::factory()->create(['name' => 'Admin Konten']);
        $this->adminKonten->assignRole('admin_konten');

        $this->editor = User::factory()->create(['name' => 'Editor Satu']);
        $this->editor->assignRole('editor');

        $this->otherEditor = User::factory()->create(['name' => 'Editor Dua']);
        $this->otherEditor->assignRole('editor');
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('admin.berita.index'))
            ->assertRedirect(route('login'));
    }

    public function test_pengguna_tanpa_role_tidak_bisa_mengakses_berita_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.berita.index'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error', 'Akun Anda tidak memiliki akses ke area admin.');
    }

    public function test_super_admin_dan_admin_konten_bisa_tambah_ubah_dan_hapus_berita(): void
    {
        Storage::fake(config('filesystems.default'));

        foreach ([$this->superAdmin, $this->adminKonten] as $actor) {
            $this->actingAs($actor);

            $this->get(route('admin.berita.index'))
                ->assertOk()
                ->assertSee('Manajemen Berita');

            $this->get(route('admin.berita.create'))
                ->assertOk()
                ->assertSee('Tambah Berita')
                ->assertSee('Status Publikasi');

            $coverAwal = UploadedFile::fake()->image('sampul-awal.jpg', 800, 600);

            $storeResponse = $this->post(route('admin.berita.store'), [
                'title' => 'Berita Kampus Terkini',
                'excerpt' => 'Ringkasan berita terkini.',
                'content' => 'Isi lengkap berita kampus terkini.',
                'cover_image' => $coverAwal,
                'status' => 'published',
                'published_at' => '2026-12-13T09:30',
            ]);

            $storeResponse->assertRedirect(route('admin.berita.index'))
                ->assertSessionHas('success', 'Berita berhasil ditambahkan.');

            $news = News::query()->where('title', 'Berita Kampus Terkini')->latest('id')->firstOrFail();

            $this->assertSame($actor->id, $news->user_id);
            $this->assertSame('published', $news->status);
            $this->assertNotNull($news->published_at);
            $this->assertNotNull($news->cover_image);
            Storage::disk(config('filesystems.default'))->assertExists($news->cover_image);

            $oldCoverPath = $news->cover_image;

            $this->get(route('admin.berita.edit', $news))
                ->assertOk()
                ->assertSee('Ubah Berita')
                ->assertSee('Berita Kampus Terkini');

            $coverBaru = UploadedFile::fake()->image('sampul-baru.png', 800, 600);

            $updateResponse = $this->put(route('admin.berita.update', $news), [
                'title' => 'Berita Kampus Diperbarui',
                'excerpt' => 'Ringkasan diperbarui.',
                'content' => 'Isi berita diperbarui.',
                'cover_image' => $coverBaru,
                'status' => 'draft',
                'published_at' => '',
            ]);

            $updateResponse->assertRedirect(route('admin.berita.index'))
                ->assertSessionHas('success', 'Berita berhasil diperbarui.');

            $news->refresh();

            $this->assertSame('Berita Kampus Diperbarui', $news->title);
            $this->assertSame('berita-kampus-diperbarui', $news->slug);
            $this->assertSame('draft', $news->status);
            $this->assertNull($news->published_at);
            Storage::disk(config('filesystems.default'))->assertMissing($oldCoverPath);
            Storage::disk(config('filesystems.default'))->assertExists($news->cover_image);

            $coverToDelete = $news->cover_image;

            $deleteResponse = $this->delete(route('admin.berita.destroy', $news));

            $deleteResponse->assertRedirect(route('admin.berita.index'))
                ->assertSessionHas('success', 'Berita berhasil dihapus.');

            $this->assertDatabaseMissing('news', ['id' => $news->id]);
            Storage::disk(config('filesystems.default'))->assertMissing($coverToDelete);
        }
    }

    public function test_slug_otomatis_unik_saat_judul_bentrok(): void
    {
        $this->actingAs($this->adminKonten);

        $this->post(route('admin.berita.store'), [
            'title' => 'Seminar Nasional',
            'content' => 'Isi pertama.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.berita.index'));

        $this->post(route('admin.berita.store'), [
            'title' => 'Seminar Nasional',
            'content' => 'Isi kedua.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.berita.index'));

        $slugs = News::query()->orderBy('id')->pluck('slug')->all();

        $this->assertSame(['seminar-nasional', 'seminar-nasional-2'], $slugs);
    }

    public function test_editor_hanya_melihat_dan_mengubah_berita_miliknya_dengan_status_selalu_draft(): void
    {
        $milikEditor = News::query()->create([
            'title' => 'Berita Milik Editor',
            'slug' => 'berita-milik-editor',
            'content' => 'Isi berita editor.',
            'status' => 'draft',
            'user_id' => $this->editor->id,
        ]);

        $milikLain = News::query()->create([
            'title' => 'Berita Milik Orang Lain',
            'slug' => 'berita-milik-orang-lain',
            'content' => 'Isi berita orang lain.',
            'status' => 'published',
            'published_at' => now(),
            'user_id' => $this->otherEditor->id,
        ]);

        $this->actingAs($this->editor);

        $indexResponse = $this->get(route('admin.berita.index'));
        $indexResponse->assertOk()
            ->assertSee('Berita Milik Editor')
            ->assertDontSee('Berita Milik Orang Lain')
            ->assertDontSee('Hapus berita ini?');

        $this->get(route('admin.berita.create'))
            ->assertOk()
            ->assertDontSee('name="status"', false);

        $this->post(route('admin.berita.store'), [
            'title' => 'Berita Baru Editor',
            'content' => 'Konten berita baru editor.',
            'status' => 'published',
            'published_at' => '2026-12-13T10:00',
        ])->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('success', 'Berita berhasil ditambahkan.');

        $created = News::query()->where('title', 'Berita Baru Editor')->firstOrFail();
        $this->assertSame('draft', $created->status);
        $this->assertNull($created->published_at);
        $this->assertSame($this->editor->id, $created->user_id);

        $this->get(route('admin.berita.edit', $milikEditor))
            ->assertOk()
            ->assertSee('Berita Milik Editor');

        $this->put(route('admin.berita.update', $milikEditor), [
            'title' => 'Berita Editor Diubah',
            'content' => 'Konten diubah.',
            'status' => 'published',
            'published_at' => '2026-12-13T12:00',
        ])->assertRedirect(route('admin.berita.index'))
            ->assertSessionHas('success', 'Berita berhasil diperbarui.');

        $milikEditor->refresh();
        $this->assertSame('Berita Editor Diubah', $milikEditor->title);
        $this->assertSame('draft', $milikEditor->status);
        $this->assertNull($milikEditor->published_at);

        $this->delete(route('admin.berita.destroy', $milikEditor))->assertForbidden();

        $this->get(route('admin.berita.edit', $milikLain))->assertForbidden();
        $this->put(route('admin.berita.update', $milikLain), [
            'title' => 'Coba Ubah',
            'content' => 'Coba ubah isi.',
        ])->assertForbidden();
        $this->delete(route('admin.berita.destroy', $milikLain))->assertForbidden();
    }

    public function test_pencarian_filter_status_dan_paginasi_berita_admin(): void
    {
        foreach (range(1, 11) as $index) {
            News::query()->create([
                'title' => sprintf('Berita Akademik %02d', $index),
                'slug' => "berita-akademik-{$index}",
                'content' => "Isi berita {$index}",
                'status' => $index % 2 === 0 ? 'published' : 'draft',
                'published_at' => $index % 2 === 0 ? now()->subDays($index) : null,
                'user_id' => $this->superAdmin->id,
            ]);
        }

        News::query()->create([
            'title' => 'Prestasi Olahraga Mahasiswa',
            'slug' => 'prestasi-olahraga-mahasiswa',
            'content' => 'Konten olahraga.',
            'status' => 'published',
            'published_at' => now(),
            'user_id' => $this->superAdmin->id,
        ]);

        $this->actingAs($this->superAdmin);

        $paginated = $this->get(route('admin.berita.index'));
        $paginated->assertOk();
        $this->assertCount(10, $paginated->viewData('news')->items());
        $this->assertTrue($paginated->viewData('news')->hasMorePages());

        $this->get(route('admin.berita.index', ['q' => 'Olahraga']))
            ->assertOk()
            ->assertSee('Prestasi Olahraga Mahasiswa')
            ->assertDontSee('Berita Akademik 01');

        $this->get(route('admin.berita.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('Berita Akademik 01')
            ->assertDontSee('Prestasi Olahraga Mahasiswa');
    }

    public function test_validasi_berita_berbahasa_indonesia_dan_nilai_lama_terjaga(): void
    {
        $this->actingAs($this->superAdmin);

        $response = $this->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'title' => '',
                'excerpt' => 'Ringkasan lama tetap ada',
                'content' => '',
                'cover_image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
                'status' => 'tidak-valid',
            ]);

        $response->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors(['title', 'content', 'cover_image', 'status'])
            ->assertSessionHasInput('excerpt', 'Ringkasan lama tetap ada');
    }

    public function test_isi_berita_di_halaman_publik_di_escape(): void
    {
        $news = News::query()->create([
            'title' => 'Berita Uji Escaping',
            'slug' => 'berita-uji-escaping',
            'content' => '<script>alert("xss")</script>',
            'status' => 'published',
            'published_at' => now(),
            'user_id' => $this->superAdmin->id,
        ]);

        $response = $this->get(route('news.show', $news->slug));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false);
    }
}
