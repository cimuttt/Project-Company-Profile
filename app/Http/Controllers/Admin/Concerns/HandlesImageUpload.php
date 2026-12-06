<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Upload gambar langsung ke folder public/uploads/{folder}.
 *
 * Dipilih folder public (bukan storage/app/public) agar tidak perlu
 * menjalankan "php artisan storage:link" dan tetap jalan saat di-hosting
 * (misalnya di Wasmer). Path yang disimpan di database: "uploads/articles/xxx.jpg",
 * sehingga di view cukup ditampilkan dengan asset($model->image).
 */
trait HandlesImageUpload
{
    protected function uploadImage(UploadedFile $file, string $folder): string
    {
        $directory = public_path('uploads/'.$folder);
        File::ensureDirectoryExists($directory);

        $filename = now()->format('YmdHis').'-'.Str::random(8).'.'.$file->extension();
        $file->move($directory, $filename);

        return 'uploads/'.$folder.'/'.$filename;
    }

    /**
     * Hapus file lama. Hanya file di folder uploads/ yang dihapus, sehingga
     * gambar bawaan (public/images/...) yang dipakai data contoh tetap aman.
     */
    protected function deleteImage(?string $path): void
    {
        if ($path && Str::startsWith($path, 'uploads/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
