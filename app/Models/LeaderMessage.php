<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name',
    'position',
    'photo',
    'content',
    'is_active',
])]
class LeaderMessage extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * URL foto pimpinan dengan cadangan placeholder.
     */
    public function photoUrl(): string
    {
        if (blank($this->photo)) {
            return asset('images/placeholder/leader.svg');
        }

        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
            return $this->photo;
        }

        // Jika path storage, gunakan Storage::url()
        if (! str_starts_with($this->photo, 'images/')) {
            return Storage::disk('public')->url($this->photo);
        }

        return asset($this->photo);
    }
}
