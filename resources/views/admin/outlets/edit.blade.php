@extends('layouts.admin')

@section('title', 'Edit Outlet')
@section('page-title', 'Edit Outlet: '.$outlet->name)
@section('page-subtitle', 'Perbarui informasi cabang dan gambar outlet')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-xs max-w-4xl">
    <form action="{{ route('admin.outlets.update', $outlet) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.outlets._form')

        <div class="mt-8 pt-6 border-t border-stone-200 flex items-center gap-3">
            <button type="submit" style="background-color: #1C2D27; color: #fef3c7;" class="px-6 py-3 rounded-xl bg-[#1C2D27] text-amber-100 text-xs font-semibold uppercase tracking-wider hover:bg-stone-800 transition cursor-pointer">
                Perbarui Outlet
            </button>
            <a href="{{ route('admin.outlets.index') }}" class="px-6 py-3 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold uppercase tracking-wider hover:bg-stone-200 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
