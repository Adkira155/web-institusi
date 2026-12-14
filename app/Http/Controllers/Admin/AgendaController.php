<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAgendaRequest;
use App\Http\Requests\Admin\UpdateAgendaRequest;
use App\Models\Agenda;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Agenda::class);

        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['0', '1'], true)) {
            $status = '';
        }

        $agendas = Agenda::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->whereLike('title', "%{$search}%")
                    ->orWhereLike('location', "%{$search}%");
            })
            ->when($status !== '', function (Builder $query) use ($status): void {
                $query->where('is_active', (bool) $status);
            })
            ->orderBy('event_date')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.agenda.index', [
            'agendas' => $agendas,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Agenda::class);

        return view('admin.agenda.create');
    }

    public function store(StoreAgendaRequest $request): RedirectResponse
    {
        $this->authorize('create', Agenda::class);

        $data = $request->validated();

        $payload = [
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'description' => $data['description'],
            'event_date' => $data['event_date'],
            'end_date' => $data['end_date'] ?? null,
            'location' => $data['location'],
            'is_active' => $data['is_active'],
        ];

        if ($request->hasFile('image')) {
            try {
                $payload['image'] = $request->file('image')->store(
                    'agenda',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar agenda. Silakan coba lagi.');
            }
        }

        Agenda::query()->create($payload);

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda): View
    {
        $this->authorize('update', $agenda);

        return view('admin.agenda.edit', [
            'agenda' => $agenda,
        ]);
    }

    public function update(UpdateAgendaRequest $request, Agenda $agenda): RedirectResponse
    {
        $this->authorize('update', $agenda);

        $data = $request->validated();
        $oldImage = $agenda->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            try {
                $newImage = $request->file('image')->store(
                    'agenda',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar agenda. Silakan coba lagi.');
            }
        }

        $agenda->fill([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $agenda),
            'description' => $data['description'],
            'event_date' => $data['event_date'],
            'end_date' => $data['end_date'] ?? null,
            'location' => $data['location'],
            'is_active' => $data['is_active'],
        ]);

        if ($newImage !== null) {
            $agenda->image = $newImage;
        }

        $agenda->save();

        if ($newImage !== null) {
            $this->deleteImage($oldImage);
        }

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        $this->authorize('delete', $agenda);

        $image = $agenda->image;
        $agenda->delete();

        $this->deleteImage($image);

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }

    public function toggleActive(Request $request, Agenda $agenda): RedirectResponse
    {
        $this->authorize('update', $agenda);

        $agenda->is_active = ! $agenda->is_active;
        $agenda->save();

        $status = $agenda->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.agenda.index')
            ->with('success', "Agenda berhasil {$status}.");
    }

    private function uniqueSlug(string $title, ?Agenda $ignore = null): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'agenda';
        }

        $slug = $base;
        $suffix = 2;

        while (
            Agenda::query()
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
