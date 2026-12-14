<?php

namespace Tests\Feature\Admin;

use App\Models\Agenda;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AgendaManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $adminKonten;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->superAdmin = User::query()->where('email', 'superadmin@contoh.test')->firstOrFail();
        $this->adminKonten = User::query()->where('email', 'admin@contoh.test')->firstOrFail();
        $this->editor = User::query()->where('email', 'editor@contoh.test')->firstOrFail();
    }

    public function test_admin_konten_bisa_tambah_ubah_toggle_dan_hapus_agenda(): void
    {
        Storage::fake('public');

        $this->actingAs($this->adminKonten);

        $this->get(route('admin.agenda.index'))
            ->assertOk()
            ->assertSee('Manajemen Agenda');

        $this->get(route('admin.agenda.create'))
            ->assertOk()
            ->assertSee('Tambah Agenda');

        $gambarAwal = UploadedFile::fake()->image('agenda-awal.jpg', 800, 500);

        $this->post(route('admin.agenda.store'), [
            'title' => 'Seminar Kepemimpinan Mahasiswa',
            'description' => 'Seminar pengembangan kapasitas kepemimpinan organisasi mahasiswa.',
            'event_date' => '2027-01-10',
            'end_date' => '2027-01-11',
            'location' => 'Auditorium Kampus',
            'is_active' => '1',
            'image' => $gambarAwal,
        ])
            ->assertRedirect(route('admin.agenda.index'))
            ->assertSessionHas('success', 'Agenda berhasil ditambahkan.');

        $agenda = Agenda::query()
            ->where('title', 'Seminar Kepemimpinan Mahasiswa')
            ->firstOrFail();

        $this->assertSame('seminar-kepemimpinan-mahasiswa', $agenda->slug);
        $this->assertSame('2027-01-10', $agenda->event_date->toDateString());
        $this->assertSame('2027-01-11', $agenda->end_date->toDateString());
        $this->assertTrue($agenda->is_active);
        $this->assertNotNull($agenda->image);
        Storage::disk('public')->assertExists($agenda->image);

        $gambarLama = $agenda->image;

        $this->get(route('admin.agenda.edit', $agenda))
            ->assertOk()
            ->assertSee('Ubah Agenda')
            ->assertSee('Seminar Kepemimpinan Mahasiswa');

        $gambarBaru = UploadedFile::fake()->image('agenda-baru.png', 800, 500);

        $this->put(route('admin.agenda.update', $agenda), [
            'title' => 'Seminar Kepemimpinan Mahasiswa Diperbarui',
            'description' => 'Seminar kepemimpinan dengan rangkaian materi yang diperbarui.',
            'event_date' => '2027-01-12',
            'end_date' => '',
            'location' => 'Aula Serbaguna',
            'is_active' => '0',
            'image' => $gambarBaru,
        ])
            ->assertRedirect(route('admin.agenda.index'))
            ->assertSessionHas('success', 'Agenda berhasil diperbarui.');

        $agenda->refresh();

        $this->assertSame('Seminar Kepemimpinan Mahasiswa Diperbarui', $agenda->title);
        $this->assertSame('seminar-kepemimpinan-mahasiswa-diperbarui', $agenda->slug);
        $this->assertNull($agenda->end_date);
        $this->assertFalse($agenda->is_active);
        Storage::disk('public')->assertMissing($gambarLama);
        Storage::disk('public')->assertExists($agenda->image);

        $this->patch(route('admin.agenda.toggle-active', $agenda))
            ->assertRedirect(route('admin.agenda.index'))
            ->assertSessionHas('success', 'Agenda berhasil diaktifkan.');

        $agenda->refresh();

        $this->assertTrue($agenda->is_active);

        $gambarHapus = $agenda->image;

        $this->delete(route('admin.agenda.destroy', $agenda))
            ->assertRedirect(route('admin.agenda.index'))
            ->assertSessionHas('success', 'Agenda berhasil dihapus.');

        $this->assertDatabaseMissing('agendas', ['id' => $agenda->id]);
        Storage::disk('public')->assertMissing($gambarHapus);
    }

    public function test_super_admin_dan_admin_konten_dapat_membuka_modul_agenda(): void
    {
        foreach ([$this->superAdmin, $this->adminKonten] as $user) {
            $this->actingAs($user)
                ->get(route('admin.agenda.index'))
                ->assertOk();

            $this->actingAs($user)
                ->get(route('admin.agenda.create'))
                ->assertOk();
        }
    }

    public function test_editor_mendapat_403_di_seluruh_aksi_agenda(): void
    {
        $agenda = Agenda::query()->create([
            'title' => 'Agenda Editor',
            'slug' => 'agenda-editor',
            'description' => 'Agenda untuk pengujian akses editor.',
            'event_date' => now()->addDays(5)->toDateString(),
            'location' => 'Ruang Rapat',
            'is_active' => true,
        ]);

        $payload = [
            'title' => 'Agenda Editor Baru',
            'description' => 'Agenda baru untuk pengujian akses editor.',
            'event_date' => now()->addDays(7)->toDateString(),
            'location' => 'Aula',
            'is_active' => '1',
        ];

        $this->actingAs($this->editor)
            ->get(route('admin.agenda.index'))
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->get(route('admin.agenda.create'))
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->get(route('admin.agenda.edit', $agenda))
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->post(route('admin.agenda.store'), $payload)
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->put(route('admin.agenda.update', $agenda), $payload)
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->patch(route('admin.agenda.toggle-active', $agenda))
            ->assertForbidden();

        $this->actingAs($this->editor)
            ->delete(route('admin.agenda.destroy', $agenda))
            ->assertForbidden();

        $this->assertDatabaseHas('agendas', ['id' => $agenda->id]);
    }

    public function test_validasi_agenda_berbahasa_indonesia(): void
    {
        Storage::fake('public');

        $this->actingAs($this->adminKonten)
            ->from(route('admin.agenda.create'))
            ->post(route('admin.agenda.store'), [
                'title' => '',
                'description' => '',
                'event_date' => '',
                'location' => '',
                'is_active' => 'tidak-valid',
                'image' => UploadedFile::fake()->create('poster.txt', 10, 'text/plain'),
            ])
            ->assertRedirect(route('admin.agenda.create'))
            ->assertSessionHasErrors(['title', 'description', 'event_date', 'location', 'is_active', 'image']);

        $this->actingAs($this->adminKonten)
            ->from(route('admin.agenda.create'))
            ->post(route('admin.agenda.store'), [
                'title' => 'Agenda Tanggal Tidak Valid',
                'description' => 'Deskripsi agenda.',
                'event_date' => '2027-05-10',
                'end_date' => '2027-05-01',
                'location' => 'Aula',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.agenda.create'))
            ->assertSessionHasErrors('end_date');

        $this->assertDatabaseCount('agendas', 0);
    }

    public function test_pencarian_dan_filter_status_agenda(): void
    {
        Agenda::query()->create([
            'title' => 'Seminar Akademik',
            'slug' => 'seminar-akademik',
            'description' => 'Seminar akademik tahunan.',
            'event_date' => now()->addDays(3)->toDateString(),
            'location' => 'Aula Utara',
            'is_active' => true,
        ]);

        Agenda::query()->create([
            'title' => 'Workshop Desain',
            'slug' => 'workshop-desain',
            'description' => 'Workshop desain komunikasi visual.',
            'event_date' => now()->addDays(8)->toDateString(),
            'location' => 'Laboratorium Selatan',
            'is_active' => false,
        ]);

        $this->actingAs($this->adminKonten)
            ->get(route('admin.agenda.index', ['q' => 'Seminar']))
            ->assertOk()
            ->assertSee('Seminar Akademik')
            ->assertDontSee('Workshop Desain');

        $this->actingAs($this->adminKonten)
            ->get(route('admin.agenda.index', ['status' => '0']))
            ->assertOk()
            ->assertSee('Workshop Desain')
            ->assertDontSee('Seminar Akademik');

        $this->actingAs($this->adminKonten)
            ->get(route('admin.agenda.index', ['q' => 'Laboratorium']))
            ->assertOk()
            ->assertSee('Workshop Desain')
            ->assertDontSee('Seminar Akademik');
    }
}
