@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Administrator')
@section('page-subtitle', 'Ringkasan data dan navigasi cepat pengelolaan Company Profile GIOI Group')

@section('content')
<!-- Summary Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5">
    <a href="{{ route('admin.outlets.index') }}" class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs hover:border-amber-600 transition">
        <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Outlet / Cabang</span>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-3xl font-serif font-bold text-[#1C2D27]">{{ $stats['outlets'] }}</span>
            <span class="text-xl">📍</span>
        </div>
        <p class="text-xs text-amber-800 font-medium mt-3">Kelola Outlet &rarr;</p>
    </a>

    <a href="{{ route('admin.services.index') }}" class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs hover:border-amber-600 transition">
        <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Produk & Layanan</span>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-3xl font-serif font-bold text-[#1C2D27]">{{ $stats['services'] }}</span>
            <span class="text-xl">🍽️</span>
        </div>
        <p class="text-xs text-amber-800 font-medium mt-3">Kelola Layanan &rarr;</p>
    </a>

    <a href="{{ route('admin.articles.index') }}" class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs hover:border-amber-600 transition">
        <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Artikel & Berita</span>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-3xl font-serif font-bold text-[#1C2D27]">{{ $stats['articles'] }}</span>
            <span class="text-xl">📰</span>
        </div>
        <p class="text-xs text-amber-800 font-medium mt-3">Kelola Artikel &rarr;</p>
    </a>

    <a href="{{ route('admin.galleries.index') }}" class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs hover:border-amber-600 transition">
        <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Galeri Foto</span>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-3xl font-serif font-bold text-[#1C2D27]">{{ $stats['galleries'] }}</span>
            <span class="text-xl">🖼️</span>
        </div>
        <p class="text-xs text-amber-800 font-medium mt-3">Kelola Galeri &rarr;</p>
    </a>

    <a href="{{ route('admin.company-profiles.index') }}" class="bg-white p-6 rounded-2xl border border-stone-200 shadow-xs hover:border-amber-600 transition">
        <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Profil Perusahaan</span>
        <div class="mt-2 flex items-baseline justify-between">
            <span class="text-3xl font-serif font-bold text-[#1C2D27]">{{ $stats['profiles'] }}</span>
            <span class="text-xl">🏛️</span>
        </div>
        <p class="text-xs text-amber-800 font-medium mt-3">Kelola Profil &rarr;</p>
    </a>
</div>

<!-- Quick Actions & Active Company Profile -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-serif font-bold text-stone-900">Menu Pengelolaan Sistem</h2>
            <a href="{{ route('admin.reports.outlets.pdf') }}"
               style="background-color: #b45309; color: #ffffff;"
               class="px-4 py-2 rounded-xl bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold transition">
                📄 Export Report PDF Outlet
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="{{ route('admin.articles.create') }}" class="p-4 rounded-xl bg-[#FAF7F2] border border-stone-200 hover:border-amber-700 transition">
                <p class="font-semibold text-stone-900 text-sm">+ Tambah Artikel Baru</p>
                <p class="text-xs text-stone-500 mt-1">Publikasikan berita, promo, atau cerita kuliner dengan gambar.</p>
            </a>
            <a href="{{ route('admin.services.create') }}" class="p-4 rounded-xl bg-[#FAF7F2] border border-stone-200 hover:border-amber-700 transition">
                <p class="font-semibold text-stone-900 text-sm">+ Tambah Produk / Layanan</p>
                <p class="text-xs text-stone-500 mt-1">Tambahkan paket katering, hampers, event space, atau menu unggulan.</p>
            </a>
            <a href="{{ route('admin.outlets.create') }}" class="p-4 rounded-xl bg-[#FAF7F2] border border-stone-200 hover:border-amber-700 transition">
                <p class="font-semibold text-stone-900 text-sm">+ Tambah Outlet Cabang</p>
                <p class="text-xs text-stone-500 mt-1">Daftarkan cabang baru restoran & kafe GIOI Group.</p>
            </a>
            <a href="{{ route('admin.galleries.create') }}" class="p-4 rounded-xl bg-[#FAF7F2] border border-stone-200 hover:border-amber-700 transition">
                <p class="font-semibold text-stone-900 text-sm">+ Upload Foto Galeri</p>
                <p class="text-xs text-stone-500 mt-1">Unggah dokumentasi interior, kuliner, dan event terbaru.</p>
            </a>
        </div>
    </div>

    <div class="bg-[#1C2D27] text-amber-50 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
        <div>
            <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-amber-300">Profil Aktif Website</span>
            <h3 class="text-xl font-serif font-bold text-white mt-2">
                {{ $activeProfile?->company_name ?? 'Belum Dikonfigurasi' }}
            </h3>
            <p class="text-xs text-stone-300 mt-2 leading-relaxed">
                {{ $activeProfile?->tagline ?? 'Silakan buat atau aktifkan profil perusahaan.' }}
            </p>
            @if($activeProfile)
                <div class="mt-4 pt-4 border-t border-white/10 text-xs text-stone-300 space-y-1">
                    <p><strong class="text-amber-200">Founder:</strong> {{ $activeProfile->founder_name }}</p>
                    <p><strong class="text-amber-200">Email:</strong> {{ $activeProfile->email }}</p>
                    <p><strong class="text-amber-200">Telepon:</strong> {{ $activeProfile->phone }}</p>
                </div>
            @endif
        </div>

        <a href="{{ route('admin.company-profiles.index') }}" class="mt-6 inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-amber-700 hover:bg-amber-600 text-white text-xs font-semibold transition">
            Edit Profil Perusahaan &rarr;
        </a>
    </div>
</div>

<!-- Recent Items -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-serif font-bold text-stone-900">Artikel Terbaru</h2>
            <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-amber-800 hover:underline">Lihat Semua</a>
        </div>
        <div class="divide-y divide-stone-100">
            @forelse($recentArticles as $article)
                <div class="py-3 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-stone-900 truncate">{{ $article->title }}</p>
                        <p class="text-xs text-stone-500">{{ $article->category }} &bull; {{ $article->published_at?->format('d M Y') ?? '-' }}</p>
                    </div>
                    <a href="{{ route('admin.articles.edit', $article) }}" class="text-xs font-semibold text-amber-800 shrink-0">Edit</a>
                </div>
            @empty
                <p class="text-xs text-stone-500 py-4">Belum ada artikel.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-serif font-bold text-stone-900">Outlet Terdaftar</h2>
            <a href="{{ route('admin.outlets.index') }}" class="text-xs font-semibold text-amber-800 hover:underline">Lihat Semua</a>
        </div>
        <div class="divide-y divide-stone-100">
            @forelse($recentOutlets as $outlet)
                <div class="py-3 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-stone-900 truncate">{{ $outlet->name }}</p>
                        <p class="text-xs text-stone-500">{{ $outlet->brand }} &bull; {{ $outlet->city }}</p>
                    </div>
                    <a href="{{ route('admin.outlets.edit', $outlet) }}" class="text-xs font-semibold text-amber-800 shrink-0">Edit</a>
                </div>
            @empty
                <p class="text-xs text-stone-500 py-4">Belum ada outlet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
