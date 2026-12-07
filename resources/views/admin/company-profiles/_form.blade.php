@php
    $profile = $companyProfile ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Nama Perusahaan *</label>
        <input type="text" name="company_name" value="{{ old('company_name', $profile?->company_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('company_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Tagline *</label>
        <input type="text" name="tagline" value="{{ old('tagline', $profile?->tagline) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('tagline') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Tahun Berdiri</label>
        <input type="text" name="founded_year" value="{{ old('founded_year', $profile?->founded_year) }}" placeholder="2016" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('founded_year') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Nama Founder *</label>
        <input type="text" name="founder_name" value="{{ old('founder_name', $profile?->founder_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('founder_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Jabatan Founder *</label>
        <input type="text" name="founder_title" value="{{ old('founder_title', $profile?->founder_title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('founder_title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Email Resmi *</label>
        <input type="email" name="email" value="{{ old('email', $profile?->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Nomor Telepon *</label>
        <input type="text" name="phone" value="{{ old('phone', $profile?->phone) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Foto / Visual Perusahaan (Upload Gambar)</label>
        <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm bg-white">
        @error('image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        @if($profile?->image_url)
            <img src="{{ $profile->image_url }}" alt="Preview" class="mt-2 h-20 rounded-xl object-cover border border-stone-200">
        @endif
    </div>
</div>

<div class="space-y-5 mt-6">
    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Judul Hero Beranda *</label>
        <input type="text" name="hero_title" value="{{ old('hero_title', $profile?->hero_title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('hero_title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Subjudul Hero Beranda *</label>
        <textarea name="hero_subtitle" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('hero_subtitle', $profile?->hero_subtitle) }}</textarea>
        @error('hero_subtitle') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Deskripsi Tentang Perusahaan *</label>
        <textarea name="about_description" rows="4" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('about_description', $profile?->about_description) }}</textarea>
        @error('about_description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Visi Perusahaan *</label>
            <textarea name="vision" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('vision', $profile?->vision) }}</textarea>
            @error('vision') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Misi Perusahaan *</label>
            <textarea name="mission" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('mission', $profile?->mission) }}</textarea>
            @error('mission') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Alamat Kantor Pusat *</label>
        <textarea name="address" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('address', $profile?->address) }}</textarea>
        @error('address') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2.5 pt-2">
        <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $profile?->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-stone-300 text-[#1C2D27]">
        <label for="is_active" class="text-sm font-medium text-stone-700">Jadikan profil aktif yang tampil di website publik</label>
    </div>
</div>
