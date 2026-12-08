@extends('layouts.app')

@section('title', 'Paket Wisata Sumatera Barat — MM Rent & Tour')

@section('content')
<section class="bg-brand-900 text-white py-6 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/90 hover:text-white bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-1.5 rounded-lg mb-3 sm:mb-4 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali ke Beranda</span>
        </a>
        <span class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-accent-400">Katalog Tour</span>
        <h1 class="text-xl sm:text-3xl font-extrabold mt-0.5 sm:mt-1">Paket Wisata Sumatera Barat</h1>
        <p class="text-xs sm:text-sm text-emerald-100 mt-1.5 sm:mt-2 max-w-2xl">Pilih paket private trip, open trip akhir pekan, hingga corporate gathering dengan itinerary yang siap disesuaikan.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
    <!-- Filter Bar -->
    <form action="{{ route('packages.index') }}" method="GET" class="bg-white rounded-2xl border border-slate-200 p-3 sm:p-4 mb-5 sm:mb-8 grid grid-cols-2 md:grid-cols-4 gap-2.5 sm:gap-3 shadow-sm">
        <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Cari destinasi (mis. Mandeh, Harau)..."
               class="col-span-2 md:col-span-1 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-brand-600 focus:outline-none">
        <select name="kategori" class="rounded-xl border border-slate-200 px-3 py-2.5 text-xs sm:text-sm focus:border-brand-600 focus:outline-none">
            <option value="semua" @selected($activeCategory === 'semua')>Semua Kategori</option>
            <option value="private-trip" @selected($activeCategory === 'private-trip')>Private Trip</option>
            <option value="open-trip" @selected($activeCategory === 'open-trip')>Open Trip</option>
            <option value="group-tour" @selected($activeCategory === 'group-tour')>Group / Corporate</option>
        </select>
        <select name="durasi" class="rounded-xl border border-slate-200 px-3 py-2.5 text-xs sm:text-sm focus:border-brand-600 focus:outline-none">
            <option value="semua" @selected($activeDuration === 'semua')>Semua Durasi</option>
            <option value="1h" @selected($activeDuration === '1h')>1 Hari</option>
            <option value="2h1m" @selected($activeDuration === '2h1m')>2 Hari 1 Malam</option>
            <option value="3h2m" @selected($activeDuration === '3h2m')>3 Hari 2 Malam</option>
            <option value="4h3m" @selected($activeDuration === '4h3m')>4 Hari 3 Malam</option>
        </select>
        <button type="submit" class="col-span-2 md:col-span-1 bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl py-2.5 px-4 text-xs sm:text-sm transition">
            Terapkan Filter
        </button>
    </form>

    @if(count($packages) === 0)
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
            <p class="font-bold text-slate-900">Paket tidak ditemukan untuk filter tersebut.</p>
            <a href="{{ route('packages.index') }}" class="inline-block mt-3 text-sm font-bold text-brand-700 hover:underline">Reset semua filter</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($packages as $package)
                <x-package-card :package="$package" />
            @endforeach
        </div>
    @endif
</section>
@endsection
