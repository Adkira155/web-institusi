<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title',
    'slug',
    'content',
    'attachment',
    'published_at',
    'expires_at',
    'status',
    'user_id',
])]
class Announcement extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke penulis pengumuman.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * URL berkas lampiran pengumuman.
     */
    public function attachmentUrl(): ?string
    {
        if (blank($this->attachment)) {
            return null;
        }

        if (str_starts_with($this->attachment, 'http://') || str_starts_with($this->attachment, 'https://')) {
            return $this->attachment;
        }

        if (str_starts_with($this->attachment, 'images/') || str_starts_with($this->attachment, 'storage/')) {
            return asset($this->attachment);
        }

        return Storage::disk(config('filesystems.default'))->url($this->attachment);
    }
}
