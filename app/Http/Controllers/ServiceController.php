<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Menu "Layanan": menampilkan seluruh data services,
     * bisa difilter berdasarkan sektor (?sector=PUNDI Energy).
     */
    public function index(Request $request)
    {
        $sectors = Service::query()->distinct()->orderBy('sector')->pluck('sector');

        $services = Service::query()
            ->when($request->filled('sector'), fn ($q) => $q->where('sector', $request->sector))
            ->orderBy('sector')
            ->orderBy('name')
            ->get();

        return view('services.index', [
            'services' => $services,
            'sectors' => $sectors,
            'activeSector' => $request->sector,
        ]);
    }

    /**
     * Halaman detail satu layanan.
     */
    public function show(Service $service)
    {
        $related = Service::where('sector', $service->sector)
            ->whereKeyNot($service->id)
            ->take(3)
            ->get();

        return view('services.show', compact('service', 'related'));
    }
}
