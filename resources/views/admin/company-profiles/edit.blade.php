@extends('layouts.admin')

@section('title', 'Edit Profil Perusahaan')
@section('page-title', 'Edit Profil Perusahaan')
@section('page-subtitle', 'Perbarui identitas, visi, misi, dan kontak resmi GIOI Group')

@section('content')
<div class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 shadow-xs max-w-5xl">
    <form action="{{ route('admin.company-profiles.update', $companyProfile) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.company-profiles._form')

        <div class="mt-8 pt-6 border-t border-stone-200 flex items-center gap-3">
            <button type="submit" style="background-color: #1C2D27; color: #fef3c7;" class="px-6 py-3 rounded-xl bg-[#1C2D27] text-amber-100 text-xs font-semibold uppercase tracking-wider hover:bg-stone-800 transition cursor-pointer">
                Perbarui Profil
            </button>
            <a href="{{ route('admin.company-profiles.index') }}" class="px-6 py-3 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold uppercase tracking-wider hover:bg-stone-200 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
