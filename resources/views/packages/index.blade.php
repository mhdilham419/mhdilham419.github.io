@extends('layouts.app')

@section('title', 'Paket Wisata Sumatera Barat — MM Rent & Tour')

@section('content')
<section class="bg-brand-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Katalog Tour</span>
        <h1 class="text-3xl font-extrabold mt-1">Paket Wisata Sumatera Barat</h1>
        <p class="text-sm text-emerald-100 mt-2 max-w-2xl">Pilih paket private trip, open trip akhir pekan, hingga corporate gathering dengan itinerary yang siap disesuaikan.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Filter Bar -->
    <form action="{{ route('packages.index') }}" method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 mb-8 grid grid-cols-1 md:grid-cols-4 gap-3 shadow-sm">
        <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Cari destinasi (mis. Mandeh, Harau)..."
               class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
        <select name="kategori" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
            <option value="semua" @selected($activeCategory === 'semua')>Semua Kategori</option>
            <option value="private-trip" @selected($activeCategory === 'private-trip')>Private Trip</option>
            <option value="open-trip" @selected($activeCategory === 'open-trip')>Open Trip</option>
            <option value="group-tour" @selected($activeCategory === 'group-tour')>Group / Corporate</option>
        </select>
        <select name="durasi" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
            <option value="semua" @selected($activeDuration === 'semua')>Semua Durasi</option>
            <option value="1h" @selected($activeDuration === '1h')>1 Hari</option>
            <option value="2h1m" @selected($activeDuration === '2h1m')>2 Hari 1 Malam</option>
            <option value="3h2m" @selected($activeDuration === '3h2m')>3 Hari 2 Malam</option>
            <option value="4h3m" @selected($activeDuration === '4h3m')>4 Hari 3 Malam</option>
        </select>
        <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-bold rounded-xl py-2.5 px-4 text-sm transition">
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
