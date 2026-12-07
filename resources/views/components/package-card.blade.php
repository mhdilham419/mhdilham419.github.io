@props(['package'])

@php
    $company = \App\Support\DummyCatalog::company();
    $waPackageText = urlencode("Halo {$company['name']}, saya tertarik dengan paket wisata *{$package['title']}* ({$package['duration']} - {$package['price_label']}). Mohon info ketersediaan dan detail pemesanannya.");
@endphp

<article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition duration-300 flex flex-col">
    <div class="relative h-44 sm:h-52 bg-gradient-to-br from-brand-700 to-teal-900 overflow-hidden">
        <img src="{{ $package['image'] }}"
             alt="{{ $package['title'] }}"
             onerror="this.style.display='none'"
             class="w-full h-full object-cover transition duration-500 hover:scale-105">
        <div class="absolute top-3 left-3 flex items-center gap-2">
            <span class="bg-white/95 text-brand-900 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                {{ $package['duration'] }}
            </span>
            @if(!empty($package['badge']))
                <span class="bg-accent-500 text-slate-950 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                    {{ $package['badge'] }}
                </span>
            @endif
        </div>
        <div class="absolute bottom-3 right-3 bg-slate-900/75 text-white text-xs font-semibold px-2.5 py-1 rounded-lg backdrop-blur-sm">
            ★ {{ $package['rating'] }} ({{ $package['reviews_count'] }})
        </div>
    </div>

    <div class="p-4 sm:p-5 flex-1 flex flex-col">
        <p class="text-[11px] sm:text-xs font-semibold text-brand-700 mb-1 truncate">{{ $package['category_label'] }} • {{ $package['location'] }}</p>
        <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug mb-1.5 sm:mb-2">
            <a href="{{ route('packages.show', $package['slug']) }}" class="hover:text-brand-700 transition">
                {{ $package['title'] }}
            </a>
        </h3>
        <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 mb-3 sm:mb-4">{{ $package['summary'] }}</p>

        <div class="hidden sm:flex flex-wrap gap-1.5 mb-5">
            @foreach(array_slice($package['highlights'], 0, 3) as $item)
                <span class="text-[11px] bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md font-medium">✓ {{ $item }}</span>
            @endforeach
        </div>

        <div class="mt-auto pt-3 sm:pt-4 border-t border-slate-100 flex items-center justify-between gap-2 sm:gap-3">
            <div>
                <span class="block text-[10px] sm:text-[11px] text-slate-500">Mulai dari</span>
                <span class="text-base sm:text-lg font-extrabold text-brand-700">{{ $package['price_label'] }}</span>
                <span class="block sm:inline text-[11px] sm:text-xs text-slate-500">{{ $package['unit'] }}</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="https://wa.me/{{ $company['whatsapp_number'] }}?text={{ $waPackageText }}"
                   target="_blank"
                   class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2.5 rounded-xl transition">
                    💬 WA
                </a>
                <a href="{{ route('packages.show', $package['slug']) }}"
                   class="inline-flex items-center justify-center bg-slate-900 hover:bg-brand-700 text-white text-xs font-bold px-3.5 py-2.5 rounded-xl transition">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>
</article>
