<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

/**
 * CRUD Profil Perusahaan.
 * Boleh menyimpan beberapa versi profil, tetapi hanya satu yang aktif
 * dan tampil di halaman "Tentang Kami" serta "Kontak".
 */
class CompanyProfileController extends Controller
{
    use HandlesImageUpload;

    public function index()
    {
        $profiles = CompanyProfile::orderByDesc('is_active')->latest('updated_at')->paginate(10);

        return view('admin.profiles.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin.profiles.create', ['profile' => new CompanyProfile()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->uploadImage($request->file('logo'), 'profiles');
        }

        $profile = CompanyProfile::create($data);

        // Profil pertama atau yang dicentang "aktif" langsung dijadikan profil aktif.
        if ($request->boolean('is_active') || CompanyProfile::count() === 1) {
            $profile->activate();
        }

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $profile)
    {
        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(Request $request, CompanyProfile $profile)
    {
        $data = $this->validated($request);

        if ($request->hasFile('logo')) {
            $this->deleteImage($profile->logo);
            $data['logo'] = $this->uploadImage($request->file('logo'), 'profiles');
        }

        $profile->update($data);

        if ($request->boolean('is_active')) {
            $profile->activate();
        }

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function activate(CompanyProfile $profile)
    {
        $profile->activate();

        return back()->with('success', 'Profil "'.$profile->company_name.'" sekarang ditampilkan di website.');
    }

    public function destroy(CompanyProfile $profile)
    {
        if ($profile->is_active && CompanyProfile::count() > 1) {
            return back()->with('error', 'Profil aktif tidak bisa dihapus. Aktifkan profil lain terlebih dahulu.');
        }

        $this->deleteImage($profile->logo);
        $profile->delete();

        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'vision' => ['required', 'string', 'min:10'],
            'mission' => ['required', 'string', 'min:10'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'email' => ['required', 'email', 'max:255'],
            'founded_year' => ['nullable', 'integer', 'min:1900', 'max:'.date('Y')],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Status aktif diatur lewat activate(), bukan diisi langsung.
        unset($data['is_active'], $data['logo']);

        return $data;
    }
}
