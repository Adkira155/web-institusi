<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\LeaderMessage;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\VisionMission;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda publik.
     */
    public function __invoke(): View
    {
        $heroSlides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $leaderMessage = LeaderMessage::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        $latestNews = News::query()
            ->with('user')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->take(6)
            ->get();

        $announcements = Announcement::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            })
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        $upcomingAgendas = Agenda::query()
            ->active()
            ->upcoming()
            ->orderBy('event_date')
            ->orderBy('id')
            ->take(4)
            ->get();

        $vision = VisionMission::query()
            ->where('type', 'visi')
            ->orderBy('sort_order')
            ->first();

        $missions = VisionMission::query()
            ->where('type', 'misi')
            ->orderBy('sort_order')
            ->get();

        $studyPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $facilities = Facility::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.home', [
            'heroSlides' => $heroSlides,
            'leaderMessage' => $leaderMessage,
            'latestNews' => $latestNews,
            'announcements' => $announcements,
            'upcomingAgendas' => $upcomingAgendas,
            'vision' => $vision,
            'missions' => $missions,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
            'testimonials' => $testimonials,
        ]);
    }
}
