<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi halaman admin: hanya bisa diakses jika session "admin_id" ada
 * dan user-nya masih terdaftar di database.
 */
class AdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_id');
        $admin = $adminId ? User::find($adminId) : null;

        if (! $admin) {
            $request->session()->forget(['admin_id', 'admin_name']);

            // Simpan URL yang dituju agar setelah login diarahkan kembali ke sana.
            if ($request->isMethod('get')) {
                $request->session()->put('url.intended', $request->fullUrl());
            }

            return redirect()->route('admin.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Data admin yang sedang login bisa dipakai di semua view admin.
        View::share('currentAdmin', $admin);

        $response = $next($request);

        // Supaya setelah logout, tombol "Back" di browser tidak menampilkan halaman admin dari cache.
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
