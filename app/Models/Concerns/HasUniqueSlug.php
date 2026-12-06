<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Membuat slug otomatis dari kolom judul/nama setiap kali data disimpan.
 * Jika slug sudah dipakai data lain, ditambah angka: judul-2, judul-3, dst.
 *
 * Model yang memakai trait ini wajib mendefinisikan:
 *   protected string $slugSource = 'title'; // kolom sumber slug
 */
trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->slugSource;

            if (blank($model->slug) || $model->isDirty($source)) {
                $model->slug = $model->makeUniqueSlug($model->{$source});
            }
        });
    }

    protected function makeUniqueSlug(string $value): string
    {
        $base = Str::slug($value) ?: 'item';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->whereKeyNot($this->getKey())->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
