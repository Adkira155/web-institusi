<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title',
    'slug',
    'excerpt',
    'content',
    'cover_image',
    'status',
    'published_at',
    'user_id',
])]
class News extends Model
{
    /**
     * Nama tabel yang digunakan model.
     *
     * @var string
     */
    protected $table = 'news';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke penulis berita.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * URL gambar sampul berita dengan cadangan placeholder.
     */
    public function coverImageUrl(): string
    {
        if (blank($this->cover_image)) {
            return asset('images/placeholder/news-1.svg');
        }

        if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
            return $this->cover_image;
        }

        if (str_starts_with($this->cover_image, 'images/') || str_starts_with($this->cover_image, 'storage/')) {
            return asset($this->cover_image);
        }

        return Storage::disk(config('filesystems.default'))->url($this->cover_image);
    }
}
