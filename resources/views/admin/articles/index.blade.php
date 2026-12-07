@extends('layouts.admin')

@section('title', 'Kelola Artikel & Berita')
@section('page-title', 'Kelola Artikel & Berita')
@section('page-subtitle', 'Publikasikan berita terbaru, kisah kuliner, dan promo acara GIOI Group')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-serif font-bold text-stone-900">Daftar Artikel ({{ $articles->total() }})</h2>
            <p class="text-xs text-stone-500 mt-0.5">Artikel berstatus Terbit akan ditampilkan di halaman Berita website.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}"
           style="background-color: #1C2D27; color: #fef3c7;"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#1C2D27] text-amber-100 text-xs font-semibold hover:bg-stone-800 transition">
            + Tambah Artikel
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                <tr>
                    <th class="px-6 py-4">Artikel</th>
                    <th class="px-6 py-4">Kategori & Penulis</th>
                    <th class="px-6 py-4">Tanggal Terbit</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($articles as $article)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($article->image_url)
                                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-14 h-12 rounded-xl object-cover border border-stone-200 shrink-0">
                                @endif
                                <div>
                                    <p class="font-bold text-stone-900 line-clamp-1 max-w-sm">{{ $article->title }}</p>
                                    <p class="text-xs text-stone-500 line-clamp-1 max-w-sm">{{ $article->excerpt }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs">
                            <span class="font-semibold text-stone-800">{{ $article->category }}</span>
                            <p class="text-stone-500">{{ $article->author_name }}</p>
                        </td>
                        <td class="px-6 py-4 text-xs text-stone-600">{{ $article->published_at?->format('d M Y') ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($article->is_published)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">Terbit</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-600">Draft</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-amber-100 text-amber-900 text-xs font-semibold hover:bg-amber-200 transition">Edit</a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-800 text-xs font-semibold hover:bg-rose-200 transition cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-stone-500 text-sm">Belum ada artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($articles->hasPages())
        <div class="px-6 py-4 border-t border-stone-200">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
