<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudyProgramRequest;
use App\Http\Requests\Admin\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', StudyProgram::class);

        $search = trim((string) $request->query('q', ''));
        $level = (string) $request->query('level', '');
        $status = (string) $request->query('status', '');

        if (! in_array($level, ['D3', 'D4', 'S1', 'S2', 'S3'], true)) {
            $level = '';
        }

        if (! in_array($status, ['0', '1'], true)) {
            $status = '';
        }

        $studyPrograms = StudyProgram::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->whereLike('name', "%{$search}%");
            })
            ->when($level !== '', function (Builder $query) use ($level): void {
                $query->where('level', $level);
            })
            ->when($status !== '', function (Builder $query) use ($status): void {
                $query->where('is_active', (bool) $status);
            })
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'studyPrograms' => $studyPrograms,
            'search' => $search,
            'level' => $level,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return view('admin.study-programs.create');
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        $this->authorize('create', StudyProgram::class);

        $data = $request->validated();

        $payload = [
            'name' => $data['name'],
            'level' => $data['level'],
            'slug' => $this->generateUniqueSlug($data['name'], $data['level']),
            'description' => $data['description'],
            'accreditation' => $data['accreditation'] ?? null,
            'head_of_program' => $data['head_of_program'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ];

        if ($request->hasFile('image')) {
            try {
                $payload['image'] = $request->file('image')->store(
                    'study-programs',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar program studi. Silakan coba lagi.');
            }
        }

        StudyProgram::query()->create($payload);

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        $this->authorize('update', $studyProgram);

        return view('admin.study-programs.edit', [
            'studyProgram' => $studyProgram,
        ]);
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('update', $studyProgram);

        $data = $request->validated();
        $oldImage = $studyProgram->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            try {
                $newImage = $request->file('image')->store(
                    'study-programs',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar program studi. Silakan coba lagi.');
            }
        }

        $studyProgram->fill([
            'name' => $data['name'],
            'level' => $data['level'],
            'slug' => $this->generateUniqueSlug($data['name'], $data['level'], $studyProgram),
            'description' => $data['description'],
            'accreditation' => $data['accreditation'] ?? null,
            'head_of_program' => $data['head_of_program'] ?? null,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ]);

        if ($newImage !== null) {
            $studyProgram->image = $newImage;
        }

        $studyProgram->save();

        if ($newImage !== null) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('delete', $studyProgram);

        $image = $studyProgram->image;
        $studyProgram->delete();

        $this->deleteImage($image);

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    public function toggleActive(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('update', $studyProgram);

        $studyProgram->is_active = ! $studyProgram->is_active;
        $studyProgram->save();

        $status = $studyProgram->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', "Program studi berhasil {$status}.");
    }

    public function updateOrder(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('update', $studyProgram);

        $request->validate([
            'sort_order' => ['required', 'integer', 'min:0'],
        ], [
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
        ]);

        $studyProgram->sort_order = $request->input('sort_order');
        $studyProgram->save();

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Urutan program studi berhasil diperbarui.');
    }

    private function generateUniqueSlug(string $name, string $level, ?StudyProgram $ignore = null): string
    {
        $baseSlug = Str::slug($name) . '-' . strtolower($level);
        $slug = $baseSlug;
        $suffix = 2;

        while (
            StudyProgram::query()
                ->where('slug', $slug)
                ->when($ignore !== null, function (Builder $query) use ($ignore): void {
                    $query->whereKeyNot($ignore->getKey());
                })
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $slug;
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
