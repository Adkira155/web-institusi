<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\News;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', News::class);

        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['draft', 'published'], true)) {
            $status = '';
        }

        $news = News::query()
            ->with('user')
            ->when(! $user->can('berita.terbitkan'), function (Builder $query) use ($user): void {
                $query->where('user_id', $user->getKey());
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->whereLike('title', "%{$search}%");
            })
            ->when($status !== '', function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', [
            'news' => $news,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', News::class);

        return view('admin.news.create');
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $this->authorize('create', News::class);

        $data = $request->validated();
        $canPublish = $request->user()->can('berita.terbitkan');
        $status = $canPublish ? $data['status'] : 'draft';

        $payload = [
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'status' => $status,
            'published_at' => $canPublish
                ? $this->resolvePublishedAt($status, $data['published_at'] ?? null)
                : null,
            'user_id' => $request->user()->getKey(),
        ];

        if ($request->hasFile('cover_image')) {
            try {
                $payload['cover_image'] = $request->file('cover_image')->store(
                    'news',
                    config('filesystems.default')
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar sampul. Silakan coba lagi.');
            }
        }

        News::query()->create($payload);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        $this->authorize('update', $news);

        return view('admin.news.edit', [
            'news' => $news->load('user'),
        ]);
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $this->authorize('update', $news);

        $data = $request->validated();
        $canPublish = $request->user()->can('berita.terbitkan');
        $status = $canPublish ? $data['status'] : 'draft';
        $oldCover = $news->cover_image;
        $newCover = null;

        if ($request->hasFile('cover_image')) {
            try {
                $newCover = $request->file('cover_image')->store(
                    'news',
                    config('filesystems.default')
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar sampul. Silakan coba lagi.');
            }
        }

        $news->fill([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $news),
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'status' => $status,
            'published_at' => $canPublish
                ? $this->resolvePublishedAt($status, $data['published_at'] ?? null)
                : null,
        ]);

        if ($newCover !== null) {
            $news->cover_image = $newCover;
        }

        $news->save();

        if ($newCover !== null) {
            $this->deleteCoverImage($oldCover);
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->authorize('delete', $news);

        $cover = $news->cover_image;
        $news->delete();

        $this->deleteCoverImage($cover);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?News $ignore = null): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'berita';
        }

        $slug = $base;
        $suffix = 2;

        while (
            News::query()
                ->where('slug', $slug)
                ->when($ignore !== null, function (Builder $query) use ($ignore): void {
                    $query->whereKeyNot($ignore->getKey());
                })
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    private function resolvePublishedAt(string $status, ?string $publishedAt): ?Carbon
    {
        if ($status !== 'published') {
            return null;
        }

        return filled($publishedAt) ? Carbon::parse($publishedAt) : now();
    }

    private function deleteCoverImage(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        if (
            str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, 'images/')
            || str_starts_with($path, 'storage/')
        ) {
            return;
        }

        Storage::disk(config('filesystems.default'))->delete($path);
    }
}
