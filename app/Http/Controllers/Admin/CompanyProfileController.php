<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    use HandlesImageUpload;

    /**
     * Display a listing of company profiles.
     */
    public function index(): View
    {
        $profiles = CompanyProfile::latest('is_active')->latest()->get();

        return view('admin.company-profiles.index', compact('profiles'));
    }

    /**
     * Show the form for creating a new company profile.
     */
    public function create(): View
    {
        return view('admin.company-profiles.create');
    }

    /**
     * Store a newly created company profile in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProfile($request);
        $validated['image'] = $this->resolveUploadedImage($request, 'company-profiles');
        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['is_active']) {
            CompanyProfile::query()->update(['is_active' => false]);
        }

        CompanyProfile::create($validated);

        return redirect()
            ->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    /**
     * Display the specified company profile.
     */
    public function show(CompanyProfile $companyProfile): View
    {
        return view('admin.company-profiles.edit', compact('companyProfile'));
    }

    /**
     * Show the form for editing the specified company profile.
     */
    public function edit(CompanyProfile $companyProfile): View
    {
        return view('admin.company-profiles.edit', compact('companyProfile'));
    }

    /**
     * Update the specified company profile in storage.
     */
    public function update(Request $request, CompanyProfile $companyProfile): RedirectResponse
    {
        $validated = $this->validateProfile($request);
        $validated['image'] = $this->resolveUploadedImage($request, 'company-profiles', $companyProfile->image);
        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['is_active']) {
            CompanyProfile::where('id', '!=', $companyProfile->id)->update(['is_active' => false]);
        }

        $companyProfile->update($validated);

        return redirect()
            ->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    /**
     * Remove the specified company profile from storage.
     */
    public function destroy(CompanyProfile $companyProfile): RedirectResponse
    {
        $this->deleteLocalImage($companyProfile->image);
        $companyProfile->delete();

        return redirect()
            ->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    /**
     * Validate incoming company profile fields.
     *
     * @return array<string, mixed>
     */
    private function validateProfile(Request $request): array
    {
        return $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'founded_year' => ['nullable', 'string', 'max:10'],
            'founder_name' => ['required', 'string', 'max:255'],
            'founder_title' => ['required', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string'],
            'about_description' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
