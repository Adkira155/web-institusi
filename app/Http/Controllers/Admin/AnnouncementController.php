<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Announcement::class);

        $user = $request->user();
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['draft', 'published'], true)) {
            $status = '';
        }

        $announcements = Announcement::query()
            ->with('user')
            ->when(! $user->can('pengumuman.terbitkan'), function (Builder $query) use ($user): void {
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

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Announcement::class);

        return view('admin.announcements.create');
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $this->authorize('create', Announcement::class);

        $data = $request->validated();
        $canPublish = $request->user()->can('pengumuman.terbitkan');
        $status = $canPublish ? $data['status'] : 'draft';

        $payload = [
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'content' => $data['content'],
            'status' => $status,
            'published_at' => $canPublish
                ? $this->resolvePublishedAt($status, $data['published_at'] ?? null)
                : null,
            'expires_at' => $canPublish && filled($data['expires_at'] ?? null)
                ? Carbon::parse($data['expires_at'])
                : null,
            'user_id' => $request->user()->getKey(),
        ];

        if ($request->hasFile('attachment')) {
            try {
                $payload['attachment'] = $request->file('attachment')->store(
                    'announcements',
                    config('filesystems.default')
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah lampiran. Silakan coba lagi.');
            }
        }

        Announcement::query()->create($payload);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        $this->authorize('update', $announcement);

        return view('admin.announcements.edit', [
            'announcement' => $announcement->load('user'),
        ]);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $this->authorize('update', $announcement);

        $data = $request->validated();
        $canPublish = $request->user()->can('pengumuman.terbitkan');
        $status = $canPublish ? $data['status'] : 'draft';
        $oldAttachment = $announcement->attachment;
        $newAttachment = null;

        if ($request->hasFile('attachment')) {
            try {
                $newAttachment = $request->file('attachment')->store(
                    'announcements',
                    config('filesystems.default')
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah lampiran. Silakan coba lagi.');
            }
        }

        $announcement->fill([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $announcement),
            'content' => $data['content'],
            'status' => $status,
            'published_at' => $canPublish
                ? $this->resolvePublishedAt($status, $data['published_at'] ?? null)
                : null,
            'expires_at' => $canPublish && filled($data['expires_at'] ?? null)
                ? Carbon::parse($data['expires_at'])
                : null,
        ]);

        if ($newAttachment !== null) {
            $announcement->attachment = $newAttachment;
        }

        $announcement->save();

        if ($newAttachment !== null) {
            $this->deleteAttachment($oldAttachment);
        }

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->authorize('delete', $announcement);

        $attachment = $announcement->attachment;
        $announcement->delete();

        $this->deleteAttachment($attachment);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?Announcement $ignore = null): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'pengumuman';
        }

        $slug = $base;
        $suffix = 2;

        while (
            Announcement::query()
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

    private function deleteAttachment(?string $path): void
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
