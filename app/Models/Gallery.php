<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    public const CATEGORIES = ['Proyek', 'Kegiatan', 'Fasilitas', 'Penghargaan'];

    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
        'taken_at',
    ];

    protected $casts = [
        'taken_at' => 'date',
    ];
}
