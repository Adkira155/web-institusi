<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;

class AnnouncementController extends Controller
{
    /**
     * Tampilkan daftar pengumuman yang masih aktif.
     */
    public function index(): View
    {
        $announcements = Announcement::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('public.announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    /**
     * Tampilkan detail pengumuman yang sudah terbit.
     */
    public function show(string $slug): View
    {
        $announcement = Announcement::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            })
            ->firstOrFail();

        return view('public.announcements.show', [
            'announcement' => $announcement,
        ]);
    }
}
