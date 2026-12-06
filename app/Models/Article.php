<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasUniqueSlug;

    protected string $slugSource = 'title';

    public const CATEGORIES = ['Berita', 'Kegiatan', 'CSR', 'Teknologi', 'Pengumuman'];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'image',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'date',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Hanya berita yang sudah terbit (untuk halaman publik). */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhereDate('published_at', '<=', now()));
    }
}
