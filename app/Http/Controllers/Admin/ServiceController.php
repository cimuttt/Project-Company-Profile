<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    use HandlesImageUpload;

    /** READ: daftar layanan + pencarian + filter sektor */
    public function index(Request $request)
    {
        $services = Service::query()
            ->when($request->filled('q'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('location', 'like', '%'.$request->q.'%');
            }))
            ->when($request->filled('sector'), fn ($q) => $q->where('sector', $request->sector))
            ->orderBy('sector')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', [
            'services' => $services,
            'sectors' => Service::SECTORS,
        ]);
    }

    public function create()
    {
        return view('admin.services.create', [
            'service' => new Service(),
            'sectors' => Service::SECTORS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, imageRequired: true);
        $data['image'] = $this->uploadImage($request->file('image'), 'services');

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', [
            'service' => $service,
            'sectors' => Service::SECTORS,
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request, imageRequired: false, ignoreId: $service->id);

        if ($request->hasFile('image')) {
            $this->deleteImage($service->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'services');
        } else {
            unset($data['image']);
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $this->deleteImage($service->image);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    private function validated(Request $request, bool $imageRequired, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255', Rule::unique('services', 'name')->ignore($ignoreId)],
            'sector' => ['required', Rule::in(Service::SECTORS)],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'location' => ['required', 'string', 'max:255'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
