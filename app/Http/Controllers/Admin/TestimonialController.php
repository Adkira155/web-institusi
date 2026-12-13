<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTestimonialRequest;
use App\Http\Requests\Admin\UpdateTestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Testimonial::class);

        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['0', '1'], true)) {
            $status = '';
        }

        $testimonials = Testimonial::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->whereLike('name', "%{$search}%")
                    ->orWhereLike('origin', "%{$search}%");
            })
            ->when($status !== '', function (Builder $query) use ($status): void {
                $query->where('is_active', (bool) $status);
            })
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Testimonial::class);

        return view('admin.testimonials.create');
    }

    public function store(StoreTestimonialRequest $request): RedirectResponse
    {
        $this->authorize('create', Testimonial::class);

        $data = $request->validated();

        $payload = [
            'name' => $data['name'],
            'origin' => $data['origin'],
            'content' => $data['content'],
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ];

        if ($request->hasFile('photo')) {
            try {
                $payload['photo'] = $request->file('photo')->store(
                    'testimonials',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah foto. Silakan coba lagi.');
            }
        }

        Testimonial::query()->create($payload);

        return redirect()
            ->route('admin.testimoni.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimoni): View
    {
        $this->authorize('update', $testimoni);

        return view('admin.testimonials.edit', [
            'testimonial' => $testimoni,
        ]);
    }

    public function update(UpdateTestimonialRequest $request, Testimonial $testimoni): RedirectResponse
    {
        $this->authorize('update', $testimoni);

        $data = $request->validated();
        $oldPhoto = $testimoni->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            try {
                $newPhoto = $request->file('photo')->store(
                    'testimonials',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah foto. Silakan coba lagi.');
            }
        }

        $testimoni->fill([
            'name' => $data['name'],
            'origin' => $data['origin'],
            'content' => $data['content'],
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ]);

        if ($newPhoto !== null) {
            $testimoni->photo = $newPhoto;
        }

        $testimoni->save();

        if ($newPhoto !== null) {
            $this->deletePhoto($oldPhoto);
        }

        return redirect()
            ->route('admin.testimoni.index')
            ->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimoni): RedirectResponse
    {
        $this->authorize('delete', $testimoni);

        $photo = $testimoni->photo;
        $testimoni->delete();

        $this->deletePhoto($photo);

        return redirect()
            ->route('admin.testimoni.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }

    public function toggleActive(Request $request, Testimonial $testimoni): RedirectResponse
    {
        $this->authorize('update', $testimoni);

        $testimoni->is_active = ! $testimoni->is_active;
        $testimoni->save();

        $status = $testimoni->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.testimoni.index')
            ->with('success', "Testimoni berhasil {$status}.");
    }

    public function updateOrder(Request $request, Testimonial $testimoni): RedirectResponse
    {
        $this->authorize('update', $testimoni);

        $request->validate([
            'sort_order' => ['required', 'integer', 'min:0'],
        ], [
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
        ]);

        $testimoni->sort_order = $request->input('sort_order');
        $testimoni->save();

        return redirect()
            ->route('admin.testimoni.index')
            ->with('success', 'Urutan testimoni berhasil diperbarui.');
    }

    private function deletePhoto(?string $path): void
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
