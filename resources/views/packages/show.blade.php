@extends('layouts.app')

@section('title', $package['title'] . ' — MM Rent & Tour')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="text-xs text-slate-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-brand-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('packages.index') }}" class="hover:text-brand-700">Paket Wisata</a>
        <span>/</span>
        <span class="text-slate-800 font-semibold">{{ $package['title'] }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Content -->
        <div class="lg:col-span-8 space-y-8">
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="h-72 sm:h-96 bg-gradient-to-br from-brand-700 to-teal-900 relative">
                    <img src="{{ $package['image'] }}" alt="{{ $package['title'] }}" onerror="this.style.display='none'" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 flex gap-2">
                        <span class="bg-white/95 text-brand-900 text-xs font-bold px-3 py-1 rounded-full">{{ $package['duration'] }}</span>
                        <span class="bg-accent-500 text-slate-950 text-xs font-bold px-3 py-1 rounded-full">{{ $package['category_label'] }}</span>
                    </div>
                </div>
                <div class="p-6 sm:p-8">
                    <p class="text-xs font-bold text-brand-700">{{ $package['location'] }}</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 mb-3">{{ $package['title'] }}</h1>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">{{ $package['summary'] }}</p>

                    <div class="flex flex-wrap gap-2 mt-5">
                        @foreach($package['highlights'] as $item)
                            <span class="text-xs font-semibold bg-brand-50 text-brand-800 px-3 py-1.5 rounded-lg">✓ {{ $item }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Itinerary Accordion -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm" x-data="{ openDay: 0 }">
                <h2 class="text-xl font-extrabold text-slate-900 mb-5">Rencana Perjalanan (Itinerary)</h2>
                <div class="space-y-3">
                    @foreach($package['itinerary'] as $idx => $day)
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button type="button"
                                    @click="openDay = openDay === {{ $idx }} ? -1 : {{ $idx }}"
                                    class="w-full px-5 py-4 text-left flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition">
                                <div>
                                    <span class="text-xs font-bold text-brand-700 uppercase">{{ $day['day'] }}</span>
                                    <h3 class="font-bold text-slate-900 text-sm sm:text-base">{{ $day['title'] }}</h3>
                                </div>
                                <span class="text-slate-500 font-bold text-lg" x-text="openDay === {{ $idx }} ? '−' : '+'"></span>
                            </button>
                            <div x-show="openDay === {{ $idx }}" x-transition class="p-5 text-sm text-slate-600 leading-relaxed bg-white border-t border-slate-100">
                                {{ $day['activities'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Include & Exclude -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h3 class="font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="text-emerald-600">✓</span> Sudah Termasuk (Include)
                    </h3>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        @foreach($package['includes'] as $inc)
                            <li class="flex items-start gap-2"><span class="text-emerald-600 font-bold">•</span><span>{{ $inc }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h3 class="font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="text-rose-500">✕</span> Tidak Termasuk (Exclude)
                    </h3>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        @foreach($package['excludes'] as $exc)
                            <li class="flex items-start gap-2"><span class="text-rose-500 font-bold">•</span><span>{{ $exc }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Sticky Booking Sidebar -->
        <aside class="lg:col-span-4 lg:sticky lg:top-24">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-md">
                <div class="pb-4 border-b border-slate-100">
                    <span class="text-xs text-slate-500">Harga mulai dari</span>
                    <div class="flex items-baseline gap-1.5 mt-0.5">
                        <span class="text-2xl font-extrabold text-brand-700">{{ $package['price_label'] }}</span>
                        <span class="text-xs text-slate-500">{{ $package['unit'] }}</span>
                    </div>
                </div>

                <form action="{{ route('booking.whatsapp') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="service_name" value="{{ $package['title'] }}">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pemesan</label>
                        <input type="text" name="customer_name" required placeholder="Contoh: Budi Santoso"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rencana Tanggal Berangkat</label>
                        <input type="date" name="travel_date" required
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Peserta (Orang)</label>
                        <input type="number" name="participants" min="1" value="4"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" rows="2" placeholder="Mis. request hotel, jemput di bandara..."
                                  class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:border-brand-600 focus:outline-none"></textarea>
                    </div>
                    <button type="submit"
                            class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3.5 rounded-xl shadow-sm transition">
                        💬 Pesan via WhatsApp
                    </button>
                </form>

                @php
                    $company = \App\Support\DummyCatalog::company();
                    $quickWaText = urlencode("Halo {$company['name']}, saya tertarik dengan paket wisata *{$package['title']}* ({$package['duration']} - {$package['price_label']}). Mohon info ketersediaan dan detail pemesanannya.");
                @endphp
                <a href="https://wa.me/{{ $company['whatsapp_number'] }}?text={{ $quickWaText }}"
                   target="_blank"
                   class="mt-3 w-full inline-flex items-center justify-center bg-emerald-50 hover:bg-emerald-100 text-brand-700 border border-brand-200 font-bold text-xs py-2.5 rounded-xl transition">
                    💬 Tanya Cepat Paket Ini via WhatsApp
                </a>

                <p class="text-[11px] text-slate-500 text-center mt-4">
                    Tanpa biaya admin. Konsultasi gratis &amp; jadwal fleksibel.
                </p>
            </div>
        </aside>
    </div>
</section>
@endsection
