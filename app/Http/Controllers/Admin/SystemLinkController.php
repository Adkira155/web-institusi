<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSystemLinkRequest;
use App\Http\Requests\Admin\UpdateSystemLinkRequest;
use App\Models\SystemLink;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SystemLinkController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SystemLink::class);

        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if (! in_array($status, ['0', '1'], true)) {
            $status = '';
        }

        $systemLinks = SystemLink::query()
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

        return view('admin.system-links.index', [
            'systemLinks' => $systemLinks,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', SystemLink::class);

        return view('admin.system-links.create');
    }

    public function store(StoreSystemLinkRequest $request): RedirectResponse
    {
        $this->authorize('create', SystemLink::class);

        $data = $request->validated();

        SystemLink::query()->create([
            'name' => $data['name'],
            'url' => $data['url'],
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ]);

        return redirect()
            ->route('admin.tautansistem.index')
            ->with('success', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SystemLink $systemLink): View
    {
        $this->authorize('update', $systemLink);

        return view('admin.system-links.edit', [
            'systemLink' => $systemLink,
        ]);
    }

    public function update(UpdateSystemLinkRequest $request, SystemLink $systemLink): RedirectResponse
    {
        $this->authorize('update', $systemLink);

        $data = $request->validated();

        $systemLink->update([
            'name' => $data['name'],
            'url' => $data['url'],
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ]);

        return redirect()
            ->route('admin.tautansistem.index')
            ->with('success', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SystemLink $systemLink): RedirectResponse
    {
        $this->authorize('delete', $systemLink);

        $systemLink->delete();

        return redirect()
            ->route('admin.tautansistem.index')
            ->with('success', 'Tautan berhasil dihapus.');
    }

    public function toggleActive(Request $request, SystemLink $systemLink): RedirectResponse
    {
        $this->authorize('update', $systemLink);

        $systemLink->is_active = ! $systemLink->is_active;
        $systemLink->save();

        $status = $systemLink->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.tautansistem.index')
            ->with('success', "Tautan berhasil {$status}.");
    }

    public function updateOrder(Request $request, SystemLink $systemLink): RedirectResponse
    {
        $this->authorize('update', $systemLink);

        $request->validate([
            'sort_order' => ['required', 'integer', 'min:0'],
        ], [
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
        ]);

        $systemLink->sort_order = $request->input('sort_order');
        $systemLink->save();

        return redirect()
            ->route('admin.tautansistem.index')
            ->with('success', 'Urutan tautan berhasil diperbarui.');
    }
}
