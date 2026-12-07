@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="py-12 bg-[#FAF7F2]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-sm text-stone-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-amber-800">Beranda</a>
            <span>/</span>
            <a href="{{ route('articles.index') }}" class="hover:text-amber-800">Berita</a>
            <span>/</span>
            <span class="text-stone-800 font-medium truncate">{{ $article->title }}</span>
        </nav>

        <article class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-xs">
            @if($article->image_url)
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-72 sm:h-96 object-cover">
            @endif
            <div class="p-8 sm:p-10">
                <div class="flex flex-wrap items-center gap-3 text-xs text-stone-500 mb-4">
                    <span class="px-3 py-1 rounded-full bg-[#1C2D27] text-amber-200 font-semibold">{{ $article->category }}</span>
                    <span>{{ $article->published_at?->format('d M Y') }}</span>
                    <span>&bull;</span>
                    <span>Oleh {{ $article->author_name }}</span>
                </div>

                <h1 class="text-2xl sm:text-4xl font-serif font-bold text-stone-900 leading-tight mb-6">
                    {{ $article->title }}
                </h1>

                <div class="text-stone-700 leading-relaxed space-y-4 whitespace-pre-line text-base">
                    {{ $article->content }}
                </div>
            </div>
        </article>

        @if($relatedArticles->isNotEmpty())
            <div class="mt-12">
                <h3 class="text-xl font-serif font-bold text-stone-900 mb-5">Artikel Lainnya</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedArticles as $item)
                        <a href="{{ route('articles.show', $item->slug) }}" class="bg-white p-5 rounded-2xl border border-stone-200 hover:border-amber-700 transition">
                            <span class="text-[10px] font-bold uppercase text-amber-800">{{ $item->category }}</span>
                            <h4 class="font-serif font-bold text-stone-900 mt-1 line-clamp-2">{{ $item->title }}</h4>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
