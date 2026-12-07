@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page-title', 'Kelola Galeri Foto')
@section('page-subtitle', 'Dokumentasi interior, sajian kuliner, dan momen event di outlet GIOI Group')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-serif font-bold text-stone-900">Koleksi Galeri ({{ $galleries->total() }})</h2>
            <p class="text-xs text-stone-500 mt-0.5">Upload gambar baru atau perbarui keterangan foto galeri.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}"
           style="background-color: #1C2D27; color: #fef3c7;"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#1C2D27] text-amber-100 text-xs font-semibold hover:bg-stone-800 transition">
            + Upload Foto Galeri
        </a>
    </div>

    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galleries as $gallery)
            <div class="rounded-2xl border border-stone-200 overflow-hidden bg-[#FAF7F2] flex flex-col">
                <div class="h-48 bg-stone-100 overflow-hidden">
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#1C2D27] text-amber-200 text-[10px] font-semibold uppercase tracking-wider">{{ $gallery->category }}</span>
                        <h3 class="font-serif font-bold text-stone-900 mt-2 text-base">{{ $gallery->title }}</h3>
                        @if($gallery->caption)
                            <p class="text-xs text-stone-600 mt-1 line-clamp-2">{{ $gallery->caption }}</p>
                        @endif
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-200 flex items-center justify-end gap-2">
                        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="px-3 py-1.5 rounded-lg bg-amber-100 text-amber-900 text-xs font-semibold hover:bg-amber-200 transition">Edit</a>
                        <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-800 text-xs font-semibold hover:bg-rose-200 transition cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-10 text-stone-500 text-sm">
                Belum ada foto di galeri.
            </div>
        @endforelse
    </div>

    @if($galleries->hasPages())
        <div class="px-6 py-4 border-t border-stone-200">
            {{ $galleries->links() }}
        </div>
    @endif
</div>
@endsection
