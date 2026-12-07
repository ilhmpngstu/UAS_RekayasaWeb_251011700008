@extends('layouts.admin')

@section('title', 'Kelola Outlet')
@section('page-title', 'Kelola Outlet & Cabang')
@section('page-subtitle', 'Daftar cabang restoran dan kafe di bawah naungan GIOI Group')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-serif font-bold text-stone-900">Data Outlet ({{ $outlets->total() }})</h2>
            <p class="text-xs text-stone-500 mt-0.5">Kelola lokasi cabang, kapasitas tamu, kontak RSVP, dan foto ambience.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.reports.outlets.pdf') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl bg-amber-100 text-amber-900 text-xs font-semibold hover:bg-amber-200 transition">
                📄 Export PDF
            </a>
            <a href="{{ route('admin.outlets.create') }}"
               style="background-color: #1C2D27; color: #fef3c7;"
               class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#1C2D27] text-amber-100 text-xs font-semibold hover:bg-stone-800 transition">
                + Tambah Outlet
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                <tr>
                    <th class="px-6 py-4">Outlet</th>
                    <th class="px-6 py-4">Brand & Kota</th>
                    <th class="px-6 py-4">Kapasitas</th>
                    <th class="px-6 py-4">RSVP</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($outlets as $outlet)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($outlet->image_url)
                                    <img src="{{ $outlet->image_url }}" alt="{{ $outlet->name }}" class="w-14 h-12 rounded-xl object-cover border border-stone-200 shrink-0">
                                @endif
                                <div>
                                    <p class="font-bold text-stone-900">{{ $outlet->name }}</p>
                                    <p class="text-xs text-stone-500 line-clamp-1 max-w-xs">{{ $outlet->address }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#1C2D27] text-amber-100 font-medium">{{ $outlet->brand }}</span>
                            <p class="text-stone-600 mt-1">📍 {{ $outlet->city }}</p>
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-stone-800">{{ $outlet->capacity }}</td>
                        <td class="px-6 py-4 text-xs font-semibold text-amber-800">{{ $outlet->rsvp }}</td>
                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.outlets.edit', $outlet) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-amber-100 text-amber-900 text-xs font-semibold hover:bg-amber-200 transition">Edit</a>
                            <form action="{{ route('admin.outlets.destroy', $outlet) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus outlet ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-800 text-xs font-semibold hover:bg-rose-200 transition cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-stone-500 text-sm">Belum ada data outlet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($outlets->hasPages())
        <div class="px-6 py-4 border-t border-stone-200">
            {{ $outlets->links() }}
        </div>
    @endif
</div>
@endsection
