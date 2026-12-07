@php
    $item = $service ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Nama Produk / Layanan *</label>
        <input type="text" name="name" value="{{ old('name', $item?->name) }}" required placeholder="Contoh: Banquet and Catering" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Kategori *</label>
        <input type="text" name="category" value="{{ old('category', $item?->category) }}" required placeholder="Contoh: Catering & Banquet" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('category') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Estimasi Harga / Paket</label>
        <input type="text" name="price" value="{{ old('price', $item?->price) }}" placeholder="Contoh: Mulai Rp 275.000 / Pax" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('price') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Upload Gambar Produk / Layanan</label>
        <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm bg-white">
        @error('image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        @if($item?->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="mt-2 h-20 rounded-xl object-cover border border-stone-200">
        @endif
    </div>
</div>

<div class="space-y-5 mt-6">
    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Deskripsi *</label>
        <textarea name="description" rows="4" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('description', $item?->description) }}</textarea>
        @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2.5">
        <input id="is_featured" type="checkbox" name="is_featured" value="1" {{ old('is_featured', $item?->is_featured ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-stone-300 text-[#1C2D27]">
        <label for="is_featured" class="text-sm font-medium text-stone-700">Tampilkan sebagai Layanan Unggulan di halaman Beranda</label>
    </div>
</div>
