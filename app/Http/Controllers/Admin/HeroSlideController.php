<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHeroSlideRequest;
use App\Http\Requests\Admin\UpdateHeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', HeroSlide::class);

        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['0', '1'], true)) {
            $status = '';
        }

        $slides = HeroSlide::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->whereLike('title', "%{$search}%");
            })
            ->when($status !== '', function (Builder $query) use ($status): void {
                $query->where('is_active', (bool) $status);
            })
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', HeroSlide::class);

        return view('admin.hero-slides.create');
    }

    public function store(StoreHeroSlideRequest $request): RedirectResponse
    {
        $this->authorize('create', HeroSlide::class);

        $data = $request->validated();

        $payload = [
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'button_text' => $data['button_text'] ?? null,
            'button_link' => $data['button_link'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ];

        if ($request->hasFile('image')) {
            try {
                $payload['image'] = $request->file('image')->store(
                    'hero-slides',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar slide. Silakan coba lagi.');
            }
        }

        HeroSlide::query()->create($payload);

        return redirect()
            ->route('admin.hero.index')
            ->with('success', 'Slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $hero): View
    {
        $this->authorize('update', $hero);

        return view('admin.hero-slides.edit', [
            'slide' => $hero,
        ]);
    }

    public function update(UpdateHeroSlideRequest $request, HeroSlide $hero): RedirectResponse
    {
        $this->authorize('update', $hero);

        $data = $request->validated();
        $oldImage = $hero->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            try {
                $newImage = $request->file('image')->store(
                    'hero-slides',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar slide. Silakan coba lagi.');
            }
        }

        $hero->fill([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'button_text' => $data['button_text'] ?? null,
            'button_link' => $data['button_link'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ]);

        if ($newImage !== null) {
            $hero->image = $newImage;
        }

        $hero->save();

        if ($newImage !== null) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('admin.hero.index')
            ->with('success', 'Slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $hero): RedirectResponse
    {
        $this->authorize('delete', $hero);

        $image = $hero->image;
        $hero->delete();

        $this->deleteImage($image);

        return redirect()
            ->route('admin.hero.index')
            ->with('success', 'Slide berhasil dihapus.');
    }

    public function toggleActive(Request $request, HeroSlide $hero): RedirectResponse
    {
        $this->authorize('update', $hero);

        $hero->is_active = ! $hero->is_active;
        $hero->save();

        $status = $hero->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.hero.index')
            ->with('success', "Slide berhasil {$status}.");
    }

    public function updateOrder(Request $request, HeroSlide $hero): RedirectResponse
    {
        $this->authorize('update', $hero);

        $request->validate([
            'sort_order' => ['required', 'integer', 'min:0'],
        ], [
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
        ]);

        $hero->sort_order = $request->input('sort_order');
        $hero->save();

        return redirect()
            ->route('admin.hero.index')
            ->with('success', 'Urutan slide berhasil diperbarui.');
    }

    private function deleteImage(?string $path): void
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

        Storage::disk('public')->delete($path);
    }
}
