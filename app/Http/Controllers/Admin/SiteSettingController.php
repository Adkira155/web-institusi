<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        $this->authorize('viewAny', SiteSetting::class);

        $siteSetting = SiteSetting::query()->first();

        return view('admin.site-settings.edit', [
            'siteSetting' => $siteSetting,
        ]);
    }

    public function update(UpdateSiteSettingRequest $request): RedirectResponse
    {
        $siteSetting = SiteSetting::query()->first();

        if (! $siteSetting) {
            return redirect()
                ->route('admin.pengaturan.edit')
                ->with('error', 'Data pengaturan situs tidak ditemukan.');
        }

        $this->authorize('update', $siteSetting);

        $data = $request->validated();
        $oldLogo = $siteSetting->logo;
        $newLogo = null;

        if ($request->hasFile('logo')) {
            try {
                $newLogo = $request->file('logo')->store(
                    'site-settings',
                    'public'
                );
            } catch (Throwable $exception) {
                return back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah logo. Silakan coba lagi.');
            }
        }

        $siteSetting->fill([
            'institution_name' => $data['institution_name'],
            'abbreviation' => $data['abbreviation'] ?? null,
            'tagline' => $data['tagline'] ?? null,
            'address' => $data['address'] ?? null,
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'service_hours' => $data['service_hours'] ?? null,
            'facebook' => $data['facebook'] ?? null,
            'instagram' => $data['instagram'] ?? null,
            'youtube' => $data['youtube'] ?? null,
            'footer_text' => $data['footer_text'] ?? null,
            'primary_color' => $data['primary_color'] ?? null,
            'accent_color' => $data['accent_color'] ?? null,
        ]);

        if ($newLogo !== null) {
            $siteSetting->logo = $newLogo;
        }

        $siteSetting->save();

        if ($newLogo !== null) {
            $this->deleteImage($oldLogo);
        }

        return redirect()
            ->route('admin.pengaturan.edit')
            ->with('success', 'Pengaturan situs berhasil diperbarui.');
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
