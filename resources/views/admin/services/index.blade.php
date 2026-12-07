@extends('layouts.admin')

@section('title', 'Kelola Produk & Layanan')
@section('page-title', 'Kelola Produk & Layanan')
@section('page-subtitle', 'Daftar layanan hospitality, paket katering, hampers, dan menu unggulan GIOI Group')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-serif font-bold text-stone-900">Data Produk & Layanan ({{ $services->total() }})</h2>
            <p class="text-xs text-stone-500 mt-0.5">Item yang ditandai Unggulan akan tampil pada halaman Beranda.</p>
        </div>
        <a href="{{ route('admin.services.create') }}"
           style="background-color: #1C2D27; color: #fef3c7;"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#1C2D27] text-amber-100 text-xs font-semibold hover:bg-stone-800 transition">
            + Tambah Produk / Layanan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                <tr>
                    <th class="px-6 py-4">Produk / Layanan</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Harga / Paket</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($services as $service)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($service->image_url)
                                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-14 h-12 rounded-xl object-cover border border-stone-200 shrink-0">
                                @endif
                                <div>
                                    <p class="font-bold text-stone-900">{{ $service->name }}</p>
                                    <p class="text-xs text-stone-500 line-clamp-1 max-w-xs">{{ $service->description }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs font-medium text-stone-700">{{ $service->category }}</td>
                        <td class="px-6 py-4 text-xs font-semibold text-amber-800">{{ $service->price ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($service->is_featured)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">Unggulan</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-600">Reguler</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.services.edit', $service) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-amber-100 text-amber-900 text-xs font-semibold hover:bg-amber-200 transition">Edit</a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk/layanan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-800 text-xs font-semibold hover:bg-rose-200 transition cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-stone-500 text-sm">Belum ada produk/layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($services->hasPages())
        <div class="px-6 py-4 border-t border-stone-200">
            {{ $services->links() }}
        </div>
    @endif
</div>
@endsection
