@extends('layouts.dashboard')

@section('title', 'Edit Properti Kost - Homiekost')

@section('content')
@php
    $pkg = auth()->user()->getActivePackage();
    $maxRoomsAllowed = $pkg === 'starter' ? 3 : ($pkg === 'pro' ? 15 : 999);
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="/owner/kosts" class="p-2.5 bg-white rounded-xl border border-gray-200 hover:bg-gray-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-gray-700">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-primary-600 bg-orange-50 px-2.5 py-0.5 rounded-full">Pembaruan Data Unit</span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight mt-1">Edit: {{ $kost->name }}</h1>
            </div>
        </div>
    </div>

    <form action="/owner/kosts/{{ $kost->id }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-xs space-y-6">
        @csrf
        @method('PUT')

        @include('pages.dashboards.owner.kosts.partials.form-fields')

        <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
            <a href="/owner/kosts" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white font-bold text-xs rounded-xl transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection