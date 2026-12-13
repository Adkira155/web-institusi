<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use App\Models\Facility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Facility::class);

        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['0', '1'], true)) {
            $status = '';
        }

        $facilities = Facility::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->whereLike('name', "%{$search}%");
            })
            ->when($status !== '', function (Builder $query) use ($status): void {
                $query->where('is_active', (bool) $status);
            })
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Facility::class);

        return view('admin.facilities.create');
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $this->authorize('create', Facility::class);

        $data = $request->validated();

        $payload = [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ];

        if ($request->hasFile('image')) {
            try {
                $payload['image'] = $request->file('image')->store(
                    'facilities',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar fasilitas. Silakan coba lagi.');
            }
        }

        Facility::query()->create($payload);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $fasilita): View
    {
        $this->authorize('update', $fasilita);

        return view('admin.facilities.edit', [
            'facility' => $fasilita,
        ]);
    }

    public function update(UpdateFacilityRequest $request, Facility $fasilita): RedirectResponse
    {
        $this->authorize('update', $fasilita);

        $data = $request->validated();
        $oldImage = $fasilita->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            try {
                $newImage = $request->file('image')->store(
                    'facilities',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar fasilitas. Silakan coba lagi.');
            }
        }

        $fasilita->fill([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ]);

        if ($newImage !== null) {
            $fasilita->image = $newImage;
        }

        $fasilita->save();

        if ($newImage !== null) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $fasilita): RedirectResponse
    {
        $this->authorize('delete', $fasilita);

        $image = $fasilita->image;
        $fasilita->delete();

        $this->deleteImage($image);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

    public function toggleActive(Request $request, Facility $fasilita): RedirectResponse
    {
        $this->authorize('update', $fasilita);

        $fasilita->is_active = ! $fasilita->is_active;
        $fasilita->save();

        $status = $fasilita->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', "Fasilitas berhasil {$status}.");
    }

    public function updateOrder(Request $request, Facility $fasilita): RedirectResponse
    {
        $this->authorize('update', $fasilita);

        $request->validate([
            'sort_order' => ['required', 'integer', 'min:0'],
        ], [
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
        ]);

        $fasilita->sort_order = $request->input('sort_order');
        $fasilita->save();

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Urutan fasilitas berhasil diperbarui.');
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
