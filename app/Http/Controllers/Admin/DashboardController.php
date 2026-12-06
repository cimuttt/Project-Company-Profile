<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Dashboard admin: ringkasan jumlah data + menu pengelolaan.
     */
    public function __invoke()
    {
        $stats = [
            'articles' => Article::count(),
            'articles_published' => Article::where('is_published', true)->count(),
            'articles_draft' => Article::where('is_published', false)->count(),
            'services' => Service::count(),
            'services_featured' => Service::where('is_featured', true)->count(),
            'galleries' => Gallery::count(),
            'profiles' => CompanyProfile::count(),
            'admins' => User::count(),
        ];

        $servicesPerSector = Service::selectRaw('sector, COUNT(*) as total')
            ->groupBy('sector')
            ->orderBy('sector')
            ->pluck('total', 'sector');

        $latestArticles = Article::latest()->take(5)->get();
        $activeProfile = CompanyProfile::active();

        return view('admin.dashboard', compact('stats', 'servicesPerSector', 'latestArticles', 'activeProfile'));
    }
}
