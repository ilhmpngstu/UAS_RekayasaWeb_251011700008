@extends('layouts.admin')

@section('title', 'Laporan Outlet')
@section('page-title', 'Laporan Data Outlet & Cabang')
@section('page-subtitle', 'Pratinjau laporan data outlet dan cetak ke format PDF menggunakan DomPDF')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-stone-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('admin.reports.outlets') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <select name="city" class="px-4 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1C2D27]">
                <option value="">Semua Kota / Wilayah</option>
                @foreach($cities as $city)
                    <option value="{{ $city }}" {{ $selectedCity === $city ? 'selected' : '' }}>{{ $city }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition cursor-pointer">
                Filter Laporan
            </button>
            @if($selectedCity !== '')
                <a href="{{ route('admin.reports.outlets') }}" class="text-xs text-stone-500 hover:underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.reports.outlets.pdf', ['city' => $selectedCity]) }}"
           style="background-color: #b45309; color: #ffffff;"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-amber-700 hover:bg-amber-800 text-white text-xs font-semibold uppercase tracking-wider transition shadow-sm">
            <span>📄</span> Export / Download PDF
        </a>
    </div>

    <div class="p-6 bg-[#FAF7F2] border-b border-stone-200 flex flex-wrap items-center justify-between gap-4 text-xs">
        <p class="text-stone-700">
            Menampilkan <strong>{{ $outlets->count() }}</strong> outlet
            @if($selectedCity !== '')
                di wilayah <strong>{{ $selectedCity }}</strong>
            @endif
        </p>
        <p class="text-stone-500">Format PDF: A4 Landscape &bull; Engine: DomPDF</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-stone-50 text-stone-600 text-xs uppercase tracking-wider border-b border-stone-200">
                <tr>
                    <th class="px-6 py-3.5">No</th>
                    <th class="px-6 py-3.5">Nama Outlet</th>
                    <th class="px-6 py-3.5">Brand</th>
                    <th class="px-6 py-3.5">Kota</th>
                    <th class="px-6 py-3.5">Alamat Lengkap</th>
                    <th class="px-6 py-3.5">Kapasitas</th>
                    <th class="px-6 py-3.5">Kontak RSVP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 text-xs">
                @forelse($outlets as $index => $outlet)
                    <tr class="hover:bg-stone-50">
                        <td class="px-6 py-3.5 text-stone-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-3.5 font-bold text-stone-900">{{ $outlet->name }}</td>
                        <td class="px-6 py-3.5 text-stone-700">{{ $outlet->brand }}</td>
                        <td class="px-6 py-3.5 text-stone-700">{{ $outlet->city }}</td>
                        <td class="px-6 py-3.5 text-stone-600 max-w-xs">{{ $outlet->address }}</td>
                        <td class="px-6 py-3.5 font-semibold text-stone-800">{{ $outlet->capacity }}</td>
                        <td class="px-6 py-3.5 font-semibold text-amber-800">{{ $outlet->rsvp }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-stone-500">Tidak ada data outlet untuk dilaporkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
