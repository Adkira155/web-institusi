<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreVisionMissionRequest;
use App\Http\Requests\Admin\UpdateVisionMissionRequest;
use App\Models\VisionMission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisionMissionController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', VisionMission::class);

        $type = (string) $request->query('type', '');

        if (! in_array($type, ['visi', 'misi', 'tujuan'], true)) {
            $type = '';
        }

        $visionMissions = VisionMission::query()
            ->when($type !== '', function (Builder $query) use ($type): void {
                $query->where('type', $type);
            })
            ->orderBy('type', 'asc')
            ->orderBy('sort_order', 'asc')
            ->orderByDesc('id')
            ->get();

        return view('admin.vision-missions.index', [
            'visionMissions' => $visionMissions,
            'type' => $type,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', VisionMission::class);

        return view('admin.vision-missions.create');
    }

    public function store(StoreVisionMissionRequest $request): RedirectResponse
    {
        $this->authorize('create', VisionMission::class);

        $data = $request->validated();

        VisionMission::query()->create([
            'type' => $data['type'],
            'content' => $data['content'],
            'sort_order' => $data['sort_order'],
        ]);

        $typeName = $this->getTypeName($data['type']);

        return redirect()
            ->route('admin.visimisi.index')
            ->with('success', "{$typeName} berhasil ditambahkan.");
    }

    public function edit(VisionMission $visionMission): View
    {
        $this->authorize('update', $visionMission);

        return view('admin.vision-missions.edit', [
            'visionMission' => $visionMission,
        ]);
    }

    public function update(UpdateVisionMissionRequest $request, VisionMission $visionMission): RedirectResponse
    {
        $this->authorize('update', $visionMission);

        $data = $request->validated();

        $visionMission->update([
            'type' => $data['type'],
            'content' => $data['content'],
            'sort_order' => $data['sort_order'],
        ]);

        $typeName = $this->getTypeName($data['type']);

        return redirect()
            ->route('admin.visimisi.index')
            ->with('success', "{$typeName} berhasil diperbarui.");
    }

    public function destroy(VisionMission $visionMission): RedirectResponse
    {
        $this->authorize('delete', $visionMission);

        $typeName = $this->getTypeName($visionMission->type);

        $visionMission->delete();

        return redirect()
            ->route('admin.visimisi.index')
            ->with('success', "{$typeName} berhasil dihapus.");
    }

    public function updateOrder(Request $request, VisionMission $visionMission): RedirectResponse
    {
        $this->authorize('update', $visionMission);

        $request->validate([
            'sort_order' => ['required', 'integer', 'min:0'],
        ], [
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
        ]);

        $visionMission->sort_order = $request->input('sort_order');
        $visionMission->save();

        return redirect()
            ->route('admin.visimisi.index')
            ->with('success', 'Urutan berhasil diperbarui.');
    }

    private function getTypeName(string $type): string
    {
        return match ($type) {
            'visi' => 'Visi',
            'misi' => 'Misi',
            'tujuan' => 'Tujuan',
            default => 'Item',
        };
    }
}
