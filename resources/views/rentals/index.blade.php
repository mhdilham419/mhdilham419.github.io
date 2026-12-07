@extends('layouts.app')

@section('title', 'Rental Mobil Sumatera Barat — MM Rent & Tour')

@section('content')
<section class="bg-slate-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-accent-400">Sewa Kendaraan</span>
        <h1 class="text-3xl font-extrabold mt-1">Rental Mobil &amp; Armada Pariwisata</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl">Tersedia layanan sewa mobil dengan driver lokal berpengalaman maupun lepas kunci (syarat &amp; ketentuan berlaku).</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap gap-2 mb-8">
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
               class="px-4 py-2 rounded-xl text-xs font-bold border transition {{ $activeType === $key ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-700 border-slate-200 hover:border-brand-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($cars as $car)
            <x-car-card :car="$car" />
        @endforeach
    </div>
</section>
@endsection
