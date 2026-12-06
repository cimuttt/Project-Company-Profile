<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasUniqueSlug;

    protected string $slugSource = 'name';

    /** Enam sektor bisnis PUNDI Group (pilihan di form admin). */
    public const SECTORS = [
        'PUNDI Technology',
        'PUNDI Energy',
        'PUNDI Talenta',
        'PUNDI Contractor',
        'PUNDI Logistic',
        'PUNDI Trading',
    ];

    protected $fillable = [
        'name',
        'slug',
        'sector',
        'short_description',
        'description',
        'location',
        'image',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    /**
     * Pakai slug di URL: /layanan/pundi-io-digital-twin
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
