@extends('layouts.app')

@section('title', 'Glamping Alam Sumatera Barat — MM Rent & Tour')

@section('content')
@php $company = \App\Support\DummyCatalog::company(); @endphp

<section class="bg-brand-900 text-white py-6 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/90 hover:text-white bg-white/10 hover:bg-white/20 border border-white/15 px-3 py-1.5 rounded-lg mb-3 sm:mb-4 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali ke Beranda</span>
        </a>
        <span class="block text-[11px] sm:text-xs font-bold uppercase tracking-wider text-accent-400">Glamorous Camping</span>
        <h1 class="text-xl sm:text-3xl font-extrabold mt-0.5 sm:mt-1">Glamping Alam Sumatera Barat</h1>
        <p class="text-xs sm:text-sm text-emerald-100 mt-1.5 sm:mt-2 max-w-2xl">Menginap nyaman di tengah sejuknya alam danau dan tebing Sumatera Barat lengkap dengan fasilitas hotel.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-8">
    @foreach($glampings as $item)
        <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
            <div class="h-44 sm:h-64 bg-gradient-to-br from-emerald-700 to-teal-900">
                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" onerror="this.style.display='none'" class="w-full h-full object-cover">
            </div>
            <div class="p-4 sm:p-6 flex-1 flex flex-col">
                <p class="text-[11px] sm:text-xs font-bold text-brand-700">{{ $item['location'] }}</p>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-0.5 sm:mt-1">{{ $item['name'] }}</h2>
                <p class="text-xs text-slate-500 mt-1 mb-3 sm:mb-4">Kapasitas: {{ $item['capacity'] }}</p>
                <ul class="space-y-1.5 sm:space-y-2 text-xs sm:text-sm text-slate-600 mb-4 sm:mb-6">
                    @foreach($item['perks'] as $perk)
                        <li>✓ {{ $perk }}</li>
                    @endforeach
                </ul>
                <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="block text-xs text-slate-500">Mulai dari</span>
                        <span class="text-lg font-extrabold text-brand-700">{{ $item['price'] }}</span>
                    </div>
                    <a href="https://wa.me/{{ $company['whatsapp_number'] }}?text={{ urlencode('Halo MM Rent & Tour, saya ingin booking ' . $item['name'] . '.') }}"
                       target="_blank"
                       class="bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
                        Booking via WhatsApp
                    </a>
                </div>
            </div>
        </article>
    @endforeach
</section>
@endsection
