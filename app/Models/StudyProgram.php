<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name',
    'level',
    'slug',
    'description',
    'accreditation',
    'head_of_program',
    'image',
    'sort_order',
    'is_active',
])]
class StudyProgram extends Model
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
     * URL gambar program studi dengan cadangan placeholder.
     */
    public function imageUrl(): string
    {
        if (blank($this->image)) {
            return asset('images/placeholder/program.svg');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        // Legacy: jika path dimulai dengan images/ atau storage/
        if (str_starts_with($this->image, 'images/') || str_starts_with($this->image, 'storage/')) {
            return asset($this->image);
        }

        // Path dari Storage disk
        return Storage::disk('public')->url($this->image);
    }
}
