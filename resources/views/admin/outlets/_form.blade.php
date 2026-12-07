@php
    $item = $outlet ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Nama Outlet *</label>
        <input type="text" name="name" value="{{ old('name', $item?->name) }}" required placeholder="Contoh: GIOI Menteng" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Brand *</label>
        <input type="text" name="brand" value="{{ old('brand', $item?->brand) }}" required placeholder="Contoh: GIOI Bistro & Cafe" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('brand') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Kota / Wilayah *</label>
        <input type="text" name="city" value="{{ old('city', $item?->city) }}" required placeholder="Contoh: Jakarta Pusat" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('city') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Kapasitas Tamu *</label>
        <input type="text" name="capacity" value="{{ old('capacity', $item?->capacity) }}" required placeholder="Contoh: 120 Pax" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('capacity') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Nomor RSVP / WhatsApp *</label>
        <input type="text" name="rsvp" value="{{ old('rsvp', $item?->rsvp) }}" required placeholder="Contoh: +62 812 3456 7890" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('rsvp') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Foto Outlet {{ $item ? '(Opsional saat edit)' : '*' }}</label>
        <input type="file" name="image" accept="image/*" {{ $item ? '' : 'required' }} class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm bg-white">
        @error('image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        @if($item?->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="mt-2 h-20 rounded-xl object-cover border border-stone-200">
        @endif
    </div>
</div>

<div class="space-y-5 mt-6">
    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Alamat Lengkap *</label>
        <textarea name="address" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('address', $item?->address) }}</textarea>
        @error('address') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Deskripsi Konsep & Ambience *</label>
        <textarea name="description" rows="4" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('description', $item?->description) }}</textarea>
        @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>
