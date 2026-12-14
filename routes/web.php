<?php

use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\LeaderMessageController as AdminLeaderMessageController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PlaceholderController as AdminPlaceholderController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\SystemLinkController as AdminSystemLinkController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VisionMissionController as AdminVisionMissionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AgendaController;
use App\Http\Controllers\Public\AnnouncementController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\FacilityController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\ProfileController as PublicProfileController;
use App\Http\Controllers\Public\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/profil', [PublicProfileController::class, 'index'])->name('profil');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('study-programs.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

Route::get('/agenda', [AgendaController::class, 'index'])->name('agendas.index');
Route::get('/agenda/{slug}', [AgendaController::class, 'show'])->name('agendas.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');

Route::redirect('/dashboard', '/admin')->middleware('auth')->name('dashboard');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin.access'])
    ->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::resource('berita', AdminNewsController::class)
            ->except(['show'])
            ->parameters(['berita' => 'news']);

        Route::resource('pengumuman', AdminAnnouncementController::class)
            ->except(['show'])
            ->parameters(['pengumuman' => 'announcement']);

        // Agenda Kegiatan
        Route::middleware('can:agenda.lihat')->group(function () {
            Route::resource('agenda', AdminAgendaController::class)
                ->except(['show'])
                ->parameters(['agenda' => 'agenda']);
            Route::patch('agenda/{agenda}/toggle-active', [AdminAgendaController::class, 'toggleActive'])
                ->middleware('can:agenda.ubah')
                ->name('agenda.toggle-active');
        });

        // Hero Slider
        Route::middleware('can:hero.lihat')->group(function () {
            Route::resource('hero', AdminHeroSlideController::class)
                ->except(['show'])
                ->parameters(['hero' => 'hero']);
            Route::patch('hero/{hero}/toggle-active', [AdminHeroSlideController::class, 'toggleActive'])
                ->middleware('can:hero.ubah')
                ->name('hero.toggle-active');
            Route::patch('hero/{hero}/update-order', [AdminHeroSlideController::class, 'updateOrder'])
                ->middleware('can:hero.ubah')
                ->name('hero.update-order');
        });

        // Fasilitas
        Route::middleware('can:fasilitas.lihat')->group(function () {
            Route::resource('fasilitas', AdminFacilityController::class)
                ->except(['show'])
                ->parameters(['fasilitas' => 'fasilita']);
            Route::patch('fasilitas/{fasilita}/toggle-active', [AdminFacilityController::class, 'toggleActive'])
                ->middleware('can:fasilitas.ubah')
                ->name('fasilitas.toggle-active');
            Route::patch('fasilitas/{fasilita}/update-order', [AdminFacilityController::class, 'updateOrder'])
                ->middleware('can:fasilitas.ubah')
                ->name('fasilitas.update-order');
        });

        // Testimoni
        Route::middleware('can:testimoni.lihat')->group(function () {
            Route::resource('testimoni', AdminTestimonialController::class)
                ->except(['show'])
                ->parameters(['testimoni' => 'testimoni']);
            Route::patch('testimoni/{testimoni}/toggle-active', [AdminTestimonialController::class, 'toggleActive'])
                ->middleware('can:testimoni.ubah')
                ->name('testimoni.toggle-active');
            Route::patch('testimoni/{testimoni}/update-order', [AdminTestimonialController::class, 'updateOrder'])
                ->middleware('can:testimoni.ubah')
                ->name('testimoni.update-order');
        });

        // Program Studi
        Route::middleware('can:prodi.lihat')->group(function () {
            Route::resource('prodi', AdminStudyProgramController::class)
                ->except(['show'])
                ->parameters(['prodi' => 'studyProgram']);
            Route::patch('prodi/{studyProgram}/toggle-active', [AdminStudyProgramController::class, 'toggleActive'])
                ->middleware('can:prodi.ubah')
                ->name('prodi.toggle-active');
            Route::patch('prodi/{studyProgram}/update-order', [AdminStudyProgramController::class, 'updateOrder'])
                ->middleware('can:prodi.ubah')
                ->name('prodi.update-order');
        });

        // Tautan Sistem
        Route::middleware('can:tautansistem.lihat')->group(function () {
            Route::resource('tautansistem', AdminSystemLinkController::class)
                ->except(['show'])
                ->parameters(['tautansistem' => 'systemLink']);
            Route::patch('tautansistem/{systemLink}/toggle-active', [AdminSystemLinkController::class, 'toggleActive'])
                ->middleware('can:tautansistem.ubah')
                ->name('tautansistem.toggle-active');
            Route::patch('tautansistem/{systemLink}/update-order', [AdminSystemLinkController::class, 'updateOrder'])
                ->middleware('can:tautansistem.ubah')
                ->name('tautansistem.update-order');
        });

        // Visi-Misi
        Route::middleware('can:visimisi.lihat')->group(function () {
            Route::resource('visimisi', AdminVisionMissionController::class)
                ->except(['show'])
                ->parameters(['visimisi' => 'visionMission']);
            // Tidak ada toggle-active karena tidak ada field is_active
            Route::patch('visimisi/{visionMission}/update-order', [AdminVisionMissionController::class, 'updateOrder'])
                ->middleware('can:visimisi.ubah')
                ->name('visimisi.update-order');
        });

        // Sambutan Pimpinan (form tunggal)
        Route::middleware('can:sambutan.lihat')->group(function () {
            Route::get('sambutan', [AdminLeaderMessageController::class, 'edit'])
                ->name('sambutan.edit');
            Route::put('sambutan', [AdminLeaderMessageController::class, 'update'])
                ->middleware('can:sambutan.ubah')
                ->name('sambutan.update');
        });

        // Pengaturan Situs (khusus super_admin, form tunggal)
        Route::middleware('can:pengaturan.lihat')->group(function () {
            Route::get('pengaturan', [AdminSiteSettingController::class, 'edit'])
                ->name('pengaturan.edit');
            Route::put('pengaturan', [AdminSiteSettingController::class, 'update'])
                ->middleware('can:pengaturan.ubah')
                ->name('pengaturan.update');
        });

        $modules = [
            'role' => 'Role',
        ];

        foreach ($modules as $slug => $label) {
            Route::get($slug, AdminPlaceholderController::class)
                ->defaults('module', $slug)
                ->defaults('label', $label)
                ->middleware("can:{$slug}.lihat")
                ->name("{$slug}.index");
        }

        Route::resource('pengguna', AdminUserController::class)
            ->except(['show'])
            ->parameters(['pengguna' => 'user']);
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
