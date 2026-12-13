<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PlaceholderController as AdminPlaceholderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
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

        $modules = [
            'hero' => 'Hero',
            'sambutan' => 'Sambutan',
            'visimisi' => 'Visi & Misi',
            'prodi' => 'Program Studi',
            'fasilitas' => 'Fasilitas',
            'testimoni' => 'Testimoni',
            'tautansistem' => 'Tautan Sistem',
            'role' => 'Role',
            'pengaturan' => 'Pengaturan',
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
