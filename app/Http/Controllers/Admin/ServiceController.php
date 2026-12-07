<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use HandlesImageUpload;

    /**
     * Display a listing of products and services.
     */
    public function index(): View
    {
        $services = Service::latest()->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new product/service.
     */
    public function create(): View
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created product/service in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request);
        $validated['slug'] = $this->generateUniqueSlug(Service::class, $validated['name']);
        $validated['image'] = $this->resolveUploadedImage($request, 'services');
        $validated['is_featured'] = $request->boolean('is_featured');

        Service::create($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Produk/layanan berhasil ditambahkan.');
    }

    /**
     * Display the specified product/service.
     */
    public function show(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Show the form for editing the specified product/service.
     */
    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified product/service in storage.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateService($request);
        $validated['slug'] = $this->generateUniqueSlug(Service::class, $validated['name'], $service->id);
        $validated['image'] = $this->resolveUploadedImage($request, 'services', $service->image);
        $validated['is_featured'] = $request->boolean('is_featured');

        $service->update($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Produk/layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified product/service from storage.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $this->deleteLocalImage($service->image);
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Produk/layanan berhasil dihapus.');
    }

    /**
     * Validate product/service request data.
     *
     * @return array<string, mixed>
     */
    private function validateService(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama produk/layanan wajib diisi.',
            'category.required' => 'Kategori wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
