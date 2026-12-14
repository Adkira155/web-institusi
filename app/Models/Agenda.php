<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title',
    'slug',
    'description',
    'event_date',
    'end_date',
    'location',
    'image',
    'is_active',
])]
class Agenda extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Batasi query ke agenda yang aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Batasi query ke agenda yang sedang berlangsung atau akan datang.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where(function (Builder $query) use ($today): void {
            $query->whereDate('event_date', '>=', $today)
                ->orWhere(function (Builder $query) use ($today): void {
                    $query->whereNotNull('end_date')
                        ->whereDate('end_date', '>=', $today);
                });
        });
    }

    /**
     * URL gambar agenda dengan cadangan placeholder.
     */
    public function imageUrl(): string
    {
        if (blank($this->image)) {
            return asset('images/placeholder/agenda.svg');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'images/') || str_starts_with($this->image, 'storage/')) {
            return asset($this->image);
        }

        return Storage::disk('public')->url($this->image);
    }
}
