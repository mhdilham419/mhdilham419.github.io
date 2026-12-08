@extends('layouts.app')

@section('title', 'Rental Mobil Sumatera Barat — MM Rent & Tour')

@section('content')
<section class="bg-slate-900 text-white py-6 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/90 hover:text-white bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-1.5 rounded-lg mb-3 sm:mb-4 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali ke Beranda</span>
        </a>
        <span class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-accent-400">Sewa Kendaraan</span>
        <h1 class="text-xl sm:text-3xl font-extrabold mt-0.5 sm:mt-1">Rental Mobil &amp; Armada Pariwisata</h1>
        <p class="text-xs sm:text-sm text-slate-300 mt-1.5 sm:mt-2 max-w-2xl">Tersedia layanan sewa mobil dengan driver lokal berpengalaman maupun lepas kunci (syarat &amp; ketentuan berlaku).</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
    <div class="flex gap-2 overflow-x-auto no-scrollbar pb-2 -mx-4 px-4 sm:mx-0 sm:px-0 sm:flex-wrap mb-5 sm:mb-8">
        @php
            $types = [
                'semua' => 'Semua Armada',
                'city-car' => 'City Car',
                'mpv' => 'Family MPV',
                'premium-mpv' => 'Premium MPV',
                'minibus' => 'Minibus / Rombongan',
            ];
        @endphp
        @foreach($types as $key => $label)
            <a href="{{ route('rentals.index', ['tipe' => $key]) }}"
               class="shrink-0 px-3.5 py-2 rounded-xl text-xs font-bold border transition {{ $activeType === $key ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-700 border-slate-200 hover:border-brand-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        @foreach($cars as $car)
            <x-car-card :car="$car" />
        @endforeach
    </div>
</section>
@endsection
