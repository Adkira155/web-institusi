<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $isEditor = $user->hasRole('editor')
            && ! $user->hasAnyRole(['super_admin', 'admin_konten']);

        $newsQuery = News::query();
        $announcementQuery = Announcement::query();

        if ($isEditor) {
            $newsQuery->where('user_id', $user->id);
            $announcementQuery->where('user_id', $user->id);
        }

        $stats = [
            'berita' => (clone $newsQuery)->count(),
            'pengumuman' => (clone $announcementQuery)->count(),
        ];

        if (! $isEditor) {
            $stats['prodi'] = StudyProgram::query()->count();
            $stats['fasilitas'] = Facility::query()->count();
        }

        $latestNews = $newsQuery
            ->with('user')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestNews' => $latestNews,
            'isEditor' => $isEditor,
        ]);
    }
}
