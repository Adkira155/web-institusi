<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $adminKonten;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->adminKonten = User::query()->where('email', 'admin@contoh.test')->firstOrFail();
    }

    public function test_admin_konten_bisa_tambah_ubah_dan_hapus_pengumuman(): void
    {
        Storage::fake('public');

        $this->actingAs($this->adminKonten);

        $this->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('Manajemen Pengumuman');

        $this->get(route('admin.pengumuman.create'))
            ->assertOk()
            ->assertSee('Tambah Pengumuman')
            ->assertSee('Status Publikasi');

        $lampiranAwal = UploadedFile::fake()->create('pengumuman-awal.pdf', 120, 'application/pdf');

        $this->post(route('admin.pengumuman.store'), [
            'title' => 'Pengumuman Ujian Akhir',
            'content' => 'Jadwal ujian akhir semester telah diumumkan.',
            'attachment' => $lampiranAwal,
            'status' => 'published',
            'published_at' => '2026-12-14T09:00',
            'expires_at' => '2026-12-31T09:00',
        ])
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('success', 'Pengumuman berhasil ditambahkan.');

        $announcement = Announcement::query()
            ->where('title', 'Pengumuman Ujian Akhir')
            ->firstOrFail();

        $this->assertSame($this->adminKonten->id, $announcement->user_id);
        $this->assertSame('published', $announcement->status);
        $this->assertNotNull($announcement->published_at);
        $this->assertNotNull($announcement->expires_at);
        $this->assertNotNull($announcement->attachment);
        Storage::disk('public')->assertExists($announcement->attachment);

        $lampiranLama = $announcement->attachment;

        $this->get(route('admin.pengumuman.edit', $announcement))
            ->assertOk()
            ->assertSee('Ubah Pengumuman')
            ->assertSee('Pengumuman Ujian Akhir');

        $lampiranBaru = UploadedFile::fake()->create('pengumuman-baru.docx', 80, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $this->put(route('admin.pengumuman.update', $announcement), [
            'title' => 'Pengumuman Ujian Akhir Diperbarui',
            'content' => 'Jadwal ujian akhir semester yang diperbarui.',
            'attachment' => $lampiranBaru,
            'status' => 'draft',
            'published_at' => '',
            'expires_at' => '',
        ])
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('success', 'Pengumuman berhasil diperbarui.');

        $announcement->refresh();

        $this->assertSame('Pengumuman Ujian Akhir Diperbarui', $announcement->title);
        $this->assertSame('pengumuman-ujian-akhir-diperbarui', $announcement->slug);
        $this->assertSame('draft', $announcement->status);
        $this->assertNull($announcement->published_at);
        $this->assertNull($announcement->expires_at);
        Storage::disk('public')->assertMissing($lampiranLama);
        Storage::disk('public')->assertExists($announcement->attachment);

        $lampiranHapus = $announcement->attachment;

        $this->delete(route('admin.pengumuman.destroy', $announcement))
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('success', 'Pengumuman berhasil dihapus.');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
        Storage::disk('public')->assertMissing($lampiranHapus);
    }

    public function test_validasi_lampiran_pengumuman_berbahasa_indonesia(): void
    {
        Storage::fake('public');

        $this->actingAs($this->adminKonten)
            ->from(route('admin.pengumuman.create'))
            ->post(route('admin.pengumuman.store'), [
                'title' => '',
                'content' => '',
                'attachment' => UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain'),
                'status' => 'tidak-valid',
            ])
            ->assertRedirect(route('admin.pengumuman.create'))
            ->assertSessionHasErrors(['title', 'content', 'attachment', 'status']);

        $this->actingAs($this->adminKonten)
            ->from(route('admin.pengumuman.create'))
            ->post(route('admin.pengumuman.store'), [
                'title' => 'Pengumuman Lampiran Besar',
                'content' => 'Isi pengumuman.',
                'attachment' => UploadedFile::fake()->create('dokumen-besar.pdf', 6000, 'application/pdf'),
                'status' => 'draft',
            ])
            ->assertRedirect(route('admin.pengumuman.create'))
            ->assertSessionHasErrors('attachment');

        $this->assertDatabaseCount('announcements', 0);
    }
}
