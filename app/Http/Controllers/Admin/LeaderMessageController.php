<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLeaderMessageRequest;
use App\Models\LeaderMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class LeaderMessageController extends Controller
{
    public function edit(): View
    {
        $this->authorize('viewAny', LeaderMessage::class);

        $leaderMessage = LeaderMessage::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if (! $leaderMessage) {
            $leaderMessage = LeaderMessage::query()->orderBy('id')->first();
        }

        return view('admin.leader-messages.edit', [
            'leaderMessage' => $leaderMessage,
        ]);
    }

    public function update(UpdateLeaderMessageRequest $request): RedirectResponse
    {
        $leaderMessage = LeaderMessage::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if (! $leaderMessage) {
            $leaderMessage = LeaderMessage::query()->orderBy('id')->first();
        }

        if (! $leaderMessage) {
            return redirect()
                ->route('admin.sambutan.edit')
                ->with('error', 'Data sambutan pimpinan tidak ditemukan.');
        }

        $this->authorize('update', $leaderMessage);

        $data = $request->validated();
        $oldPhoto = $leaderMessage->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            try {
                $newPhoto = $request->file('photo')->store(
                    'leader-messages',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah foto pimpinan. Silakan coba lagi.');
            }
        }

        $leaderMessage->fill([
            'name' => $data['name'],
            'position' => $data['position'],
            'content' => $data['content'],
            'is_active' => true,
        ]);

        if ($newPhoto !== null) {
            $leaderMessage->photo = $newPhoto;
        }

        $leaderMessage->save();

        LeaderMessage::query()
            ->where('id', '!=', $leaderMessage->getKey())
            ->update(['is_active' => false]);

        if ($newPhoto !== null) {
            $this->deleteImage($oldPhoto);
        }

        return redirect()
            ->route('admin.sambutan.edit')
            ->with('success', 'Sambutan pimpinan berhasil diperbarui.');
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
