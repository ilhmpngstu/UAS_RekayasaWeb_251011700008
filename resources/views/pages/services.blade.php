@extends('layouts.app')

@section('title', 'Produk & Layanan')

@section('content')
<section class="bg-[#1C2D27] text-amber-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/30 mb-4 tracking-wider uppercase">
            Hospitality & Culinary
        </span>
        <h1 class="text-3xl sm:text-5xl font-serif font-bold tracking-tight">Produk & Layanan GIOI Group</h1>
        <p class="mt-4 max-w-2xl mx-auto text-base sm:text-lg text-stone-300 font-light">
            Dari sajian signature hingga layanan banquet, katering, hampers, dan penyewaan venue acara eksklusif.
        </p>
    </div>
</section>

<section class="py-16 bg-[#FAF7F2]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($services as $service)
                <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-xs flex flex-col">
                    @if($service->image_url)
                        <div class="h-56 overflow-hidden bg-stone-100">
                            <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full bg-[#1C2D27] text-amber-200 text-[11px] font-semibold uppercase tracking-wider">
                                {{ $service->category }}
                            </span>
                            <h2 class="text-xl font-serif font-bold text-stone-900 mt-3">{{ $service->name }}</h2>
                            <p class="text-sm text-stone-600 mt-2 leading-relaxed">{{ $service->description }}</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-stone-100 flex items-center justify-between">
                            <span class="text-sm font-bold text-amber-800">{{ $service->price ?? 'Hubungi Kami' }}</span>
                            <a href="{{ route('contact') }}" class="text-xs font-semibold text-[#1C2D27] hover:underline">Tanya Layanan &rarr;</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-stone-200 text-stone-500">
                    Belum ada data produk atau layanan.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
