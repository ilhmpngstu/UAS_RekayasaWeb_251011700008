<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Outlet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OutletController extends Controller
{
    use HandlesImageUpload;

    /**
     * Display a listing of outlets.
     */
    public function index(): View
    {
        $outlets = Outlet::latest()->paginate(10);

        return view('admin.outlets.index', compact('outlets'));
    }

    /**
     * Show the form for creating a new outlet.
     */
    public function create(): View
    {
        return view('admin.outlets.create');
    }

    /**
     * Store a newly created outlet in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOutlet($request, isCreate: true);
        $validated['slug'] = $this->generateUniqueSlug(Outlet::class, $validated['name']);
        $validated['image'] = $this->resolveUploadedImage($request, 'outlets');

        Outlet::create($validated);

        return redirect()
            ->route('admin.outlets.index')
            ->with('success', 'Data outlet berhasil ditambahkan.');
    }

    /**
     * Display the specified outlet.
     */
    public function show(Outlet $outlet): View
    {
        return view('admin.outlets.edit', compact('outlet'));
    }

    /**
     * Show the form for editing the specified outlet.
     */
    public function edit(Outlet $outlet): View
    {
        return view('admin.outlets.edit', compact('outlet'));
    }

    /**
     * Update the specified outlet in storage.
     */
    public function update(Request $request, Outlet $outlet): RedirectResponse
    {
        $validated = $this->validateOutlet($request, isCreate: false);
        $validated['slug'] = $this->generateUniqueSlug(Outlet::class, $validated['name'], $outlet->id);
        $validated['image'] = $this->resolveUploadedImage($request, 'outlets', $outlet->image);

        $outlet->update($validated);

        return redirect()
            ->route('admin.outlets.index')
            ->with('success', 'Data outlet berhasil diperbarui.');
    }

    /**
     * Remove the specified outlet from storage.
     */
    public function destroy(Outlet $outlet): RedirectResponse
    {
        $this->deleteLocalImage($outlet->image);
        $outlet->delete();

        return redirect()
            ->route('admin.outlets.index')
            ->with('success', 'Data outlet berhasil dihapus.');
    }

    /**
     * Validate outlet request data.
     *
     * @return array<string, mixed>
     */
    private function validateOutlet(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'capacity' => ['required', 'string', 'max:100'],
            'rsvp' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'image' => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama outlet wajib diisi.',
            'brand.required' => 'Nama brand wajib diisi.',
            'city.required' => 'Kota/wilayah wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'capacity.required' => 'Kapasitas wajib diisi.',
            'rsvp.required' => 'Nomor RSVP wajib diisi.',
            'description.required' => 'Deskripsi outlet wajib diisi.',
            'image.required' => 'Foto outlet wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
