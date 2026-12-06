<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Tampilan pagination memakai Bootstrap 5
        Paginator::useBootstrapFive();

        // Nama hari/bulan dalam Bahasa Indonesia (mis. "02 Desember 2026")
        Carbon::setLocale('id');

        // Profil perusahaan aktif dikirim ke layout & halaman publik,
        // sehingga perubahan dari menu admin langsung tampil di website.
        View::composer(
            ['layouts.app', 'partials.navbar', 'partials.footer', 'pages.about', 'pages.contact'],
            fn ($view) => $view->with('companyProfile', once(fn () => CompanyProfile::active()))
        );
    }
}
