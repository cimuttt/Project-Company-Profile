<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * Report PDF memakai DomPDF (barryvdh/laravel-dompdf).
 * Parameter ?download=1 -> file diunduh; tanpa parameter -> dibuka di browser (bisa langsung dicetak).
 */
class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index', [
            'sectors' => Service::SECTORS,
            'articleCategories' => Article::CATEGORIES,
        ]);
    }

    /** Laporan data layanan, bisa difilter per sektor. */
    public function services(Request $request)
    {
        $request->validate([
            'sector' => ['nullable', 'in:'.implode(',', Service::SECTORS)],
        ]);

        $services = Service::query()
            ->when($request->filled('sector'), fn ($q) => $q->where('sector', $request->sector))
            ->orderBy('sector')
            ->orderBy('name')
            ->get();

        return $this->output('admin.reports.services', [
            'title' => 'Laporan Data Layanan',
            'subtitle' => $request->sector ? 'Sektor: '.$request->sector : 'Semua sektor',
            'services' => $services,
            'perSector' => $services->countBy('sector'),
        ], 'laporan-layanan', $request);
    }

    /** Laporan data berita, bisa difilter status & rentang tanggal terbit. */
    public function articles(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'in:published,draft'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $articles = Article::query()
            ->when($request->status === 'published', fn ($q) => $q->where('is_published', true))
            ->when($request->status === 'draft', fn ($q) => $q->where('is_published', false))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('published_at', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('published_at', '<=', $request->to))
            ->latest('published_at')
            ->get();

        $period = collect([
            $request->from ? 'dari '.\Carbon\Carbon::parse($request->from)->translatedFormat('d M Y') : null,
            $request->to ? 'sampai '.\Carbon\Carbon::parse($request->to)->translatedFormat('d M Y') : null,
        ])->filter()->implode(' ');

        return $this->output('admin.reports.articles', [
            'title' => 'Laporan Data Berita',
            'subtitle' => trim(match ($request->status) {
                'published' => 'Status: Terbit',
                'draft' => 'Status: Draft',
                default => 'Semua status',
            }.($period ? ' | Periode '.$period : '')),
            'articles' => $articles,
        ], 'laporan-berita', $request);
    }

    /** Laporan data galeri. */
    public function galleries(Request $request)
    {
        $galleries = Gallery::orderBy('category')->latest('taken_at')->get();

        return $this->output('admin.reports.galleries', [
            'title' => 'Laporan Data Galeri',
            'subtitle' => 'Semua kategori',
            'galleries' => $galleries,
        ], 'laporan-galeri', $request);
    }

    private function output(string $view, array $data, string $filename, Request $request)
    {
        $data['profile'] = CompanyProfile::active();
        $data['printedBy'] = $request->session()->get('admin_name');
        $data['printedAt'] = now();

        $pdf = Pdf::loadView($view, $data)->setPaper('a4', 'landscape');
        $filename .= '-'.now()->format('Ymd-His').'.pdf';

        return $request->boolean('download') ? $pdf->download($filename) : $pdf->stream($filename);
    }
}
