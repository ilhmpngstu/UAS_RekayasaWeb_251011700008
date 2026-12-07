@extends('layouts.app')

@section('title', 'Artikel & Berita')

@section('content')
<section class="bg-[#1C2D27] text-amber-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/30 mb-4 tracking-wider uppercase">
            Journal & News
        </span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold tracking-tight">Artikel & Berita GIOI Group</h1>
        <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-stone-300 font-light">
            Cerita di balik dapur, peluncuran cabang baru, hingga kabar acara kuliner terkini.
        </p>
    </div>
</section>

<section class="py-16 bg-[#FAF7F2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($articles as $article)
                <article class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-xs flex flex-col">
                    @if($article->image_url)
                        <div class="h-52 overflow-hidden bg-stone-100">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] uppercase tracking-wider font-bold text-amber-800">
                                {{ $article->category }} &bull; {{ $article->published_at?->format('d M Y') }}
                            </span>
                            <h2 class="text-xl font-serif font-bold text-stone-900 mt-2">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-amber-800 transition">{{ $article->title }}</a>
                            </h2>
                            <p class="text-sm text-stone-600 mt-2 line-clamp-3">{{ $article->excerpt }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between text-xs">
                            <span class="text-stone-500">Oleh {{ $article->author_name }}</span>
                            <a href="{{ route('articles.show', $article->slug) }}" class="font-semibold text-amber-800 hover:underline">Baca &rarr;</a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-stone-200 text-stone-500">
                    Belum ada artikel yang dipublikasikan.
                </div>
            @endforelse
        </div>

        @if($articles->hasPages())
            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
