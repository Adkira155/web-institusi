<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'institution_name',
    'abbreviation',
    'tagline',
    'logo',
    'address',
    'phone',
    'email',
    'service_hours',
    'facebook',
    'instagram',
    'youtube',
    'footer_text',
    'primary_color',
    'accent_color',
])]
class SiteSetting extends Model
{
    /**
     * URL logo institusi dengan cadangan placeholder.
     */
    public function logoUrl(): string
    {
        if (blank($this->logo)) {
            return asset('images/placeholder/logo.svg');
        }

        if (str_starts_with($this->logo, 'http://') || str_starts_with($this->logo, 'https://')) {
            return $this->logo;
        }

        // Jika path storage, gunakan Storage::url()
        if (! str_starts_with($this->logo, 'images/')) {
            return Storage::disk('public')->url($this->logo);
        }

        return asset($this->logo);
    }
}
