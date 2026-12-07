@extends('layouts.admin')

@section('title', 'Tambah Outlet')
@section('page-title', 'Tambah Outlet Baru')
@section('page-subtitle', 'Tambahkan lokasi cabang baru beserta foto dan informasi reservasi')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-xs max-w-4xl">
    <form action="{{ route('admin.outlets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.outlets._form')

        <div class="mt-8 pt-6 border-t border-stone-200 flex items-center gap-3">
            <button type="submit" style="background-color: #1C2D27; color: #fef3c7;" class="px-6 py-3 rounded-xl bg-[#1C2D27] text-amber-100 text-xs font-semibold uppercase tracking-wider hover:bg-stone-800 transition cursor-pointer">
                Simpan Outlet
            </button>
            <a href="{{ route('admin.outlets.index') }}" class="px-6 py-3 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold uppercase tracking-wider hover:bg-stone-200 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
