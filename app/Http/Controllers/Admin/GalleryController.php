<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $galleries = Gallery::query()
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->q.'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('taken_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.galleries.index', [
            'galleries' => $galleries,
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function create()
    {
        return view('admin.galleries.create', [
            'gallery' => new Gallery(['taken_at' => now()]),
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, imageRequired: true);
        $data['image'] = $this->uploadImage($request->file('image'), 'galleries');

        Gallery::create($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', [
            'gallery' => $gallery,
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $this->validated($request, imageRequired: false);

        if ($request->hasFile('image')) {
            $this->deleteImage($gallery->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'galleries');
        } else {
            unset($data['image']);
        }

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->deleteImage($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'category' => ['required', Rule::in(Gallery::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'taken_at' => ['nullable', 'date', 'before_or_equal:today'],
        ]);
    }
}
