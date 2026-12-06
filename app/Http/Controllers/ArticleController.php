<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

/**
 * Menu "Berita" di website publik (hanya berita berstatus terbit).
 */
class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::published()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('articles.index', [
            'articles' => $articles,
            'categories' => Article::published()->distinct()->orderBy('category')->pluck('category'),
            'activeCategory' => $request->category,
        ]);
    }

    public function show(Article $article)
    {
        abort_unless(Article::published()->whereKey($article->id)->exists(), 404);

        $latest = Article::published()->whereKeyNot($article->id)->latest('published_at')->take(3)->get();

        return view('articles.show', compact('article', 'latest'));
    }
}
