@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('page-title', 'Kelola Profil Perusahaan')
@section('page-subtitle', 'Informasi identitas perusahaan, visi, misi, dan kontak resmi yang tampil di website')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-serif font-bold text-stone-900">Daftar Profil Perusahaan</h2>
            <p class="text-xs text-stone-500 mt-0.5">Profil berstatus <strong>Aktif</strong> akan ditampilkan pada halaman Beranda, Tentang Kami, dan Kontak.</p>
        </div>
        <a href="{{ route('admin.company-profiles.create') }}"
           style="background-color: #1C2D27; color: #fef3c7;"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#1C2D27] text-amber-100 text-xs font-semibold hover:bg-stone-800 transition">
            + Tambah Profil Baru
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF7F2] text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                <tr>
                    <th class="px-6 py-4">Perusahaan</th>
                    <th class="px-6 py-4">Founder</th>
                    <th class="px-6 py-4">Kontak</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($profiles as $profile)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($profile->image_url)
                                    <img src="{{ $profile->image_url }}" alt="{{ $profile->company_name }}" class="w-12 h-12 rounded-xl object-cover border border-stone-200 shrink-0">
                                @endif
                                <div>
                                    <p class="font-bold text-stone-900">{{ $profile->company_name }}</p>
                                    <p class="text-xs text-stone-500">{{ $profile->tagline }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs text-stone-700">
                            <p class="font-semibold">{{ $profile->founder_name }}</p>
                            <p class="text-stone-500">{{ $profile->founder_title }}</p>
                        </td>
                        <td class="px-6 py-4 text-xs text-stone-700">
                            <p>{{ $profile->email }}</p>
                            <p class="text-stone-500">{{ $profile->phone }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if($profile->is_active)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">Aktif di Website</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-600">Arsip</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.company-profiles.edit', $profile) }}" class="inline-flex px-3 py-1.5 rounded-lg bg-amber-100 text-amber-900 text-xs font-semibold hover:bg-amber-200 transition">Edit</a>
                            <form action="{{ route('admin.company-profiles.destroy', $profile) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus profil perusahaan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-800 text-xs font-semibold hover:bg-rose-200 transition cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-stone-500 text-sm">Belum ada data profil perusahaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
