<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Tampilkan daftar berita yang sudah terbit.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $news = News::query()
            ->with('user')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->whereLike('title', "%{$search}%")
                        ->orWhereLike('excerpt', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.news.index', [
            'news' => $news,
            'search' => $search,
        ]);
    }

    /**
     * Tampilkan detail berita yang sudah terbit.
     */
    public function show(string $slug): View
    {
        $news = News::query()
            ->with('user')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        $relatedNews = News::query()
            ->with('user')
            ->whereKeyNot($news->getKey())
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('public.news.show', [
            'news' => $news,
            'relatedNews' => $relatedNews,
        ]);
    }
}
