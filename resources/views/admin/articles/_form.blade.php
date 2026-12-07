@php
    $item = $article ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Judul Artikel *</label>
        <input type="text" name="title" value="{{ old('title', $item?->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Kategori *</label>
        <input type="text" name="category" value="{{ old('category', $item?->category) }}" required placeholder="Berita / Kuliner / Event / Promo" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('category') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Nama Penulis *</label>
        <input type="text" name="author_name" value="{{ old('author_name', $item?->author_name ?? session('admin_user.name', 'Tim Redaksi GIOI')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('author_name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Tanggal Terbit *</label>
        <input type="date" name="published_at" value="{{ old('published_at', $item?->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
        @error('published_at') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Upload Gambar Cover</label>
        <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-sm bg-white">
        @error('image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        @if($item?->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="mt-2 h-20 rounded-xl object-cover border border-stone-200">
        @endif
    </div>
</div>

<div class="space-y-5 mt-6">
    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Ringkasan (Excerpt) *</label>
        <textarea name="excerpt" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('excerpt', $item?->excerpt) }}</textarea>
        @error('excerpt') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Isi Konten Artikel *</label>
        <textarea name="content" rows="7" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">{{ old('content', $item?->content) }}</textarea>
        @error('content') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2.5">
        <input id="is_published" type="checkbox" name="is_published" value="1" {{ old('is_published', $item?->is_published ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-stone-300 text-[#1C2D27]">
        <label for="is_published" class="text-sm font-medium text-stone-700">Publikasikan artikel ke halaman website</label>
    </div>
</div>
