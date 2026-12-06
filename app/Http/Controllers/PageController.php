<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\Service;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $featured = Service::where('is_featured', true)->take(3)->get();
        $totalServices = Service::count();
        $totalSectors = Service::distinct()->count('sector');
        $latestArticles = Article::published()->latest('published_at')->take(3)->get();

        return view('pages.home', compact('featured', 'totalServices', 'totalSectors', 'latestArticles'));
    }

    public function about()
    {
        // $companyProfile dikirim otomatis ke semua view lewat AppServiceProvider
        return view('pages.about');
    }

    public function gallery(Request $request)
    {
        $galleries = Gallery::query()
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest('taken_at')
            ->paginate(12)
            ->withQueryString();

        return view('pages.gallery', [
            'galleries' => $galleries,
            'categories' => Gallery::distinct()->orderBy('category')->pluck('category'),
            'activeCategory' => $request->category,
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
