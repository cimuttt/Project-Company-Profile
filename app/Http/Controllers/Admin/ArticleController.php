<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    use HandlesImageUpload;

    /** READ: daftar berita + pencarian + filter status */
    public function index(Request $request)
    {
        $articles = Article::query()
            ->when($request->filled('q'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->q.'%')
                    ->orWhere('category', 'like', '%'.$request->q.'%');
            }))
            ->when($request->status === 'published', fn ($q) => $q->where('is_published', true))
            ->when($request->status === 'draft', fn ($q) => $q->where('is_published', false))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    /** CREATE: form tambah */
    public function create()
    {
        return view('admin.articles.create', [
            'article' => new Article(['is_published' => true, 'published_at' => now()]),
            'categories' => Article::CATEGORIES,
        ]);
    }

    /** CREATE: simpan data baru */
    public function store(Request $request)
    {
        $data = $this->validated($request, imageRequired: true);
        $data['image'] = $this->uploadImage($request->file('image'), 'articles');

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    /** UPDATE: form ubah */
    public function edit(Article $article)
    {
        return view('admin.articles.edit', [
            'article' => $article,
            'categories' => Article::CATEGORIES,
        ]);
    }

    /** UPDATE: simpan perubahan */
    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request, imageRequired: false);

        if ($request->hasFile('image')) {
            $this->deleteImage($article->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'articles');
        } else {
            unset($data['image']);
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil diperbarui.');
    }

    /** DELETE: hapus data beserta gambarnya */
    public function destroy(Article $article)
    {
        $this->deleteImage($article->image);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil dihapus.');
    }

    /** Validasi form (dipakai store & update) */
    private function validated(Request $request, bool $imageRequired): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'category' => ['required', Rule::in(Article::CATEGORIES)],
            'excerpt' => ['required', 'string', 'max:300'],
            'content' => ['required', 'string', 'min:20'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
