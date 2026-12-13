<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name',
    'origin',
    'content',
    'photo',
    'sort_order',
    'is_active',
])]
class Testimonial extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * URL foto testimoni dengan cadangan placeholder.
     */
    public function photoUrl(): string
    {
        if (blank($this->photo)) {
            return asset('images/placeholder/testimonial.svg');
        }

        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
            return $this->photo;
        }

        // Legacy: jika path dimulai dengan images/ atau storage/
        if (str_starts_with($this->photo, 'images/') || str_starts_with($this->photo, 'storage/')) {
            return asset($this->photo);
        }

        // Path dari Storage disk
        return Storage::disk('public')->url($this->photo);
    }
}
