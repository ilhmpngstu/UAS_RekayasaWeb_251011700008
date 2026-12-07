@extends('layouts.app')

@section('title', 'Galeri Foto')

@section('content')
<section class="bg-[#1C2D27] text-amber-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/30 mb-4 tracking-wider uppercase">
            Visual Showcase
        </span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold tracking-tight">Galeri GIOI Group</h1>
        <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-stone-300 font-light">
            Potret ambience restoran, desain interior, hidangan signature, dan kemeriahan acara.
        </p>
    </div>
</section>

<section class="py-16 bg-[#FAF7F2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($galleries as $gallery)
                <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-xs group">
                    <div class="h-64 overflow-hidden bg-stone-100">
                        <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#1C2D27] text-amber-200 text-[10px] font-semibold uppercase tracking-wider">
                            {{ $gallery->category }}
                        </span>
                        <h2 class="text-lg font-serif font-bold text-stone-900 mt-2">{{ $gallery->title }}</h2>
                        @if($gallery->caption)
                            <p class="text-xs text-stone-600 mt-1.5 leading-relaxed">{{ $gallery->caption }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-stone-200 text-stone-500">
                    Belum ada foto galeri.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
