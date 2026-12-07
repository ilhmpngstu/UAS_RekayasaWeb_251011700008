@php
    $item = $gallery ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Judul Foto *</label>
        <input type="text" name="title" value="{{ old('title', $item?->title) }}" required placeholder="Contoh: Sunset Dining Kuta Bali" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Kategori *</label>
        <input type="text" name="category" value="{{ old('category', $item?->category) }}" required placeholder="Interior / Culinary / Events / Ambience" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('category') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Upload Gambar {{ $item ? '(Opsional saat edit)' : '*' }}</label>
        <input type="file" name="image" accept="image/*" {{ $item ? '' : 'required' }} class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm bg-white">
        @error('image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        @if($item?->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="mt-2 h-28 rounded-xl object-cover border border-stone-200">
        @endif
    </div>

    <div class="md:col-span-2">
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Keterangan / Caption</label>
        <textarea name="caption" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('caption', $item?->caption) }}</textarea>
        @error('caption') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>
